<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\DomCrawler\Crawler;

/**
 * Fiche DP Services : quatre rôles, 33 captures expliquées, en français et en anglais,
 * sans aucun ancien accès de démo et sans lien vers le site réel.
 */
class FicheDpServicesTest extends WebTestCase
{
    private function fiche(): Crawler
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/projets/dp-services');
        self::assertResponseIsSuccessful();

        return $crawler;
    }

    public function testLesQuatreRolesEtLeursVues(): void
    {
        $crawler = $this->fiche();
        $onglets = $crawler->filter('[role="tablist"] [role="tab"]');
        self::assertCount(4, $onglets);
        self::assertSame(
            ['Administrateur', 'Propriétaire', 'Agent', 'Visiteur'],
            $onglets->filter('.r-tab__nom')->each(fn (Crawler $n) => $n->text())
        );
        self::assertCount(4, $crawler->filter('[role="tabpanel"]'));
        // Chaque rôle a une vue ordinateur et une vue mobile, de 3 à 5 captures chacune.
        $crawler->filter('[role="tabpanel"]')->each(function (Crawler $panneau) {
            foreach (['ordinateur', 'mobile'] as $vue) {
                $n = $panneau->filter('.r-galerie[data-vue="' . $vue . '"] .r-slide')->count();
                self::assertGreaterThanOrEqual(3, $n);
                self::assertLessThanOrEqual(5, $n);
            }
        });
        // Vue de départ : ordinateur pour l'administrateur et le visiteur, mobile pour les deux autres.
        self::assertSame(
            ['ordinateur', 'mobile', 'mobile', 'ordinateur'],
            $crawler->filter('[role="tabpanel"]')->each(fn (Crawler $p) => $p->attr('data-defaut'))
        );
    }

    public function testLes33CapturesOntUneExplicationEnFrancaisEtEnAnglais(): void
    {
        $crawler = $this->fiche();
        $captures = $crawler->filter('.r-slide');
        self::assertCount(33, $captures);
        $captures->each(function (Crawler $c) {
            $img = $c->filter('img');
            self::assertNotSame('', trim((string) $img->attr('alt')));
            self::assertNotSame('', trim((string) $img->attr('data-en-alt')));
            self::assertSame('lazy', $img->attr('loading'));
            self::assertFileExists(dirname(__DIR__, 2) . '/public' . $img->attr('src'));
            foreach (['.r-cap__titre', '.r-cap__texte'] as $selecteur) {
                $texte = $c->filter($selecteur);
                self::assertNotSame('', trim($texte->text()));
                self::assertNotSame('', trim((string) $texte->attr('data-en')));
                self::assertNotSame($texte->attr('data-fr'), $texte->attr('data-en'));
            }
        });
    }

    public function testToutLeTexteDeLaFicheADuAnglais(): void
    {
        $crawler = $this->fiche();
        // Tout élément traduisible de la page a sa version anglaise, non vide.
        $crawler->filter('main [data-fr]')->each(function (Crawler $n) {
            self::assertNotNull($n->attr('data-en'), 'Pas d\'anglais pour : ' . $n->attr('data-fr'));
            self::assertNotSame('', trim((string) $n->attr('data-en')));
        });
        // Les textes visibles de la fiche sont tous traduisibles (sauf noms propres et chiffres).
        $sansTraduction = $crawler->filter('main h1, main h2, main h3, main h4, main p, main li, main dt, main dd, main a, main strong')
            ->reduce(fn (Crawler $n) => $n->attr('data-fr') === null && $n->filter('[data-fr]')->count() === 0)
            ->each(fn (Crawler $n) => trim($n->text()));
        $sansTraduction = array_values(array_filter($sansTraduction, fn ($t) => $t !== '' && !in_array($t, ['DP Services', '02', '1 / 5', '867', '6 h', 'Stack'], true) && !preg_match('#^\d+ / \d+$#', $t)));
        self::assertSame([], $sansTraduction);
        // Le titre de l'onglet et la note sur les captures en français existent en anglais.
        self::assertSame('DP Services — Case study | Dany Dauberton', $crawler->filter('title')->attr('data-en'));
        self::assertStringContainsString('in French', (string) $crawler->filter('.r-roles .case-media-note')->attr('data-en'));
    }

    public function testAucunAncienAccesDeDemo(): void
    {
        $client = static::createClient();
        foreach (['/', '/projets/dp-services'] as $url) {
            $html = (string) $client->request('GET', $url)->html();
            self::assertResponseIsSuccessful();
            self::assertStringNotContainsString('copy-field-btn', $html, $url);
            self::assertStringNotContainsString('demo-account-row', $html, $url);
            self::assertStringNotContainsStringIgnoringCase('Accès de démo', $html, $url);
            self::assertStringNotContainsStringIgnoringCase('Demo access', $html, $url);
            // Aucune adresse e-mail de compte DP Services.
            self::assertDoesNotMatchRegularExpression('#[a-z0-9._-]+@[a-z0-9-]*dpservices[a-z0-9.-]*#i', $html, $url);
            self::assertStringNotContainsString('🔑', $html, $url);
        }
    }

    public function testAucunLienVersLeSiteReelEnDehorsDeLaDemo(): void
    {
        $client = static::createClient();
        foreach (['/', '/projets/dp-services'] as $url) {
            $html = (string) $client->request('GET', $url)->html();
            preg_match_all('#(?:[a-z0-9-]+\.)*dpservicessud\.fr#i', $html, $trouves);
            self::assertNotEmpty($trouves[0], $url);
            foreach ($trouves[0] as $hote) {
                self::assertSame('demo.dpservicessud.fr', strtolower($hote), $url);
            }
        }
    }

    public function testLaCarteDAccueilEtLePartage(): void
    {
        $client = static::createClient();
        $accueil = $client->request('GET', '/');
        $carte = $accueil->filter('.project-card')->reduce(fn (Crawler $c) => $c->filter('h3')->text() === 'DP Services');
        self::assertCount(1, $carte);
        self::assertSame('https://demo.dpservicessud.fr/', $carte->filter('.project-actions a')->first()->attr('href'));
        self::assertSame('/projets/dp-services', $carte->filter('.project-actions a')->last()->attr('href'));
        self::assertNotContains('MySQL', $carte->filter('.tags li')->each(fn (Crawler $n) => $n->text()));
        self::assertCount(4, $carte->filter('.laptop__screen img'));

        $fiche = $client->request('GET', '/projets/dp-services');
        self::assertStringEndsWith('/images/og-dp-services.jpg', $fiche->filter('meta[property="og:image"]')->attr('content'));
        self::assertStringStartsWith('Un outil sur mesure pour une conciergerie', $fiche->filter('meta[property="og:description"]')->attr('content'));
        self::assertSame('DP Services — Étude de cas | Dany Dauberton', $fiche->filter('meta[property="og:title"]')->attr('content'));
        self::assertNotSame('', trim((string) $fiche->filter('meta[property="og:image:alt"]')->attr('content')));
        self::assertFileExists(dirname(__DIR__, 2) . '/public/images/og-dp-services.jpg');
    }

    public function testLeBasDeFicheATroisBoutons(): void
    {
        $crawler = $this->fiche();
        $liens = $crawler->filter('.r-fin__actions a');
        self::assertCount(3, $liens);
        self::assertSame('https://demo.dpservicessud.fr/', $liens->eq(0)->attr('href'));
        self::assertSame('https://github.com/Danydany140294/DpServices/tree/nouveau-front', $liens->eq(1)->attr('href'));
        self::assertSame('/#contact', $liens->eq(2)->attr('href'));
    }
}
