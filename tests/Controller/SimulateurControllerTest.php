<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class SimulateurControllerTest extends WebTestCase
{
    public function testHomePageRendersAlpineApp(): void
    {
        $client = self::createClient();
        $client->request('GET', '/');

        self::assertResponseIsSuccessful();
        self::assertSelectorExists('[x-data="fraisReels"]');
    }

    public function testHomePageSendsSecurityHeaders(): void
    {
        $client = self::createClient();
        $client->request('GET', '/');

        self::assertResponseHeaderSame('X-Frame-Options', 'DENY');
        self::assertResponseHeaderSame('X-Content-Type-Options', 'nosniff');
        self::assertResponseHasHeader('Referrer-Policy');
        self::assertResponseHasHeader('Permissions-Policy');

        $csp = (string) $client->getResponse()->headers->get('Content-Security-Policy');
        self::assertStringContainsString("default-src 'self'", $csp);
        self::assertStringContainsString("frame-ancestors 'none'", $csp);
        self::assertMatchesRegularExpression("/script-src [^;]*'nonce-/", $csp);
        self::assertStringNotContainsString('fonts.googleapis.com', (string) $client->getResponse()->getContent());
    }
}
