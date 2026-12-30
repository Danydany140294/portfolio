<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Symfony\Component\Routing\Attribute\Route;

class PortfolioController extends AbstractController
{
    /**
     * Récupère tous les projets avec URLs générées
     */
    private function getProjects(): array
    {
        $projects = [
            [
                'slug' => 'dany-ai',
                'index' => '01',
                'category' => 'SaaS · IA',
                'category_en' => 'SaaS · AI',
                'title' => 'DANY AI',
                'description' => "Une application qui lit les offres à ma place, note chacune sur 100 en expliquant pourquoi, prépare mes candidatures et m'entraîne aux entretiens. Pensée pour le téléphone.",
                'description_en' => "An app that reads job offers for me, scores each one out of 100 and explains why, prepares my applications and trains me for interviews. Built for the phone.",
                'tags' => ['Symfony 7', 'PostgreSQL', 'API Claude', 'PWA', 'Docker Compose'],
                // Texte d'accroche de la page d'étude de cas (différent de la carte d'accueil).
                'intro' => "Je cherchais un poste et je perdais mes journées à trier des annonces. J'ai construit l'outil que je voulais : il fait le tri, explique chaque note, prépare le dossier et ne décide jamais à ma place.",
                'intro_en' => "I was looking for a job and losing whole days sorting postings. So I built the tool I wanted: it does the sorting, explains every score, prepares the application and never decides for me.",
                // Captures au format téléphone (portrait), toutes en données fictives.
                // Tes fichiers : 1 dashboard · 2 candidatures · 3 offres · 4 fiche offre
                //                5 scoring · 6 envoi e-mail · 7 menu Plus · 8 coach d'entretien
                // L'ordre ci-dessous suit les légendes (imageAlts) : ne change l'un qu'avec l'autre.
                'images' => [
                    '1.jpg', // dashboard
                    '3.jpg', // offres triées
                    '4.jpg', // fiche offre
                    '5.jpg', // scoring
                    '6.jpg', // envoi e-mail
                    '2.jpg', // candidatures
                    '8.jpg', // coach d'entretien
                    '7.jpg', // menu Plus
                ],
                'imageFormat' => 'portrait',
                // Versions légères (480 px) pour les 3 téléphones de la carte d'accueil : gauche, centre, droite.
                // Les images pleine taille servent au carrousel de l'étude de cas.
                'cardImages' => [
                    'dany-ai-card-offres.webp',
                    'dany-ai-card-dashboard.webp',
                    'dany-ai-card-scoring.webp',
                ],
                'imageAlts' => [
                    "Tableau de bord : l'essentiel d'un coup d'œil",
                    "Les offres triées par score",
                    "Une fiche offre avec son « Très bon match »",
                    "Comment le score de 96 est calculé",
                    "Envoi par e-mail : CV adapté et lettre générée, relus avant envoi",
                    "Mes candidatures et leur état d'avancement",
                    "Coach d'entretien : une question à la fois",
                    "Menu des outils",
                ],
                'imageAlts_en' => [
                    "Dashboard: the essentials at a glance",
                    "Offers ranked by score",
                    "An offer page with its \"Very good match\"",
                    "How the score of 96 is computed",
                    "Email sending: tailored CV and generated letter, reviewed before sending",
                    "My applications and their progress",
                    "Interview coach: one question at a time",
                    "Tools menu",
                ],
                'accent' => 'coral',
                // Pas de site public : l'app réelle contient des données personnelles.
                // Le template doit masquer le bouton principal quand 'url' est null.
                'primaryCta' => null,
                'primaryCta_en' => null,
                'url' => null,
                // Dépôt non publié : le bouton « Voir le code » est masqué tant que githubUrl est null.
                'githubUrl' => null,
                'context' => "Chercher un poste, c'est lire des dizaines d'annonces pour n'en garder que quelques-unes. Les scores des plateformes sont opaques, et le suivi des candidatures finit dans un tableur oublié. Je voulais un outil qui trie à ma place, qui justifie ses choix, et qui relance au bon moment.",
                'context_en' => "Job hunting means reading dozens of postings to keep only a few. Platform scores are opaque, and application tracking ends up in a forgotten spreadsheet. I wanted a tool that ranks for me, justifies its choices, and follows up at the right time.",
                'role' => 'Concepteur et développeur : du besoin à la mise en ligne, avec Claude Code comme assistant. Symfony 7, scoring explicable, API Claude',
                'role_en' => 'Designer and developer, from the first idea to launch, with Claude Code as an assistant. Symfony 7, explainable scoring, Claude API',
                'duree' => '6 semaines',
                'duree_en' => '6 weeks',
                'objectifs' => [
                    "Trier les offres à ma place, avec un score que je peux comprendre et contester",
                    "Préparer une candidature en quelques minutes : CV adapté, lettre générée et modifiable",
                    "Ne jamais rien envoyer sans ma validation",
                    "Suivre chaque candidature et programmer les relances",
                    "M'entraîner aux entretiens, à l'écrit ou à la voix",
                    "Utiliser l'application depuis mon iPhone, partout",
                ],
                'objectifs_en' => [
                    "Rank offers for me, with a score I can understand and challenge",
                    "Prepare an application in minutes: tailored CV, generated and editable letter",
                    "Never send anything without my approval",
                    "Track every application and schedule follow-ups",
                    "Practise interviews, typed or spoken",
                    "Use the application from my iPhone, anywhere",
                ],
                'demarche' => [
                    ['titre' => 'Partir de mon propre besoin', 'titre_en' => 'Starting from my own need', 'texte' => "Je cherche un poste, j'ai donc listé ce qui me faisait perdre du temps : trier les annonces, comprendre un score, relancer. C'est devenu la liste des écrans.", 'texte_en' => "I'm looking for a job, so I listed what wasted my time: sorting postings, understanding a score, following up. That became the list of screens."],
                    ['titre' => 'Un score qu\'on peut expliquer', 'titre_en' => 'A score you can explain', 'texte' => "Chaque offre reçoit une note sur 100 : compétences (40), lieu et trajet (30), salaire (20), opportunité (10). Des critères éliminatoires passent d'abord, et chaque point est détaillé à l'écran. Pas de boîte noire.", 'texte_en' => "Each offer gets a score out of 100: skills (40), location and commute (30), salary (20), opportunity (10). Knock-out criteria come first, and every point is detailed on screen. No black box."],
                    ['titre' => 'Elle lit, trie et filtre pour moi', 'titre_en' => 'It reads, sorts and filters for me', 'texte' => "Elle collecte les offres de plusieurs sources et lit aussi les alertes reçues dans ma boîte Gmail. Les doublons sont supprimés, chaque offre est lue puis classée par score, et celles qui ne conviennent pas sont écartées. Les candidatures partent par e-mail, uniquement après ma relecture.", 'texte_en' => "It collects offers from several sources and also reads the alerts landing in my Gmail inbox. Duplicates are removed, each offer is read then ranked by score, and unsuitable ones are filtered out. Applications go out by email, only after I have reviewed them."],
                    ['titre' => "De l'offre à la candidature", 'titre_en' => 'From offer to application', 'texte' => "CV adapté à l'offre, lettre générée puis modifiable, envoi par e-mail après relecture. Chaque candidature a son suivi et ses relances programmées. Un coach d'entretien et un chat aux actions limitées complètent le parcours.", 'texte_en' => "CV tailored to the offer, generated then editable letter, email sent after review. Each application has its tracking and scheduled follow-ups. An interview coach and a chat limited to a few set actions complete the journey."],
                    ['titre' => 'Mobile et mise en ligne', 'titre_en' => 'Mobile and going live', 'texte' => "Pensée mobile d'abord : l'application s'installe sur iPhone (PWA) avec des notifications. Hébergée sur mon VPS Hetzner avec SSL. Pour ce portfolio, un mode démo isolé (base séparée, aucune clé, aucun e-mail réel) m'a permis de montrer le produit sans exposer de donnée personnelle.", 'texte_en' => "Designed mobile first: the app installs on iPhone (PWA) with notifications. Hosted on my Hetzner VPS with SSL. For this portfolio, an isolated demo mode (separate database, no keys, no real emails) let me show the product without exposing any personal data."],
                ],
                'slogan' => "L'application prépare, je décide. Elle n'envoie jamais rien à un recruteur sans ma validation.",
                'slogan_en' => "The app prepares, I decide. It never sends anything to a recruiter without my approval.",
                'fonctionnalites' => [
                    ['titre' => 'Elle trouve les offres', 'titre_en' => 'It finds the offers',
                     'texte' => "Collecte automatique deux fois par jour sur plusieurs sources, suppression des doublons, lecture de chaque annonce.",
                     'texte_en' => "Automatic collection twice a day from several sources, duplicate removal, every posting read."],
                    ['titre' => 'Elle note chaque offre', 'titre_en' => 'It scores every offer',
                     'texte' => "Un score sur 100 calculé depuis mon profil, expliqué point par point, avec élimination des offres qui ne conviennent pas. Elle apprend de mes refus sans jamais changer un score en cachette.",
                     'texte_en' => "A score out of 100 computed from my profile, explained point by point, with unsuitable offers filtered out. It learns from my rejections without ever changing a score behind my back."],
                    ['titre' => 'Elle prépare mes candidatures', 'titre_en' => 'It prepares my applications',
                     'texte' => "Lettre en trois tons, CV adapté à l'offre, fiche de préparation d'entretien, et relecture avant l'envoi par e-mail.",
                     'texte_en' => "Letter in three tones, CV tailored to the offer, interview prep sheet, and a review before sending by email."],
                    ['titre' => 'Elle suit tout', 'titre_en' => 'It tracks everything',
                     'texte' => "Étapes, relances automatiques, entretiens avec rappel et export agenda, contacts, notes, vues liste et tableau, statistiques.",
                     'texte_en' => "Stages, automatic follow-ups, interviews with reminders and calendar export, contacts, notes, list and board views, statistics."],
                    ['titre' => 'Elle me répond dans un chat', 'titre_en' => 'It answers me in a chat',
                     'texte' => "Je lui écris ou je lui dicte : elle cherche, explique un score, écrit une lettre, prépare un brouillon et lit ses réponses à voix haute.",
                     'texte_en' => "I type or dictate: it searches, explains a score, writes a letter, drafts an application and reads its answers aloud."],
                    ['titre' => "Elle m'entraîne", 'titre_en' => 'It trains me',
                     'texte' => "Coach d'entretien noté sur 5 à chaque réponse, et analyseur de CV avec score ATS et conseils.",
                     'texte_en' => "Interview coach scoring each answer out of 5, and a CV analyser with an ATS score and advice."],
                    ['titre' => 'Elle me prévient', 'titre_en' => 'It notifies me',
                     'texte' => "Alertes pour les très bonnes offres, les relances et les entretiens, rappels chaque matin, notifications push sur le téléphone.",
                     'texte_en' => "Alerts for great offers, follow-ups and interviews, daily reminders, push notifications on the phone."],
                    ['titre' => 'Mon profil et mon CV', 'titre_en' => 'My profile and my CV',
                     'texte' => "Profil complet, taux de complétion du CV, deux modèles de CV (Moderne et Sobre ATS) avec export PDF.",
                     'texte_en' => "Full profile, CV completion rate, two CV templates (Modern and Plain ATS) with PDF export."],
                    ['titre' => 'Mon compte et mes garde-fous', 'titre_en' => 'My account and safeguards',
                     'texte' => "Thème sombre ou clair, export de mes données, suppression définitive du compte, budget IA plafonné, contrôle de santé horaire.",
                     'texte_en' => "Dark or light theme, data export, permanent account deletion, capped AI budget, hourly health check."],
                ],
                'limites' => [
                    "Elle n'envoie rien toute seule",
                    "Elle ne modifie pas mon profil sans que je confirme",
                    "Elle n'invente pas de score : tout est expliqué",
                ],
                'limites_en' => [
                    "It sends nothing on its own",
                    "It never edits my profile without my confirmation",
                    "It doesn't invent scores: everything is explained",
                ],
                'resultats' => [
                    ['valeur' => '440+ tests', 'label' => 'automatisés, tous au vert', 'label_en' => 'automated, all passing'],
                    ['valeur' => '4 critères', 'valeur_en' => '4 criteria', 'label' => 'pour un score expliqué sur 100', 'label_en' => 'for an explained score out of 100'],
                    ['valeur' => 'PWA', 'label' => 'installable sur iPhone', 'label_en' => 'installable on iPhone'],
                ],
                'apprentissages' => [
                    "Rendre une IA fiable : lui interdire d'inventer et l'appuyer sur des données réelles",
                    "Séparer l'IA du reste du code pour tout tester sans l'appeler vraiment",
                    "Concevoir un score stable, dont chaque point est expliqué",
                    "Piloter un développement assisté par IA : cadrer, vérifier, corriger",
                    "Monter un mode démo isolé pour montrer un produit sans exposer de données personnelles",
                ],
                'apprentissages_en' => [
                    "Making an AI reliable: forbid it to make things up and anchor it in real data",
                    "Keeping the AI separate from the rest of the code, so everything can be tested without calling it",
                    "Designing a stable score where every point is explained",
                    "Steering AI-assisted development: scope, verify, correct",
                    "Building an isolated demo mode to show a product without exposing personal data",
                ],
            ],
            [
                'slug' => 'dp-services',
                'index' => '02',
                'category' => 'SaaS',
                'title' => 'DP Services',
                'title_en' => 'DP Services',
                // Carte de l'accueil et description de la page.
                'description' => "Un outil sur mesure pour une conciergerie : le planning des agents, les checklists sur le terrain, les demandes des propriétaires et le récapitulatif du mois.",
                'description_en' => "A tailor-made tool for a concierge business: the cleaners' schedule, on-site checklists, owners' requests and the monthly summary.",
                'tags' => ['Symfony 7.4', 'PostgreSQL 16', 'Twig', 'PWA', 'API Google Agenda', 'Docker Compose'],
                'tags_en' => ['Symfony 7.4', 'PostgreSQL 16', 'Twig', 'PWA', 'Google Calendar API', 'Docker Compose'],
                'intro' => "Une conciergerie, ça se gère vite à coups d'appels et de messages WhatsApp. J'ai construit un seul outil pour tout réunir : le planning des agents, les checklists sur le terrain, les demandes des propriétaires et le récapitulatif du mois.",
                'intro_en' => "A concierge business can quickly end up being run through phone calls and WhatsApp messages. I built a single tool to bring it all together: the cleaners' schedule, on-site checklists, owners' requests and the monthly summary.",
                'accent' => 'violet',
                // Le bouton principal ouvre la démo (jamais le site réel).
                'primaryCta' => 'Ouvrir la démo',
                'primaryCta_en' => 'Open the demo',
                'primaryCtaClass' => 'btn-fonce',
                'url' => 'https://demo.dpservicessud.fr/',
                'cardNote' => "Démo en ligne : entrez en un clic comme administrateur, propriétaire ou agent",
                'cardNote_en' => "Online demo: step in with one click as an administrator, owner or cleaner",
                // Ordinateur de la carte d'accueil : [fichier, texte alternatif FR, EN]
                'cardScreens' => [
                    ['dp-services/ordinateur-02-tableau-de-bord.webp', "Le tableau de bord de l'administrateur", "The administrator's dashboard"],
                    ['dp-services/ordinateur-03-calendrier.webp', 'Le planning de la semaine', "The week's schedule"],
                    ['dp-services/ordinateur-proprio-accueil.webp', "L'espace du propriétaire", "The owner's space"],
                    ['dp-services/ordinateur-admin-rapport.webp', "Le rapport du mois d'un propriétaire", "An owner's monthly report"],
                ],
                'githubUrl' => 'https://github.com/Danydany140294/DpServices/tree/nouveau-front',
                // Aperçu du lien partagé (propre à cette fiche).
                'share' => [
                    'title' => 'DP Services — Étude de cas | Dany Dauberton',
                    'title_en' => 'DP Services — Case study | Dany Dauberton',
                    'description' => "Un outil sur mesure pour une conciergerie : planning des agents, checklists sur le terrain, suivi des propriétaires et rapport du mois. Démo en ligne en un clic.",
                    'description_en' => "A tailor-made tool for a concierge business: cleaners' schedule, on-site checklists, owner tracking and monthly report. Online demo in one click.",
                    'image' => 'images/og-dp-services.jpg',
                    'imageAlt' => "DP Services : le planning, l'espace du propriétaire et l'écran de l'agent, captures de la démo",
                    'imageAlt_en' => "DP Services: the schedule, the owner's space and the cleaner's screen, screenshots from the demo",
                ],
                'context' => [
                    "Une amie a repris une conciergerie avec un service de ménage. Elle gérait tout depuis son téléphone : les demandes des propriétaires arrivaient sur WhatsApp, et les missions partaient aux agents sur WhatsApp aussi. Forcément, il y avait des oublis et des doublons. Et au moment de facturer, il fallait tout recompter : les ménages faits, les prestations annulées, les heures en plus.",
                    "Je lui ai créé un outil sur mesure, pour organiser le planning et les checklists de ses agents, et recevoir les demandes de chaque propriétaire au même endroit. Chacun a son compte et voit clairement ce qui le concerne. L'idée était simple : lui faciliter la vie.",
                ],
                'context_en' => [
                    "A friend took over a concierge business with a cleaning service. She ran everything from her phone: owners' requests came in on WhatsApp, and jobs went out to the cleaners on WhatsApp too. Inevitably, things were forgotten or booked twice. And when it was time to invoice, everything had to be counted again: the cleans done, the cancelled services, the extra hours.",
                    "I built her a tailor-made tool to organise her cleaners' schedule and checklists, and to receive every owner's requests in one place. Everyone has their own account and clearly sees what concerns them. The idea was simple: to make her life easier.",
                ],
                'role' => "Seul développeur, avec Claude Code comme assistant : conception, choix, tests et mise en ligne",
                'role_en' => "Sole developer, with Claude Code as an assistant: design, decisions, testing and launch",
                'duree' => 'De juin à décembre 2026, en parallèle de mon poste · 351 commits',
                'duree_en' => 'June to December 2026, alongside my job · 351 commits',
                'objectifs' => [
                    "Remplacer les appels et les messages WhatsApp par un seul outil",
                    "Un planning clair pour toute l'équipe, relié à Google Agenda",
                    "Une checklist sur le téléphone de l'agent, pour ne rien oublier",
                    "Toutes les demandes des propriétaires au même endroit",
                    "Prévenir le propriétaire quand son logement est prêt, photos à l'appui",
                    "Un récapitulatif du mois, pour facturer sans tout recompter",
                ],
                'objectifs_en' => [
                    "Replace phone calls and WhatsApp messages with a single tool",
                    "A clear schedule for the whole team, linked to Google Calendar",
                    "A checklist on the cleaner's phone, so nothing is forgotten",
                    "All owners' requests in one place",
                    "Let owners know when their property is ready, with photos",
                    "A monthly summary, to invoice without counting everything again",
                ],
                // Titres de la partie « Démarche » propres à cette fiche.
                'demarcheEyebrow' => "Ce que j'ai construit",
                'demarcheEyebrow_en' => 'What I built',
                'demarcheTitre' => 'Six briques, un seul outil',
                'demarcheTitre_en' => 'Six building blocks, one tool',
                'demarche' => [
                    ['titre' => 'La vitrine', 'titre_en' => 'The public website',
                     'texte' => "Une page publique présente les prestations. Le visiteur vérifie que son code postal est couvert, puis demande un devis.",
                     'texte_en' => "A public page presents the services. Visitors check that their postcode is covered, then ask for a quote."],
                    ['titre' => 'Le planning', 'titre_en' => 'The schedule',
                     'texte' => "L'administrateur organise les interventions dans un calendrier. Chaque changement part dans Google Agenda, et un déplacement fait dans Google revient dans l'application. Un événement supprimé dans Google annule la mission, sans jamais l'effacer.",
                     'texte_en' => "The administrator organises the jobs in a calendar. Every change is sent to Google Calendar, and a move made in Google comes back into the app. An event deleted in Google cancels the job, without ever erasing it."],
                    ['titre' => 'Sur le terrain', 'titre_en' => 'On site',
                     'texte' => "L'agent suit sa checklist sur son téléphone, prend les photos de fin pièce par pièce et peut signaler un problème. Il glisse pour terminer, avec un vrai bouton à côté. S'il manque une tâche ou une photo, il doit dire pourquoi.",
                     'texte_en' => "The cleaner follows their checklist on their phone, takes end-of-job photos room by room and can report a problem. They swipe to finish, with a real button next to it. If a task or a photo is missing, they have to say why."],
                    ['titre' => 'Le propriétaire', 'titre_en' => 'The owner',
                     'texte' => "Il demande un ménage depuis son espace, sans passer par WhatsApp, et suit chaque étape. Une fois la mission validée, il voit « Votre logement est prêt », avec les photos.",
                     'texte_en' => "They request a clean from their own space, without going through WhatsApp, and follow every step. Once the job is approved, they see “Your property is ready”, with the photos."],
                    ['titre' => 'Le récapitulatif du mois', 'titre_en' => 'The monthly summary',
                     'texte' => "Pour chaque propriétaire, l'application donne les ménages faits, les annulations et les heures réelles. Elle prépare la facture, elle ne la remplace pas. Le récapitulatif se télécharge en PDF ou part par e-mail, et peut partir tout seul le 1er du mois si on l'active.",
                     'texte_en' => "For each owner, the app gives the cleans done, the cancellations and the actual hours. It prepares the invoice; it does not replace it. The summary can be downloaded as a PDF or sent by email, and can go out on its own on the 1st of the month if switched on."],
                    ['titre' => 'La prospection', 'titre_en' => 'Prospecting',
                     'texte' => "Des fiches prospects avec un score sur 100 dont chaque point est expliqué, des modèles de messages et des devis en PDF. Un prospect peut refuser d'être recontacté, et la durée de conservation des fiches se règle.",
                     'texte_en' => "Prospect records with a score out of 100 where every point is explained, message templates and PDF quotes. A prospect can refuse to be contacted again, and how long records are kept can be set."],
                ],
                'resultats' => [
                    ['valeur' => '867', 'label' => 'tests automatisés, tous au vert', 'label_en' => 'automated tests, all passing'],
                    ['valeur' => '3 espaces', 'valeur_en' => '3 spaces', 'label' => 'un par rôle, plus la vitrine publique', 'label_en' => 'one per role, plus the public website'],
                    ['valeur' => '6 h', 'label' => 'entre deux remises à zéro de la démo', 'label_en' => 'between two demo resets'],
                ],
                'apprentissages' => [
                    "Penser chaque écran pour la personne qui l'utilise : sur le terrain, l'agent a les mains prises et un petit écran",
                    "Des textes lisibles, une prise en main facile, une navigation intuitive et fluide",
                    "Synchroniser avec Google Agenda en évitant les doublons",
                    "Traiter les données personnelles avec prudence : rien ne s'efface sans qu'on le décide, et tout se teste d'abord",
                    "Montrer un produit en ligne sans rien exposer de vrai",
                ],
                'apprentissages_en' => [
                    "Designing each screen for the person using it: on site, the cleaner has busy hands and a small screen",
                    "Readable text, easy to pick up, intuitive and smooth navigation",
                    "Syncing with Google Calendar while avoiding duplicates",
                    "Handling personal data with care: nothing is deleted unless someone decides so, and everything is tested first",
                    "Showing a product online without exposing anything real",
                ],
                // Encadré « Tester l'application » : démo publique, sans identifiant à recopier.
                'demo' => [
                    'titre' => 'Une démo ouverte à tous',
                    'titre_en' => 'A demo open to everyone',
                    'texte' => "Entrez en un clic, sans mot de passe, comme administrateur, propriétaire ou agent. Les données sont fictives et reviennent à leur état de départ toutes les 6 heures. Aucun e-mail ni SMS ne part, et les photos envoyées ne sont pas gardées.",
                    'texte_en' => "Step in with one click, no password needed, as an administrator, owner or cleaner. The data is fictional and goes back to its starting state every 6 hours. No email or text message is sent, and uploaded photos are not kept.",
                ],
                // Bas de fiche : démo, code, contact.
                'fin' => [
                    'titre' => "Envie de voir l'outil de près ?",
                    'titre_en' => 'Want a closer look at the tool?',
                    'texte' => "La démo s'ouvre en un clic, le code est en ligne, et je réponds volontiers à vos questions.",
                    'texte_en' => "The demo opens in one click, the code is online, and I'm happy to answer your questions.",
                ],
                // Composant « un onglet par rôle » (templates/project/_roles.html.twig).
                // Chaque capture : [fichier, titre FR, titre EN, explication FR, explication EN]
                'roles' => [
                    'dossier' => 'dp-services',
                    'adresse' => 'demo.dpservicessud.fr',
                    'note' => "Captures de la démo en ligne, avec des données fictives.",
                    'note_en' => "Screenshots from the online demo, with fictional data. The app is in French, so the screenshots are too.",
                    'liste' => [
                        ['id' => 'admin', 'icone' => 'agenda', 'defaut' => 'ordinateur',
                         'nom' => 'Administrateur', 'nom_en' => 'Administrator',
                         'phrase' => 'Il organise', 'phrase_en' => 'Organises',
                         'intro' => "L'administrateur organise le planning, suit les missions et prépare le mois. C'est l'espace le plus complet.",
                         'intro_en' => "The administrator organises the schedule, follows the jobs and prepares the month. It is the most complete space.",
                         'ordinateur' => [
                             ['ordinateur-02-tableau-de-bord', 'Le tableau de bord', 'The dashboard',
                              "En arrivant, on voit d'un coup d'œil les demandes en attente, les missions du jour et les fins de mission à valider. Plus rien ne se perd entre deux messages.",
                              "On arrival, you see at a glance the pending requests, today's jobs and the finished jobs waiting for approval. Nothing gets lost between two messages."],
                             ['ordinateur-03-calendrier', 'Le planning de la semaine', "The week's schedule",
                              "Chaque ménage a sa place dans le calendrier, avec son état : validé, terminé, urgent. Le planning est aussi envoyé dans Google Agenda.",
                              "Each clean has its place in the calendar, with its status: approved, done, urgent. The schedule is also sent to Google Calendar."],
                             ['ordinateur-admin-rapport', 'Le rapport du mois', 'The monthly report',
                              "Pour un propriétaire : les ménages faits avec leurs heures, les annulations et le temps total. On le télécharge en PDF ou on l'envoie par e-mail, et il sert de base à la facture.",
                              "For one owner: the cleans done with their hours, the cancellations and the total time. It can be downloaded as a PDF or sent by email, and it serves as the basis for the invoice."],
                             ['ordinateur-05-fiche-prospect', 'Une fiche prospect', 'A prospect record',
                              "Pour trouver de nouveaux clients : chaque contact a un score sur 100, et chaque point est expliqué. On sait qui appeler en premier.",
                              "To find new customers: each contact has a score out of 100, and every point is explained. You know who to call first."],
                             ['ordinateur-06-nouveau-devis', 'Un devis en quelques clics', 'A quote in a few clicks',
                              "On choisit les prestations et le total se calcule tout seul. Le devis est ensuite créé en PDF.",
                              "You choose the services and the total is worked out automatically. The quote is then created as a PDF."],
                         ],
                         'mobile' => [
                             ['mobile-admin-accueil', "La journée en un coup d'œil", 'The day at a glance',
                              "Sur le téléphone aussi : les demandes en attente, les missions du jour, puis chaque ménage avec son heure et son agent.",
                              "On the phone too: pending requests, today's jobs, then each clean with its time and its cleaner."],
                             ['mobile-admin-calendrier', 'Le calendrier du mois', "The month's calendar",
                              "Des points de couleur montrent l'état des missions de chaque jour. Les jours chargés ressortent tout de suite.",
                              "Coloured dots show the status of each day's jobs. Busy days stand out straight away."],
                             ['mobile-admin-prospect', 'Un prospect, sous le pouce', 'A prospect at your fingertips',
                              "Son score, sa prochaine action et l'historique des échanges. Appeler, écrire sur WhatsApp ou envoyer un e-mail se fait en un geste.",
                              "Their score, the next action and the history of exchanges. Calling, writing on WhatsApp or sending an email takes a single tap."],
                             ['mobile-admin-rapport', 'Le rapport, même en déplacement', 'The report, even on the move',
                              "Le détail des ménages du mois, logement par logement, avec la date et l'agent. Le tableau défile sur le côté.",
                              "The details of the month's cleans, property by property, with the date and the cleaner. The table scrolls sideways."],
                         ]],
                        ['id' => 'proprio', 'icone' => 'maison', 'defaut' => 'mobile',
                         'nom' => 'Propriétaire', 'nom_en' => 'Owner',
                         'phrase' => 'Il suit', 'phrase_en' => 'Keeps track',
                         'intro' => "Le propriétaire confie ses logements. Il demande un ménage et sait toujours où il en est, sans envoyer de message.",
                         'intro_en' => "The owner entrusts their properties. They request a clean and always know where things stand, without sending a message.",
                         'ordinateur' => [
                             ['ordinateur-proprio-accueil', 'Mon espace', 'My space',
                              "Dès l'accueil, il voit le ménage en cours et les logements prêts, avec les photos.",
                              "From the home page, they see the clean in progress and the properties that are ready, with photos."],
                             ['ordinateur-proprio-mission', 'Le suivi du ménage', 'Following the clean',
                              "Chaque étape s'affiche : demande confirmée, agent prévu, ménage, contrôle, logement prêt. Plus besoin de demander où on en est.",
                              "Every step is shown: request confirmed, cleaner planned, cleaning, check, property ready. No need to ask how things are going."],
                             ['ordinateur-proprio-pret', 'Votre logement est prêt', 'Your property is ready',
                              "Quand le ménage est validé, une fenêtre le prévient, avec la photo du logement.",
                              "When the clean is approved, a window lets them know, with a photo of the property."],
                             ['ordinateur-proprio-demande', 'Demander un ménage', 'Requesting a clean',
                              "Il choisit le logement, le jour et la prestation. La demande arrive directement dans l'outil, pas sur WhatsApp.",
                              "They choose the property, the day and the service. The request goes straight into the tool, not onto WhatsApp."],
                             ['ordinateur-proprio-rapports', 'Mes rapports mensuels', 'My monthly reports',
                              "Les 12 derniers mois, avec le nombre de ménages faits, et chaque rapport en PDF.",
                              "The last 12 months, with the number of cleans done, and each report as a PDF."],
                         ],
                         'mobile' => [
                             ['mobile-03-proprietaire-accueil', 'Mon espace', 'My space',
                              "Dès l'accueil, il voit le ménage en cours et les logements prêts, avec les photos.",
                              "From the home page, they see the clean in progress and the properties that are ready, with photos."],
                             ['mobile-proprio-mission', 'Le suivi du ménage', 'Following the clean',
                              "Chaque étape s'affiche : demande confirmée, agent prévu, ménage, contrôle, logement prêt. Plus besoin de demander où on en est.",
                              "Every step is shown: request confirmed, cleaner planned, cleaning, check, property ready. No need to ask how things are going."],
                             ['mobile-04-logement-pret', 'Votre logement est prêt', 'Your property is ready',
                              "Quand le ménage est validé, une fenêtre le prévient, avec la photo du logement.",
                              "When the clean is approved, a window lets them know, with a photo of the property."],
                             ['mobile-proprio-demande', 'Demander un ménage', 'Requesting a clean',
                              "Il choisit le logement, le jour et la prestation. La demande arrive directement dans l'outil, pas sur WhatsApp.",
                              "They choose the property, the day and the service. The request goes straight into the tool, not onto WhatsApp."],
                             ['mobile-proprio-rapports', 'Mes rapports mensuels', 'My monthly reports',
                              "Les 12 derniers mois, avec le nombre de ménages faits, et chaque rapport en PDF.",
                              "The last 12 months, with the number of cleans done, and each report as a PDF."],
                         ]],
                        ['id' => 'agent', 'icone' => 'checklist', 'defaut' => 'mobile',
                         'nom' => 'Agent', 'nom_en' => 'Cleaner',
                         'phrase' => 'Sur le terrain', 'phrase_en' => 'On site',
                         'intro' => "L'agent fait le ménage sur place. Il a son téléphone en main et peu de temps : tout tient sur un écran.",
                         'intro_en' => "The cleaner works on site, phone in hand and short of time: everything fits on one screen.",
                         'ordinateur' => [
                             ['ordinateur-agent-accueil', 'Ma journée', 'My day',
                              "Les missions du jour, l'urgence en tête, avec l'adresse et l'itinéraire. Le même espace marche aussi sur un ordinateur.",
                              "Today's jobs, the urgent one first, with the address and directions. The same space also works on a computer."],
                             ['ordinateur-agent-checklist', 'La checklist', 'The checklist',
                              "Pièce par pièce, il coche ce qui est fait. Le compteur montre ce qui reste.",
                              "Room by room, they tick off what is done. The counter shows what is left."],
                             ['ordinateur-agent-photos', 'Les photos de fin', 'End-of-job photos',
                              "Une photo par pièce pour montrer le travail fait. Le propriétaire les verra après la validation.",
                              "One photo per room to show the work done. The owner will see them once the job is approved."],
                             ['ordinateur-agent-terminer', 'Terminer la mission', 'Finishing the job',
                              "Tout est coché et les photos sont là : il glisse pour terminer, ou utilise le bouton à côté.",
                              "Everything is ticked and the photos are there: they swipe to finish, or use the button next to it."],
                         ],
                         'mobile' => [
                             ['mobile-05-agent-accueil', 'Ma journée', 'My day',
                              "Les missions du jour, l'urgence en tête, avec l'adresse et l'itinéraire.",
                              "Today's jobs, the urgent one first, with the address and directions."],
                             ['mobile-06-checklist', 'La checklist', 'The checklist',
                              "Pièce par pièce, il coche ce qui est fait. Le compteur montre ce qui reste.",
                              "Room by room, they tick off what is done. The counter shows what is left."],
                             ['mobile-07-photos-de-fin', 'Les photos de fin', 'End-of-job photos',
                              "Une photo par pièce pour montrer le travail fait. Le propriétaire les verra après la validation.",
                              "One photo per room to show the work done. The owner will see them once the job is approved."],
                             ['mobile-08-glisser-pour-terminer', 'Glisser pour terminer', 'Swipe to finish',
                              "Un geste du pouce pour finir, ou un vrai bouton à côté. S'il manque une tâche ou une photo, il doit dire pourquoi.",
                              "One swipe of the thumb to finish, or a real button next to it. If a task or a photo is missing, they have to say why."],
                         ]],
                        ['id' => 'visiteur', 'icone' => 'devis', 'defaut' => 'ordinateur',
                         'nom' => 'Visiteur', 'nom_en' => 'Visitor',
                         'phrase' => 'Il demande un devis', 'phrase_en' => 'Asks for a quote',
                         'intro' => "Le futur client découvre l'entreprise sur sa vitrine publique, puis demande un devis.",
                         'intro_en' => "A future customer discovers the business on its public website, then asks for a quote.",
                         'ordinateur' => [
                             ['ordinateur-01-vitrine', "La page d'accueil", 'The home page',
                              "Le visiteur découvre l'entreprise, ses services et la zone couverte.",
                              "The visitor discovers the business, its services and the area covered."],
                             ['ordinateur-01b-vitrine-prestations', 'Les prestations', 'The services',
                              "Chaque prestation est présentée simplement, avec un prix de départ, puis le fonctionnement en trois étapes.",
                              "Each service is presented simply, with a starting price, followed by how it works in three steps."],
                             ['ordinateur-visiteur-devis', 'Demander un devis', 'Asking for a quote',
                              "Il tape son code postal pour savoir si son secteur est couvert, puis il remplit le formulaire.",
                              "They type in their postcode to see whether their area is covered, then fill in the form."],
                         ],
                         'mobile' => [
                             ['mobile-01-vitrine', "La page d'accueil", 'The home page',
                              "Le visiteur découvre l'entreprise, ses services et la zone couverte.",
                              "The visitor discovers the business, its services and the area covered."],
                             ['mobile-02-vitrine-prestations', 'Les prestations', 'The services',
                              "Chaque prestation est présentée simplement, avec un prix de départ.",
                              "Each service is presented simply, with a starting price."],
                             ['mobile-visiteur-devis', 'Demander un devis', 'Asking for a quote',
                              "Il tape son code postal pour savoir si son secteur est couvert, puis il remplit le formulaire.",
                              "They type in their postcode to see whether their area is covered, then fill in the form."],
                         ]],
                    ],
                ],
            ],
            [
                'slug' => 'perline-cookies',
                'index' => '03',
                'category' => 'E-commerce',
                'title' => 'Perline Cookies',
                // Carte de l'accueil et description de la page.
                'description' => "La boutique en ligne des cookies de ma belle-sœur : on compose sa box, on choisit la livraison ou le retrait et on paie avec Stripe. Côté administration : les commandes, le stock et les factures.",
                'description_en' => "An online shop for my sister-in-law's cookies: you build your box, choose delivery or collection and pay with Stripe. On the admin side: orders, stock and invoices.",
                'tags' => ['Symfony 6.4', 'MySQL 8.4', 'Stripe', 'EasyAdmin', 'Docker Compose'],
                'tags_en' => ['Symfony 6.4', 'MySQL 8.4', 'Stripe', 'EasyAdmin', 'Docker Compose'],
                'intro' => "Pour commander les cookies de ma belle-sœur, il fallait l'avoir croisée sur un stand ou avoir son numéro. J'ai construit sa boutique en ligne, du choix des cookies jusqu'à la facture.",
                'intro_en' => "To order my sister-in-law's cookies, you had to have met her at a stall or have her number. I built her online shop, from choosing the cookies all the way to the invoice.",
                'accent' => 'sky',
                'primaryCta' => 'Voir la boutique',
                'primaryCta_en' => 'View the shop',
                'primaryCtaClass' => 'btn-fonce',
                'url' => 'https://perlinecookies.com/',
                'cardNote' => "Démo en ligne : données fictives et paiement en mode test",
                'cardNote_en' => "Online demo: fictional data and test-mode payment",
                // Ordinateur de la carte d'accueil : [fichier, texte alternatif FR, EN]
                'cardScreens' => [
                    ['perline-cookies/ordinateur-client-01-accueil.webp', "L'accueil de la boutique, en mosaïque", "The shop's home page, laid out as a mosaic"],
                    ['perline-cookies/ordinateur-client-04-composeur.webp', 'Le composeur de box', 'The box builder'],
                    ['perline-cookies/ordinateur-admin-01-tableau-de-bord.webp', "Le tableau de bord de l'administration", 'The admin dashboard'],
                    ['perline-cookies/ordinateur-admin-04-facture.webp', 'Une facture PDF de démonstration', 'A demo PDF invoice'],
                ],
                'githubUrl' => 'https://github.com/Danydany140294/perline-cookies',
                // Aperçu du lien partagé (propre à cette fiche).
                'share' => [
                    'title' => 'Perline Cookies — Étude de cas | Dany Dauberton',
                    'title_en' => 'Perline Cookies — Case study | Dany Dauberton',
                    'description' => "Une boutique en ligne de cookies artisanaux : composeur de box, paiement Stripe, livraison ou retrait, factures et administration. Démo en ligne, données fictives.",
                    'description_en' => "An online shop for handmade cookies: box builder, Stripe payment, delivery or collection, invoices and admin. Online demo, fictional data.",
                    'image' => 'images/og-perline-cookies.jpg',
                    'imageAlt' => "Perline Cookies : l'accueil de la boutique, le composeur de box et le tableau de bord, captures de la démo",
                    'imageAlt_en' => "Perline Cookies: the shop's home page, the box builder and the dashboard, screenshots from the demo",
                ],
                'context' => [
                    "Ma belle-sœur fait des cookies. Elle les vendait sur des stands et dans les foires. Le reste passait par le téléphone et le bouche-à-oreille : pour commander, il fallait l'avoir croisée ou connaître quelqu'un qui avait son numéro.",
                    "Je lui ai créé sa boutique en ligne. On compose sa box, on choisit la livraison ou le retrait, on paie, et la commande arrive toute prête dans son espace. L'idée : lui donner plus de visibilité, et lui laisser plus de temps en cuisine qu'au téléphone.",
                ],
                'context_en' => [
                    "My sister-in-law makes cookies. She sold them at stalls and fairs. Everything else went through the phone and word of mouth: to order, you had to have met her or know someone who had her number.",
                    "I built her an online shop. You build your box, choose delivery or collection, pay, and the order lands in her space ready to go. The idea: to give her more visibility, and to leave her more time in the kitchen than on the phone.",
                ],
                // Encadré « Ce dont je suis le plus fier » (facultatif, sous les objectifs).
                'fierte' => "L'expérience du site. Je l'ai pensée sans designer, écran par écran, jusqu'à ce que choisir ses cookies devienne un plaisir.",
                'fierte_en' => "The experience of the site. I designed it without a designer, screen by screen, until choosing your cookies became a pleasure.",
                'role' => "Seul développeur, avec Claude Code comme assistant",
                'role_en' => "Sole developer, with Claude Code as an assistant",
                'duree' => 'De mai 2025 à décembre 2026, en parallèle de mon poste · 502 commits',
                'duree_en' => 'May 2025 to December 2026, alongside my job · 502 commits',
                'objectifs' => [
                    "Commander ses cookies sans passer par le téléphone",
                    "Composer sa box de 6, 12 ou 24 cookies en quelques gestes",
                    "Laisser le choix entre la livraison et le retrait sur place",
                    "Ne valider une commande qu'une fois le paiement confirmé par Stripe",
                    "Une vue claire des commandes à préparer et du stock",
                    "Une boutique qui peut servir à une autre marque, sans toucher au code",
                ],
                'objectifs_en' => [
                    "Order cookies without going through the phone",
                    "Build a box of 6, 12 or 24 cookies in a few taps",
                    "Offer the choice between delivery and collection",
                    "Only confirm an order once Stripe has confirmed the payment",
                    "A clear view of the orders to prepare and of the stock",
                    "A shop that can serve another brand, without touching the code",
                ],
                // Titres de la partie « Démarche » propres à cette fiche.
                'demarcheEyebrow' => "Ce que j'ai construit",
                'demarcheEyebrow_en' => 'What I built',
                'demarcheTitre' => 'Six briques, une boutique',
                'demarcheTitre_en' => 'Six building blocks, one shop',
                'demarche' => [
                    ['titre' => 'La vitrine', 'titre_en' => 'The shop window',
                     'texte' => "Un accueil en mosaïque, un catalogue avec une recherche qui pardonne les fautes de frappe, et une fiche par cookie avec ses allergènes, parmi les 14 de la réglementation.",
                     'texte_en' => "A mosaic home page, a catalogue whose search forgives typos, and a page for each cookie with its allergens, out of the 14 listed by the regulations."],
                    ['titre' => 'Le composeur de box', 'titre_en' => 'The box builder',
                     'texte' => "On choisit 6, 12 ou 24 cookies, et la box se remplit sous ses yeux. Le prix et les allergènes suivent, et le stock est vérifié avant le paiement.",
                     'texte_en' => "You pick 6, 12 or 24 cookies, and the box fills up before your eyes. The price and allergens follow, and the stock is checked before payment."],
                    ['titre' => 'Le paiement', 'titre_en' => 'Payment',
                     'texte' => "Le paiement passe par Stripe. La commande n'est validée qu'à la réception d'une notification signée par Stripe, et une notification reçue deux fois ne crée ni doublon ni second e-mail.",
                     'texte_en' => "Payment goes through Stripe. The order is only confirmed when a notification signed by Stripe arrives, and a notification received twice creates neither a duplicate nor a second email."],
                    ['titre' => 'Livraison ou retrait', 'titre_en' => 'Delivery or collection',
                     'texte' => "Livraison à domicile avec un forfait, offerte à partir d'un certain montant, ou retrait gratuit sur place. Les frais sont calculés par le serveur, jamais par le navigateur.",
                     'texte_en' => "Home delivery at a flat rate, free above a set amount, or free collection. The fees are worked out by the server, never by the browser."],
                    ['titre' => 'Factures et remboursements', 'titre_en' => 'Invoices and refunds',
                     'texte' => "Chaque commande payée reçoit sa facture PDF, numérotée sans trou, qu'on ne peut plus modifier ni supprimer. Un remboursement fait dans Stripe crée un avoir rattaché à la facture.",
                     'texte_en' => "Every paid order gets its PDF invoice, numbered with no gaps, which can no longer be changed or deleted. A refund made in Stripe creates a credit note linked to the invoice."],
                    ['titre' => "L'administration", 'titre_en' => 'The admin',
                     'texte' => "Commandes, stock, catalogue et page d'accueil, avec une version pour téléphone. Une page « Mise en service » liste ce qui manque avant de vendre, puis fait passer la boutique de la démonstration au mode réel.",
                     'texte_en' => "Orders, stock, catalogue and home page, with a phone version. A “Go live” page lists what is missing before selling, then switches the shop from demo to live mode."],
                ],
                'resultats' => [
                    ['valeur' => '500+', 'label' => 'tests PHPUnit, et plus de 200 parcours testés dans un vrai navigateur', 'label_en' => 'PHPUnit tests, plus over 200 journeys tested in a real browser'],
                    ['valeur' => '1 fichier', 'valeur_en' => '1 file', 'label' => "de réglages pour l'adapter à une autre marque : nom, entreprise, thème, fonctions", 'label_en' => 'of settings to adapt it to another brand: name, company, theme, features'],
                    ['valeur' => '1 bouton', 'valeur_en' => '1 button', 'label' => 'pour passer de la démonstration à la vraie boutique, une fois tout vérifié', 'label_en' => 'to switch from the demo to the real shop, once everything is checked'],
                ],
                'apprentissages' => [
                    "Penser une boutique pour la personne qui commande, sur un petit écran, puis pour celle qui prépare",
                    "Ne jamais croire le navigateur pour un prix, des frais ou un stock",
                    "Brancher un paiement qui reste juste, même quand Stripe envoie deux fois la même notification",
                    "Des factures qu'on ne touche plus, et un avoir pour chaque remboursement",
                    "Écrire du code qui peut servir à une autre marque",
                ],
                'apprentissages_en' => [
                    "Designing a shop for the person ordering on a small screen, then for the person preparing",
                    "Never trusting the browser for a price, a fee or a stock level",
                    "Plugging in a payment that stays correct, even when Stripe sends the same notification twice",
                    "Invoices that are never touched again, and a credit note for every refund",
                    "Writing code that can serve another brand",
                ],
                // Encadré « Tester la boutique » : les identifiants d'essai sont affichés sur la page de connexion de la démo.
                'demo' => [
                    'titre' => 'Une démo ouverte à tous',
                    'titre_en' => 'A demo open to everyone',
                    'texte' => "La version en ligne est une démonstration, avec des données fictives et un paiement Stripe en mode test : aucune commande réelle n'est traitée. Les identifiants du client et de l'administrateur sont affichés sur la page de connexion, avec un bouton « Remplir ».",
                    'texte_en' => "The online version is a demo, with fictional data and Stripe payment in test mode: no real order is processed. The customer and administrator logins are shown on the sign-in page, with a “Fill in” button.",
                    'bouton' => 'Ouvrir la page de connexion ↗',
                    'bouton_en' => 'Open the sign-in page ↗',
                    'lien' => 'https://perlinecookies.com/login',
                ],
                // Bas de fiche : boutique, code, contact.
                'fin' => [
                    'titre' => 'Envie de voir la boutique de près ?',
                    'titre_en' => 'Want a closer look at the shop?',
                    'texte' => "La démo est en ligne, le code aussi, et je réponds volontiers à vos questions.",
                    'texte_en' => "The demo is online, so is the code, and I'm happy to answer your questions.",
                    'bouton' => 'Voir la boutique ↗',
                    'bouton_en' => 'View the shop ↗',
                ],
                // Composant « un onglet par rôle » (templates/project/_roles.html.twig).
                // Chaque capture : [fichier, titre FR, titre EN, explication FR, explication EN]
                'roles' => [
                    'dossier' => 'perline-cookies',
                    'adresse' => 'perlinecookies.com',
                    'aide' => "La boutique a deux côtés : celui du client, et celui de l'administration. Chacun voit seulement ce qui le concerne.",
                    'aide_en' => 'The shop has two sides: the customer side and the admin side. Each one only sees what concerns them.',
                    'note' => "Captures de la démo, prises sur une copie locale avec des données fictives.",
                    'note_en' => "Screenshots of the demo, taken on a local copy with fictional data. The shop is in French, so the screenshots are too.",
                    'liste' => [
                        ['id' => 'client', 'icone' => 'panier', 'defaut' => 'mobile',
                         'nom' => 'Client', 'nom_en' => 'Customer',
                         'phrase' => 'Il compose sa box', 'phrase_en' => 'Builds a box',
                         'intro' => "Le client découvre les cookies, compose sa box et paie, sur ordinateur comme sur téléphone.",
                         'intro_en' => "The customer browses the cookies, builds a box and pays, on a computer as well as on a phone.",
                         'ordinateur' => [
                             ['ordinateur-client-01-accueil', "L'accueil en mosaïque", 'The mosaic home page',
                              "Le cookie vedette, les boxes, la fabrication et les allergènes, chacun dans sa tuile. On voit tout de suite ce que propose la boutique.",
                              "The featured cookie, the boxes, how they are made and the allergens, each in its own tile. You see straight away what the shop offers."],
                             ['ordinateur-client-02-recherche', 'Une recherche qui pardonne les fautes', 'A search that forgives typos',
                              "« chocolt » suffit : les quatre cookies au chocolat s'affichent quand même. On filtre aussi par prix, disponibilité ou allergène.",
                              "“chocolt” is enough: the four chocolate cookies still show up. You can also filter by price, availability or allergen."],
                             ['ordinateur-client-03-fiche-produit', 'La fiche d’un cookie', 'A cookie page',
                              "Une grande photo, le prix, le stock et les allergènes. Les ingrédients et la conservation se déplient au besoin.",
                              "A large photo, the price, the stock and the allergens. The ingredients and storage advice open when needed."],
                             ['ordinateur-client-04-composeur', 'La box se remplit', 'The box fills up',
                              "On ajoute ses saveurs une à une et la box se remplit à droite. Le compteur, les allergènes et le prix suivent à chaque clic.",
                              "You add your flavours one by one and the box fills up on the right. The counter, the allergens and the price follow every click."],
                             ['ordinateur-client-05-paiement', 'Livraison ou retrait', 'Delivery or collection',
                              "Avant de payer, on choisit la livraison à domicile ou le retrait sur place, avec la date estimée. Le résumé de la commande reste à côté.",
                              "Before paying, you choose home delivery or collection, with the estimated date. The order summary stays alongside."],
                             ['ordinateur-client-06-espace-client', 'Mon compte', 'My account',
                              "La dernière commande et son état, puis l'historique, les informations et les adresses. Les factures se téléchargent depuis chaque commande.",
                              "The latest order and its status, then the history, details and addresses. Invoices can be downloaded from each order."],
                         ],
                         'mobile' => [
                             ['mobile-client-01-accueil', "L'accueil en mosaïque", 'The mosaic home page',
                              "Les tuiles passent sur deux colonnes, et la barre du bas garde l'accueil, les cookies, les boxes, le panier et le compte sous le pouce.",
                              "The tiles move to two columns, and the bottom bar keeps home, cookies, boxes, basket and account within thumb's reach."],
                             ['mobile-client-02-recherche', 'Une recherche qui pardonne les fautes', 'A search that forgives typos',
                              "« chocolt » suffit : les cookies au chocolat s'affichent quand même, en deux colonnes.",
                              "“chocolt” is enough: the chocolate cookies still show up, in two columns."],
                             ['mobile-client-03-fiche-produit', 'La fiche d’un cookie', 'A cookie page',
                              "La photo d'abord, puis le prix et les allergènes. Le bouton d'ajout reste facile à atteindre.",
                              "The photo first, then the price and allergens. The add button stays easy to reach."],
                             ['mobile-client-04-composeur', 'La box se remplit', 'The box fills up',
                              "Le composeur monte du bas de l'écran. Un « plus » par saveur, et le compteur indique où on en est : 8 sur 12.",
                              "The box builder slides up from the bottom of the screen. One “plus” per flavour, and the counter shows where you are: 8 out of 12."],
                             ['mobile-client-05-paiement', 'Livraison ou retrait', 'Delivery or collection',
                              "Le total à payer en haut, puis le choix entre la livraison et le retrait, avec la date estimée.",
                              "The total to pay at the top, then the choice between delivery and collection, with the estimated date."],
                             ['mobile-client-06-espace-client', 'Mon compte', 'My account',
                              "La dernière commande et son suivi, puis l'historique, les informations et les adresses.",
                              "The latest order and its tracking, then the history, details and addresses."],
                         ]],
                        ['id' => 'admin', 'icone' => 'boutique', 'defaut' => 'ordinateur',
                         'nom' => 'Administrateur', 'nom_en' => 'Administrator',
                         'phrase' => 'Elle gère sa boutique', 'phrase_en' => 'Runs her shop',
                         'intro' => "Côté administration, elle suit les commandes, le stock et le catalogue, sur ordinateur comme sur téléphone.",
                         'intro_en' => "On the admin side, she follows orders, stock and the catalogue, on a computer as well as on a phone.",
                         'ordinateur' => [
                             ['ordinateur-admin-01-tableau-de-bord', 'Le tableau de bord', 'The dashboard',
                              "Une alerte quand un stock devient faible, les commandes du jour, celles à préparer et le chiffre d'affaires. On voit tout de suite par quoi commencer.",
                              "An alert when stock runs low, today's orders, those to prepare and the takings. You can see straight away where to start."],
                             ['ordinateur-admin-02-commandes', 'Les commandes', 'The orders',
                              "Toutes les commandes avec leur état, leur montant et leur mode : livraison ou retrait. Une commande ne se supprime jamais : on l'annule.",
                              "Every order with its status, amount and mode: delivery or collection. An order is never deleted: it is cancelled."],
                             ['ordinateur-admin-03-cookies', 'Les cookies et le stock', 'Cookies and stock',
                              "Chaque cookie avec son prix, son stock et sa disponibilité. Un interrupteur le met à la une ou le retire de la vente.",
                              "Each cookie with its price, stock and availability. A switch puts it in the spotlight or takes it off sale."],
                             ['ordinateur-admin-04-facture', 'La facture PDF', 'The PDF invoice',
                              "Créée toute seule pour chaque commande payée, numérotée sans trou, et jamais modifiée ensuite. En démonstration, elle porte la mention « sans valeur fiscale ». Le client la télécharge depuis son compte.",
                              "Created automatically for every paid order, numbered with no gaps, and never changed afterwards. In the demo, it is marked “no tax value”. The customer downloads it from their account."],
                             ['ordinateur-admin-05-theme-sombre', 'Clair ou sombre', 'Light or dark',
                              "Le même tableau de bord en thème sombre. Le choix est gardé, et suit celui de l'ordinateur par défaut.",
                              "The same dashboard in dark theme. The choice is remembered, and follows the computer's setting by default."],
                         ],
                         'mobile' => [
                             ['mobile-admin-01-tableau-de-bord', 'Le tableau de bord', 'The dashboard',
                              "Les alertes de stock, puis les commandes du jour et celles à préparer, lisibles sur un petit écran.",
                              "Stock alerts, then today's orders and those to prepare, readable on a small screen."],
                             ['mobile-admin-02-administration-mobile', "L'administration mobile", 'Mobile admin',
                              "Une page pensée pour le téléphone : on cherche une commande et on la fait passer à l'étape suivante d'un geste. Rien ne s'y supprime.",
                              "A page designed for the phone: you look up an order and move it to the next step with one tap. Nothing can be deleted there."],
                             ['mobile-admin-03-commandes', 'Les commandes', 'The orders',
                              "Chaque commande devient une carte : numéro, client, état, montant et mode.",
                              "Each order becomes a card: number, customer, status, amount and mode."],
                             ['mobile-admin-04-cookies', 'Les cookies et le stock', 'Cookies and stock',
                              "Le prix, le stock et la disponibilité de chaque cookie, avec ses interrupteurs.",
                              "The price, stock and availability of each cookie, with its switches."],
                             ['mobile-admin-05-theme-sombre', 'Clair ou sombre', 'Light or dark',
                              "Le tableau de bord en thème sombre, aussi sur téléphone.",
                              "The dashboard in dark theme, on the phone too."],
                         ]],
                    ],
                ],
            ],
        ];

        // Ajouter les URLs générées à chaque projet
        foreach ($projects as &$project) {
            $project['projectUrl'] = '/projets/' . $project['slug'];
        }

        return $projects;
    }

