<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\DomCrawler\Crawler;

/**
 * Fiche Perline Cookies : deux rôles, 22 captures expliquées, en français et en anglais,
 * sans identifiants de démo recopiés ni texte dépassé de l'ancienne fiche.
 */
class FichePerlineTest extends WebTestCase
{
    private function fiche(): Crawler
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/projets/perline-cookies');
        self::assertResponseIsSuccessful();

        return $crawler;
    }

    public function testLesDeuxRolesEtLeursVues(): void
    {
        $crawler = $this->fiche();
        $onglets = $crawler->filter('[role="tablist"] [role="tab"]');
        self::assertSame(['Client', 'Administrateur'], $onglets->filter('.r-tab__nom')->each(fn (Crawler $n) => $n->text()));
        self::assertSame(['Il compose sa box', 'Elle gère sa boutique'], $onglets->filter('.r-tab__phrase')->each(fn (Crawler $n) => $n->text()));
        self::assertStringStartsWith('La boutique a deux côtés', $crawler->filter('.r-aide')->text());
        // De 4 à 6 captures par vue ; au départ, mobile pour le client et ordinateur pour l'administrateur.
        $crawler->filter('[role="tabpanel"]')->each(function (Crawler $panneau) {
            foreach (['ordinateur', 'mobile'] as $vue) {
                $n = $panneau->filter('.r-galerie[data-vue="' . $vue . '"] .r-slide')->count();
                self::assertGreaterThanOrEqual(4, $n);
                self::assertLessThanOrEqual(6, $n);
            }
        });
        self::assertSame(['mobile', 'ordinateur'], $crawler->filter('[role="tabpanel"]')->each(fn (Crawler $p) => $p->attr('data-defaut')));
    }

    public function testLes22CapturesOntUneExplicationEnFrancaisEtEnAnglais(): void
    {
        $crawler = $this->fiche();
        $captures = $crawler->filter('.r-slide');
        self::assertCount(22, $captures);
        $captures->each(function (Crawler $c) {
            $img = $c->filter('img');
            self::assertStringStartsWith('/images/perline-cookies/', (string) $img->attr('src'));
            self::assertStringEndsWith('.webp', (string) $img->attr('src'));
            self::assertNotSame('', trim((string) $img->attr('data-en-alt')));
            self::assertSame('lazy', $img->attr('loading'));
            self::assertFileExists(dirname(__DIR__, 2) . '/public' . $img->attr('src'));
            foreach (['.r-cap__titre', '.r-cap__texte'] as $selecteur) {
                $texte = $c->filter($selecteur);
                self::assertNotSame('', trim($texte->text()));
                self::assertNotSame($texte->attr('data-fr'), $texte->attr('data-en'));
            }
        });
    }

    public function testToutLeTexteDeLaFicheADuAnglais(): void
    {
        $crawler = $this->fiche();
        $crawler->filter('main [data-fr]')->each(function (Crawler $n) {
            self::assertNotSame('', trim((string) $n->attr('data-en')), 'Pas d\'anglais pour : ' . $n->attr('data-fr'));
        });
        $sansTraduction = $crawler->filter('main h1, main h2, main h3, main h4, main p, main li, main dt, main dd, main a, main strong')
            ->reduce(fn (Crawler $n) => $n->attr('data-fr') === null && $n->filter('[data-fr]')->count() === 0)
            ->each(fn (Crawler $n) => trim($n->text()));
        $sansTraduction = array_values(array_filter($sansTraduction, fn ($t) => $t !== '' && !in_array($t, ['Perline Cookies', '03', '500+', 'Stack'], true) && !preg_match('#^\d+ / \d+$#', $t)));
        self::assertSame([], $sansTraduction);
        self::assertStringContainsString('in French', (string) $crawler->filter('.r-roles .case-media-note')->attr('data-en'));
    }

    public function testLesTextesImposesEtLaDemo(): void
    {
        $crawler = $this->fiche();
        $contexte = $crawler->filter('#etude .reveal')->first()->filter('p.muted')->each(fn (Crawler $p) => $p->text());
        self::assertStringStartsWith('Ma belle-sœur fait des cookies.', $contexte[0]);
        self::assertStringEndsWith("lui laisser plus de temps en cuisine qu'au téléphone.", $contexte[1]);
        self::assertSame("L'expérience du site. Je l'ai pensée sans designer, écran par écran, jusqu'à ce que choisir ses cookies devienne un plaisir.", $crawler->filter('.case-fierte p')->last()->text());
        self::assertSame('Seul développeur, avec Claude Code comme assistant', $crawler->filter('.case-meta dd, dl dd')->first()->text());
        // La démo : une phrase claire, et l'entrée par la page de connexion qui affiche les comptes d'essai.
        $demo = $crawler->filter('.demo-accounts');
        self::assertStringContainsString('données fictives', $demo->text());
        self::assertStringContainsString('mode test', $demo->text());
        self::assertSame('https://perlinecookies.com/login', $demo->filter('a')->attr('href'));
    }

    public function testRienDeFauxOuDeDepasse(): void
    {
        $client = static::createClient();
        // Le contenu de la fiche seulement (les mentions légales du portfolio citent son propre hébergeur).
        $html = $client->request('GET', '/projets/perline-cookies')->filter('main')->html();
        foreach (['BEM', 'Tailwind', 'Symfony 7', '19,90', '6 semaines', 'Capture d’écran', 'Hetzner', 'Mot de passe', 'demo-client@', 'demo-admin@'] as $interdit) {
            self::assertStringNotContainsString($interdit, $html, $interdit);
        }
        self::assertDoesNotMatchRegularExpression('#Demo-(Client|Admin)-\d#i', $html);
    }

    public function testLaCarteDAccueilEtLePartage(): void
    {
        $client = static::createClient();
        $accueil = $client->request('GET', '/');
        $carte = $accueil->filter('.project-card')->reduce(fn (Crawler $c) => $c->filter('h3')->text() === 'Perline Cookies');
        self::assertCount(1, $carte);
        self::assertSame(['Symfony 6.4', 'MySQL 8.4', 'Stripe', 'EasyAdmin', 'Docker Compose'], $carte->filter('.tags li')->each(fn (Crawler $n) => $n->text()));
        self::assertCount(4, $carte->filter('.laptop__screen img'));
        self::assertSame('/projets/perline-cookies', $carte->filter('.project-actions a')->last()->attr('href'));

        $fiche = $client->request('GET', '/projets/perline-cookies');
        self::assertStringEndsWith('/images/og-perline-cookies.jpg', $fiche->filter('meta[property="og:image"]')->attr('content'));
        self::assertSame('Perline Cookies — Étude de cas | Dany Dauberton', $fiche->filter('meta[property="og:title"]')->attr('content'));
        self::assertStringStartsWith('Une boutique en ligne de cookies artisanaux', $fiche->filter('meta[property="og:description"]')->attr('content'));
        self::assertFileExists(dirname(__DIR__, 2) . '/public/images/og-perline-cookies.jpg');
    }

    public function testLeBasDeFicheATroisBoutons(): void
    {
        $liens = $this->fiche()->filter('.r-fin__actions a');
        self::assertSame(['Voir la boutique ↗', 'Voir le code', 'Me contacter'], $liens->each(fn (Crawler $a) => $a->text()));
        self::assertSame('https://perlinecookies.com/', $liens->eq(0)->attr('href'));
        self::assertSame('https://github.com/Danydany140294/perline-cookies', $liens->eq(1)->attr('href'));
        self::assertSame('/#contact', $liens->eq(2)->attr('href'));
    }
}
