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
        $client->request('POST', '/contact', ['nom' => 'Test', 'email' => 'test@example.com', 'sujet' => 'Essai', 'message' => 'Mon texte']);
        self::assertResponseRedirects('/#contact-retour');
        self::assertEmailCount(0);
        $crawler = $client->followRedirect();
        self::assertSelectorExists('#contact-retour.contact-retour--erreur[role="alert"]');
        self::assertSelectorTextContains('#contact-retour', 'envoyer à nouveau');
        // Le texte écrit est remis dans les champs.
        self::assertSame('Test', $crawler->filter('#nom')->attr('value'));
        self::assertSame('Mon texte', $crawler->filter('#message')->text());
    }

    public function testLeFormulaireDeContactConfirmeLEnvoi(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/');
        self::assertSelectorNotExists('#contact-retour');
        $form = $crawler->filter('.contact-form')->form([
            'nom' => 'Camille Test', 'email' => 'camille@example.com', 'sujet' => 'Essai', 'message' => 'Bonjour, ceci est un essai.',
        ]);
        $client->submit($form);
        self::assertResponseRedirects('/#contact-retour');
        // MAILER_DSN=null://null en test : le message est préparé mais ne part nulle part.
        self::assertEmailCount(1);
        $email = self::getMailerMessage();
        self::assertEmailHeaderSame($email, 'Subject', '[Portfolio] Essai');
        self::assertEmailHeaderSame($email, 'Reply-To', 'camille@example.com');

        $crawler = $client->followRedirect();
        self::assertSelectorExists('#contact-retour.contact-retour--ok[role="status"][tabindex="-1"]');
        $retour = $crawler->filter('#contact-retour .contact-retour__titre');
        self::assertSame('Merci, votre message est bien parti.', $retour->text());
        self::assertSame('Thank you, your message has been sent.', $retour->attr('data-en'));
        // Après un envoi réussi, les champs sont vides, et le message ne revient pas à la page suivante.
        self::assertSame('', (string) $crawler->filter('#nom')->attr('value'));
        $client->request('GET', '/');
        self::assertSelectorNotExists('#contact-retour');
    }

    public function testLeFormulaireDeContactDitQuoiCorrigerSansEffacerLeTexte(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/');
        $form = $crawler->filter('.contact-form')->form([
            'nom' => 'Camille Test', 'email' => 'pas-une-adresse', 'sujet' => '', 'message' => 'Mon long message.',
        ]);
        $client->submit($form);
        self::assertResponseRedirects('/#contact-retour');
        self::assertEmailCount(0);

        $crawler = $client->followRedirect();
        self::assertSelectorExists('#contact-retour.contact-retour--erreur[role="alert"]');
        $liens = $crawler->filter('#contact-retour li a');
        self::assertSame(['#email', '#sujet'], $liens->each(fn ($a) => $a->attr('href')));
        self::assertStringContainsString('adresse e-mail valide', $liens->eq(0)->text());
        self::assertStringContainsString('valid email address', (string) $liens->eq(0)->attr('data-en'));
        // Champs à corriger signalés, texte conservé.
        self::assertSame('true', $crawler->filter('#email')->attr('aria-invalid'));
        self::assertSame('email-erreur', $crawler->filter('#email')->attr('aria-describedby'));
        self::assertSelectorExists('#email-erreur');
        self::assertSame('true', $crawler->filter('#sujet')->attr('aria-invalid'));
        self::assertNull($crawler->filter('#nom')->attr('aria-invalid'));
        self::assertSame('Camille Test', $crawler->filter('#nom')->attr('value'));
        self::assertSame('pas-une-adresse', $crawler->filter('#email')->attr('value'));
        self::assertSame('Mon long message.', $crawler->filter('#message')->text());
    }
}