    #[Route('/', name: 'app_home', methods: ['GET'])]
    public function home(): Response
    {
        return $this->render('home/index.html.twig', [
            'projects' => $this->getProjects(),
            'parcours' => [
                [
                    'periode' => 'Novembre 2013 — Novembre 2020',
                    'periode_en' => 'November 2013 — November 2020',
                    'titre' => 'Militaire',
                    'titre_en' => 'Soldier',
                    'sous' => 'Armée de Terre · Le Mans',
                    'sous_en' => 'French Army · Le Mans',
                    'chips' => [['Caporal', 'Corporal'], ['Vigipirate', 'Vigipirate'], ['Opex', 'Overseas operations']],
                    'texte' => "Sept ans de service, avec des missions Vigipirate et des Opex. J'y ai appris la rigueur, la discipline, l'autonomie et le sens de l'organisation.",
                    'texte_en' => 'Seven years of service, including Vigipirate missions and overseas operations. I learned rigour, discipline, autonomy and a sense of organisation.',
                ],
                [
                    'periode' => 'Avril 2021 — Juillet 2023',
                    'periode_en' => 'April 2021 — July 2023',
                    'titre' => 'Deux postes administratifs',
                    'titre_en' => 'Two administrative roles',
                    'sous' => 'Avant le code',
                    'sous_en' => 'Before coding',
                    'jobs' => [
                        [
                            'titre' => 'Assistant administratif des ventes',
                            'titre_en' => 'Sales administrative assistant',
                            'lieu' => 'Sud Fromages',
                            'lieu_en' => 'Sud Fromages',
                            'periode' => 'Avril 2021 — Juillet 2022',
                            'periode_en' => 'April 2021 — July 2022',
                            'chips' => [['Facturation', 'Invoicing'], ['Comptabilité', 'Accounting'], ['Gestion de commandes', 'Order management'], ['Planification', 'Scheduling']],
                        ],
                        [
                            'titre' => 'Assistance technique (CDD)',
                            'titre_en' => 'Technical support (fixed-term)',
                            'lieu' => 'Régie des Eaux de Montpellier',
                            'lieu_en' => 'Régie des Eaux de Montpellier',
                            'periode' => 'Septembre 2022 — Juillet 2023',
                            'periode_en' => 'September 2022 — July 2023',
                            'chips' => [['Planning des techniciens', 'Technician scheduling'], ['Ordres de mission', 'Work orders'], ['Astreinte', 'On-call duty']],
                        ],
                    ],
                ],
                [
                    'periode' => 'Septembre 2023 — Juillet 2024',
                    'periode_en' => 'September 2023 — July 2024',
                    'titre' => 'Titre Professionnel Développeur Web et Web Mobile',
                    'titre_en' => 'Professional Title: Web and Web Mobile Developer',
                    'sous' => 'Niveau 5 (Bac+2) · École Beweb, Montpellier',
                    'sous_en' => 'Level 5 (2-year degree) · Beweb School, Montpellier',
                    'texte' => 'Formation intensive en développement front-end et back-end, gestion de projets agiles, bonnes pratiques et sécurité web.',
                    'texte_en' => 'Intensive training in front-end and back-end development, agile project management, best practices and web security.',
                ],
                [
                    'periode' => 'Mars 2024 — Mai 2024',
                    'periode_en' => 'March 2024 — May 2024',
                    'titre' => 'Développeur web (stage)',
                    'titre_en' => 'Web developer (internship)',
                    'sous' => 'Beenome · Saint-Jean-de-Védas',
                    'sous_en' => 'Beenome · Saint-Jean-de-Védas',
                    'items' => [
                        ['Intégration de sites WordPress / WooCommerce avec Bricks Builder', 'Building WordPress / WooCommerce sites with Bricks Builder'],
                        ['Reproduction de templates e-commerce à partir de maquettes', 'Recreating e-commerce templates from mockups'],
                    ],
                ],
                [
                    'periode' => "Novembre 2024 — Aujourd'hui",
                    'periode_en' => 'November 2024 — Today',
                    'now' => true,
                    'titre' => 'Chargé de coordination et auditeur des visites médicales',
                    'titre_en' => 'Medical visit coordinator and auditor',
                    'sous' => "OFII · Office français de l'immigration et de l'intégration (Préfecture de Montpellier)",
                    'sous_en' => 'OFII · French Office for Immigration and Integration (Montpellier Prefecture)',
                    'items' => [
                        ['Coordination des visites médicales des étrangers arrivant en France', 'Coordinating the medical visits of foreigners arriving in France'],
                        ['Audit des usagers et orientation', 'User audits and guidance'],
                        ['Suivi des dossiers et communication avec de multiples interlocuteurs', 'Case follow-up and communication with many contacts'],
                        ['En parallèle : conception de 3 applications Symfony', 'In parallel: designing 3 Symfony applications'],
                    ],
                    'closing' => [
                        'lead' => 'En poste, et en recherche active.',
                        'lead_en' => 'Currently employed, and actively looking.',
                        'texte' => 'Ouvert à un CDI, un CDD ou des missions freelance, à distance. Trois projets à découvrir ci-dessus.',
                        'texte_en' => 'Open to a permanent role, a fixed-term contract or freelance assignments, remote. Three projects to discover above.',
                        'chips' => [['CDI', 'Permanent'], ['CDD', 'Fixed-term'], ['Freelance', 'Freelance'], ['À distance', 'Remote']],
                    ],
                ],
            ],
            'skills' => [
                [
                    'categorie' => 'Back-end',
                    'accent' => 'violet',
                    'items' => [
                        ['nom' => 'PHP 8', 'note' => "Mon langage principal, utilisé sur tous mes projets en programmation orientée objet.", 'note_en' => "My main language, used on all my projects with object-oriented programming."],
                        ['nom' => 'Symfony', 'note' => "Le framework de Perline Cookies (6.4), DP Services et DANY AI (7) : Doctrine, formulaires, sécurité, rôles et événements.", 'note_en' => "The framework behind Perline Cookies (6.4), DP Services and DANY AI (7): Doctrine, forms, security, roles and events."],
                        ['nom' => 'MySQL', 'note' => "La base de Perline Cookies, pensée pour un vrai usage : produits, commandes et stocks.", 'note_en' => "The Perline Cookies database, designed for real-world use: products, orders and stock."],
                        ['nom' => 'PostgreSQL', 'note' => "La base de DANY AI (offres, scores, candidatures) et de DP Services (planning, missions, propriétaires).", 'note_en' => "The database behind DANY AI (offers, scores, applications) and DP Services (schedule, jobs, owners)."],
                        ['nom' => 'PHPUnit', 'note' => "Plus de 440 tests automatisés sur DANY AI, pour vérifier que rien ne casse quand je modifie le code.", 'note_en' => "Over 440 automated tests on DANY AI, to check that nothing breaks when I change the code."],
                        ['nom' => 'Docker Compose', 'note' => "Le même environnement en local et en production, sans surprise au déploiement.", 'note_en' => "The same environment locally and in production, with no surprises at deployment."],
                    ],
                ],
                [
                    'categorie' => 'Front-end',
                    'accent' => 'sky',
                    'items' => [
                        ['nom' => 'HTML5', 'note' => "Des pages bien structurées, lisibles par tous, y compris les lecteurs d'écran.", 'note_en' => "Well-structured pages, readable by everyone, including screen readers."],
                        ['nom' => 'CSS3', 'note' => "Des interfaces pensées mobile d'abord, avec Flexbox, Grid et quelques animations bien placées.", 'note_en' => "Mobile-first interfaces, with Flexbox, Grid and a few well-placed animations."],
                        ['nom' => 'JavaScript (ES6+)', 'note' => "Ce qu'il faut pour rendre l'interface vivante : DOM, fetch, carrousels et thème clair/sombre.", 'note_en' => "What it takes to bring the interface to life: DOM, fetch, carousels and light/dark theme."],
                        ['nom' => 'PWA', 'note' => "Des applications qui s'installent sur le téléphone comme une vraie application : DANY AI et DP Services.", 'note_en' => "Applications that install on the phone like a native app: DANY AI and DP Services."],
                        ['nom' => 'Twig', 'note' => "Des templates découpés en blocs réutilisables, pour ne jamais écrire deux fois la même chose.", 'note_en' => "Templates split into reusable blocks, so I never write the same thing twice."],
                        ['nom' => 'FullCalendar', 'note' => "Le planning des premières versions de DP Services, avant que je le refasse en pages rendues par le serveur.", 'note_en' => "The schedule in the early versions of DP Services, before I rebuilt it as server-rendered pages."],
                    ],
                ],
                [
                    'categorie' => 'APIs & Services',
                    'accent' => 'coral',
                    'items' => [
                        ['nom' => 'Stripe', 'note' => "Le paiement de Perline Cookies, avec un webhook qui valide la commande seulement une fois l'argent reçu.", 'note_en' => "The Perline Cookies payment, with a webhook that confirms the order only once the money has been received."],
                        ['nom' => 'OpenStreetMap (Nominatim)', 'note' => "La recherche de prospects de DP Services : trouver les conciergeries et les agences d'une ville, avec un nombre d'appels limité et des réponses gardées en cache.", 'note_en' => "The DP Services prospect search: finding concierge businesses and agencies in a town, with a capped number of calls and cached answers."],
                        ['nom' => 'Google Calendar API', 'note' => "Les missions de DP Services arrivent directement dans l'agenda de chacun.", 'note_en' => "DP Services missions arrive directly in everyone's calendar."],
                        ['nom' => 'Brevo', 'note' => "Tous les e-mails automatiques de mes projets : confirmations, notifications et formulaire de contact.", 'note_en' => "Every automatic email in my projects: confirmations, notifications and contact form."],
                        ['nom' => 'Claude API (Anthropic)', 'note' => "Au cœur de DANY AI, mon projet d'aide à la recherche d'emploi : scoring expliqué, lettres, coach d'entretien et chat.", 'note_en' => "At the heart of DANY AI, my job-search assistant: explained scoring, letters, interview coach and chat."],
                    ],
                ],
                [
                    'categorie' => 'Outils & Workflows',
                    'categorie_en' => 'Tools & Workflows',
                    'accent' => 'sky',
                    'items' => [
                        ['nom' => 'Git & GitHub', 'note' => "Tous mes projets sont versionnés, du premier commit à la mise en production.", 'note_en' => "All my projects are versioned, from the first commit to production."],
                        ['nom' => 'Figma', 'note' => "Je dessine les écrans avant de les coder, pour savoir où je vais.", 'note_en' => "I design the screens before coding them, so I know where I'm going."],
                        ['nom' => 'Hébergement Hetzner', 'nom_en' => 'Hetzner hosting', 'note' => "Mes sites tournent sur mon propre VPS : déploiement, SSL, crons et mises à jour, je gère tout.", 'note_en' => "My sites run on my own VPS: deployment, SSL, crons and updates, I handle everything."],
                    ],
                ],
            ],
            'methode' => [
                [
                    'num' => '01',
                    'titre' => 'Comprendre le besoin',
                    'texte' => 'Écouter sans juger, reformuler, explorer avant d\'écrire la première ligne de code.',
                ],
                [
                    'num' => '02',
                    'titre' => 'Concevoir avec des wireframes',
                    'texte' => 'Maquetter vite pour valider les parcours, le vocabulaire métier et les interactions clés.',
                ],
                [
                    'num' => '03',
                    'titre' => 'Développer une solution fiable',
                    'texte' => 'Code lisible, structuré et testable. Pensé pour durer et facile à maintenir.',
                ],
                [
                    'num' => '04',
                    'titre' => 'Tester et itérer',
                    'texte' => 'Mesurer les résultats, recueillir les retours utilisateurs et améliorer les détails progressivement.',
                ],
            ],
        ]);
    }

