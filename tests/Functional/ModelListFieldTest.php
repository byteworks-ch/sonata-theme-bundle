<?php

declare(strict_types=1);

namespace Byteworks\SonataThemeBundle\Tests\Functional;

use Byteworks\SonataThemeBundle\Tests\App\Admin\PostAdmin;
use PHPUnit\Framework\Attributes\DataProvider;
use Sonata\AdminBundle\Admin\AdminInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\DomCrawler\Crawler;
use Symfony\Component\Form\FormRenderer;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockArraySessionStorage;
use Twig\Environment;

/**
 * The list mode of a many-to-one association (ModelListType): a disabled field cannot change its object, so it has no
 * buttons to pick, add or remove one, only the one to edit it (as Sonata's widget since 4.46).
 */
final class ModelListFieldTest extends KernelTestCase
{
    /**
     * @return iterable<string, array{bool, list<string>}>
     */
    public static function provideButtons(): iterable
    {
        yield 'enabled' => [false, ['openList', 'openAdd', 'openEdit', 'remove']];
        yield 'disabled' => [true, ['openEdit']];
    }

    /**
     * @param list<string> $actions
     */
    #[DataProvider('provideButtons')]
    public function testButtons(bool $disabled, array $actions): void
    {
        $container = self::getContainer();
        $requestStack = $container->get('request_stack');
        \assert($requestStack instanceof RequestStack);
        // the form of the create page, with a session for its CSRF token
        $request = Request::create('/admin/tests/app/post/create');
        $request->setSession(new Session(new MockArraySessionStorage()));
        $requestStack->push($request);

        $admin = $container->get(PostAdmin::class);
        \assert($admin instanceof AdminInterface);
        $admin->setSubject($admin->getNewInstance());
        $builder = $admin->getFormBuilder();
        $builder->get('category')->setDisabled($disabled);
        $form = $builder->getForm()->createView();

        $twig = $container->get('twig');
        \assert($twig instanceof Environment);
        $twig->getRuntime(FormRenderer::class)->setTheme($form, $admin->getFormTheme());
        $crawler = new Crawler($twig->createTemplate('{{ form_widget(form.category) }}')->render(['form' => $form]));

        self::assertSame($actions, $crawler->filter('.field-actions [data-action]')->each(
            static fn (Crawler $button): string => str_replace('sonata-association#', '', (string) $button->attr('data-action')),
        ));
    }
}
