<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * Pages publiques du portfolio : elles répondent, gardent leur contenu et leur aperçu de partage.
 */
class PagesTest extends WebTestCase
{
    public function testLesPagesRepondent(): void
    {
        $client = static::createClient();
        foreach (['/', '/projets/dany-ai', '/projets/dp-services', '/projets/perline-cookies'] as $url) {
            $client->request('GET', $url);
            self::assertResponseIsSuccessful($url);
        }
        $client->request('GET', '/projets/inconnu');
        self::assertResponseStatusCodeSame(404);
    }

    public function testLesAutresFichesGardentLeurCarrouselEtLeurPartage(): void
    {
        $client = static::createClient();
        foreach (['/projets/dany-ai', '/projets/perline-cookies'] as $url) {
            $crawler = $client->request('GET', $url);
            self::assertCount(1, $crawler->filter('[data-embla]'), $url);
            self::assertCount(0, $crawler->filter('[data-roles]'), $url);
            self::assertStringEndsWith('/images/og-cover.jpg', $crawler->filter('meta[property="og:image"]')->attr('content'));
        }
        $crawler = $client->request('GET', '/');
        self::assertStringEndsWith('/images/og-cover.jpg', $crawler->filter('meta[property="og:image"]')->attr('content'));
    }

    public function testLeFormulaireDeContactRefuseUnEnvoiSansJeton(): void
    {
        $client = static::createClient();
        $client->request('POST', '/contact', ['nom' => 'Test', 'email' => 'test@example.com', 'sujet' => 'Essai', 'message' => 'Essai']);
        self::assertResponseRedirects('/#contact');
        self::assertEmailCount(0);
    }
}
