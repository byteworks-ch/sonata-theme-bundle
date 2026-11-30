<?php

declare(strict_types=1);

namespace Byteworks\SonataThemeBundle\Tests\Functional;

use Sonata\BlockBundle\Model\Block;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\DomCrawler\Crawler;
use Twig\Environment;

/**
 * A block that failed, rendered inline (SonataBlockBundle's exception renderer "inline"): an alert with the block's
 * name, or its type when it has none, and the message.
 */
final class BlockExceptionTest extends KernelTestCase
{
    public function testFailedBlockIsAnAlert(): void
    {
        $twig = self::getContainer()->get('twig');
        \assert($twig instanceof Environment);

        $block = new Block();
        $block->setType('sonata.block.service.rss');
        $crawler = new Crawler($twig->render('@SonataBlock/Block/block_exception.html.twig', [
            'block' => $block,
            'exception' => new \RuntimeException('The feed cannot be loaded.'),
        ]));

        $alert = $crawler->filter('.alert.alert-danger.cms-block-exception[role="alert"]');
        self::assertCount(1, $alert);
        self::assertSame('sonata.block.service.rss', trim($alert->filter('.fw-semibold')->text()));
        self::assertSame('The feed cannot be loaded.', trim($alert->filter('.small')->text()));
        self::assertCount(0, $crawler->filter('h2, h3'));
    }
}
