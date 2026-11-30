<?php

declare(strict_types=1);

namespace Byteworks\SonataThemeBundle\Tests\Unit;

use Byteworks\SonataThemeBundle\ByteworksSonataThemeBundle;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\IgnoreDeprecations;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Config\Definition\ConfigurationInterface;
use Symfony\Component\Config\Definition\Processor;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\PrependExtensionInterface;

/**
 * The configuration of the bundle: its tree (ByteworksSonataThemeBundle::configure()), processed as Symfony does, and
 * what it prepends to Sonata's.
 */
final class BundleConfigurationTest extends TestCase
{
    public function testTheTreeHasTheKeysOfTheTypeThemeConfig(): void
    {
        // the phpstan-type ThemeConfig of ByteworksSonataThemeBundle (and ThemeOptions of ThemeExtension) follow the tree
        $config = $this->process([]);

        self::assertSame(['skin', 'palette', 'colors', 'skins', 'color_mode', 'sidebar', 'brand', 'layout', 'select', 'list'], array_keys($config));
        self::assertSame(['url', 'text', 'logo'], array_keys($config['brand']));
        self::assertSame(['light', 'dark', 'mini_light', 'mini_dark'], array_keys($config['brand']['logo']));
        self::assertSame(['fixed_header', 'fixed_footer', 'fullscreen', 'compact', 'breadcrumb'], array_keys($config['layout']));
    }

    public function testTheFiltersStayInThePanelByDefault(): void
    {
        self::assertSame('panel', $this->process([])['list']['filter_position']);
        self::assertSame('column', $this->process(['list' => ['filter_position' => 'column']])['list']['filter_position']);
    }

    #[IgnoreDeprecations]
    public function testTheRemovedPositionToolbarIsThePanel(): void
    {
        $this->expectUserDeprecationMessage('Since byteworks/sonata-theme-bundle 1.3: The filter position "toolbar" is gone, such a filter shows in the panel; use "panel" or "column" instead.');

        self::assertSame('panel', $this->process(['list' => ['filter_position' => 'toolbar']])['list']['filter_position']);
    }

    public function testTheThemesAssetsReplaceSonatasAlsoWhenAProjectStillNamesThem(): void
    {
        $builder = new ContainerBuilder();
        $builder->setParameter('kernel.environment', 'test');
        $builder->setParameter('kernel.build_dir', sys_get_temp_dir());
        $extension = (new ByteworksSonataThemeBundle())->getContainerExtension();
        self::assertInstanceOf(PrependExtensionInterface::class, $extension);
        $extension->prepend($builder);

        // a project's own lists are added to these (Symfony merges lists), so Sonata's files are removed as well
        $assets = $builder->getExtensionConfig('sonata_admin')[0]['assets'];
        self::assertSame(['bundles/byteworkssonatatheme/app.js', 'bundles/sonataform/app.js'], $assets['javascripts']);
        self::assertSame(['bundles/sonataadmin/app.css'], $assets['remove_stylesheets']);
        self::assertSame(['bundles/sonataadmin/app.js'], $assets['remove_javascripts']);
    }

    /**
     * @return iterable<string, array{list<array<string, mixed>>, string}>
     */
    public static function providePaletteConfigs(): iterable
    {
        yield 'none' => [[], 'colors.css'];
        yield 'v3' => [[['palette' => 'v3']], 'colors-v3.css'];
        yield 'the last one wins' => [[['palette' => 'v3'], ['skin' => 'blue'], ['palette' => 'default']], 'colors.css'];
    }

    /**
     * The palette's stylesheet comes from the configuration before it is processed (it is prepended to Sonata's).
     *
     * @param list<array<string, mixed>> $configs
     */
    #[DataProvider('providePaletteConfigs')]
    public function testThePaletteStylesheetFollowsTheConfiguredPalette(array $configs, string $stylesheet): void
    {
        $builder = new ContainerBuilder();
        $builder->setParameter('kernel.environment', 'test');
        $builder->setParameter('kernel.build_dir', sys_get_temp_dir());
        $extension = (new ByteworksSonataThemeBundle())->getContainerExtension();
        self::assertInstanceOf(PrependExtensionInterface::class, $extension);
        $builder->registerExtension($extension);
        foreach ($configs as $config) {
            $builder->loadFromExtension('byteworks_sonata_theme', $config);
        }
        $extension->prepend($builder);

        $assets = $builder->getExtensionConfig('sonata_admin')[0]['assets'];
        self::assertSame(['bundles/byteworkssonatatheme/app.css', 'bundles/byteworkssonatatheme/'.$stylesheet, 'bundles/sonataform/app.css'], $assets['stylesheets']);
    }

    /**
     * @param array<string, mixed> $config
     *
     * @return array<string, mixed>
     */
    private function process(array $config): array
    {
        $configuration = (new ByteworksSonataThemeBundle())->getContainerExtension()?->getConfiguration([], new ContainerBuilder());
        self::assertInstanceOf(ConfigurationInterface::class, $configuration);

        return (new Processor())->processConfiguration($configuration, [$config]);
    }
}