    #[Route('/projets/{slug}', name: 'project_show', methods: ['GET'])]
    public function projectShow(string $slug): Response
    {
        $allProjects = $this->getProjects();

        // Chercher le projet
        $project = null;
        foreach ($allProjects as $p) {
            if ($p['slug'] === $slug) {
                $project = $p;
                break;
            }
        }

        if (!$project) {
            throw $this->createNotFoundException('Projet introuvable.');
        }

        // Chercher le projet suivant
        $projectSlugs = array_column($allProjects, 'slug');
        $currentIndex = array_search($slug, $projectSlugs, true);
        $nextSlug = $projectSlugs[$currentIndex + 1] ?? null;

        $other = null;
        if ($nextSlug !== null) {
            foreach ($allProjects as $p) {
                if ($p['slug'] === $nextSlug) {
                    $other = $p;
                    break;
                }
            }
        }

        return $this->render('project/show.html.twig', [
            'project' => $project,
            'other' => $other,
        ]);
    }

    #[Route('/contact', name: 'app_contact', methods: ['POST'])]
    /**
     * Formulaire de contact. Le résultat est gardé pour une seule page (flash « contact ») :
     * - succès : ['statut' => 'ok'] ;
     * - erreur : ['statut' => 'erreur', 'erreurs' => codes, 'saisie' => ce que la personne a écrit, remis dans les champs].
     * Codes : nom, email, sujet, message (champ à corriger), session (jeton expiré), envoi (panne d'envoi).
     * Les textes affichés, en français et en anglais, sont dans templates/home/index.html.twig.
     */
    public function contact(Request $request, MailerInterface $mailer): Response
    {
        $nom = trim((string) $request->request->get('nom'));
        $emailVisiteur = trim((string) $request->request->get('email'));
        $sujet = trim((string) $request->request->get('sujet'));
        $message = trim((string) $request->request->get('message'));
        $saisie = ['nom' => $nom, 'email' => $emailVisiteur, 'sujet' => $sujet, 'message' => $message];

        if (!$this->isCsrfTokenValid('contact', (string) $request->request->get('_token'))) {
            return $this->retourContact('erreur', ['session'], $saisie);
        }

        $erreurs = [];
        if ($nom === '') {
            $erreurs[] = 'nom';
        }
        if (!filter_var($emailVisiteur, FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = 'email';
        }
        if ($sujet === '') {
            $erreurs[] = 'sujet';
        }
        if ($message === '') {
            $erreurs[] = 'message';
        }
        if ($erreurs) {
            return $this->retourContact('erreur', $erreurs, $saisie);
        }

        $email = (new Email())
            ->from('dany140294@hotmail.com')
            ->to('dany.dev19922@gmail.com')
            ->replyTo($emailVisiteur)
            ->subject('[Portfolio] ' . $sujet)
            ->text("De : $nom ($emailVisiteur)\n\n$message");

        try {
            $mailer->send($email);
        } catch (TransportExceptionInterface) {
            return $this->retourContact('erreur', ['envoi'], $saisie);
        }

        return $this->retourContact('ok');
    }

    /** Garde le résultat pour la page suivante et ramène la personne au message, près du formulaire. */
    private function retourContact(string $statut, array $erreurs = [], array $saisie = []): Response
    {
        $this->addFlash('contact', ['statut' => $statut, 'erreurs' => $erreurs, 'saisie' => $saisie]);

        return $this->redirectToRoute('app_home', ['_fragment' => 'contact-retour']);
    }
}