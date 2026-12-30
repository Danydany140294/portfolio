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
                'tags' => ['Symfony 7.4', 'PostgreSQL 16', 'Twig', 'FullCalendar', 'API Google Agenda', 'Docker Compose'],
                'tags_en' => ['Symfony 7.4', 'PostgreSQL 16', 'Twig', 'FullCalendar', 'Google Calendar API', 'Docker Compose'],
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
                'description' => "Une boutique de cookies artisanaux, du choix du produit jusqu'au paiement Stripe. Côté gérant, un dashboard pour suivre les commandes et ne jamais tomber en rupture de stock.",
                'description_en' => "An artisan cookie shop, from choosing a product all the way to Stripe payment. On the owner's side, a dashboard to track orders and never run out of stock.",
                'tags' => ['Symfony 7', 'MySQL', 'Stripe', 'Docker Compose'],
                'images' => [
                    'Capture d’écran (315).png',
                    'Capture d’écran (316).png',
                    'Capture d’écran (317).png',
                    'Capture d’écran (318).png',
                    'Capture d’écran (319).png',
                    'Capture d’écran (321).png',
                ],
                'accent' => 'sky',
                'primaryCta' => 'Visiter le site',
                'primaryCta_en' => 'Visit the site',
                'url' => 'https://perlinecookies.com/',
                'mediaNote' => "💻 Captures de la boutique en ligne, entièrement responsive dès 360 px.",
                'mediaNote_en' => "💻 Screenshots of the live shop, fully responsive from 360 px.",
                'githubUrl' => 'https://github.com/Danydany140294/perline-cookies',
                'context' => "Une artisane pâtissière vendait ses cookies en direct et voulait passer à la vente en ligne. Le besoin : que les clients composent leur box et paient depuis leur téléphone en quelques minutes, et qu'elle puisse suivre ses commandes et ses stocks d'un coup d'œil. Le tout sans perdre l'univers chaleureux de sa marque.",
                'context_en' => "An artisan pastry chef was selling her cookies in person and wanted to start selling online. The need: let customers build their box and pay from their phone in a few minutes, while she can follow her orders and stock at a glance. All without losing the warm feel of her brand.",
                'role' => 'Développeur full-stack, seul sur le projet : conception, back-end Symfony, paiement Stripe et mise en production',
                'role_en' => 'Full-stack developer, solo on the project: design, Symfony back-end, Stripe payment and production deployment',
                'duree' => '6 semaines',
                'duree_en' => '6 weeks',
                'objectifs' => [
                    "Donner envie dès la première image : de grandes photos, une palette crème et rose fidèle à la marque",
                    "Commander vite : choix d'une box de 6, 12 ou 24 cookies, puis paiement en trois étapes",
                    "Penser mobile d'abord, puisque la majorité des clients commandent depuis leur téléphone",
                    "Ne valider une commande qu'une fois le paiement confirmé par Stripe",
                    "Donner à la gérante une vue claire de ce qu'il reste à préparer",
                ],
                'objectifs_en' => [
                    "Make people want it from the first image: large photos, a cream and pink palette true to the brand",
                    "Order quickly: choose a box of 6, 12 or 24 cookies, then pay in three steps",
                    "Think mobile first, since most customers order from their phone",
                    "Only validate an order once payment is confirmed by Stripe",
                    "Give the owner a clear view of what is left to prepare",
                ],
                'demarche' => [
                    ['titre' => 'Direction artistique', 'titre_en' => 'Art direction', 'texte' => "J'ai démarré avec Tailwind, puis je suis passé à du CSS écrit à la main en BEM pour garder la main sur chaque détail de la palette crème et rose.", 'texte_en' => "I started with Tailwind, then switched to hand-written BEM CSS to keep control over every detail of the cream and pink palette."],
                    ['titre' => 'Modélisation des données', 'titre_en' => 'Data modelling', 'texte' => "Produits, box, commandes, adresses et utilisateurs avec Doctrine. Les box de 6, 12 ou 24 cookies ont chacune leur prix, ce qui a demandé de bien penser les relations entre entités.", 'texte_en' => "Products, boxes, orders, addresses and users with Doctrine. The boxes of 6, 12 or 24 cookies each have their own price, which required careful thinking about the relationships between entities."],
                    ['titre' => "Parcours d'achat", 'titre_en' => 'Purchase journey', 'texte' => "Panier en session, connexion obligatoire avant le paiement, choix de l'adresse. J'ai corrigé plusieurs bugs de panier (quantités, suppression) pour que le parcours ne casse jamais.", 'texte_en' => "Session-based cart, mandatory login before payment, address selection. I fixed several cart bugs (quantities, removal) so the journey never breaks."],
                    ['titre' => 'Paiement Stripe', 'titre_en' => 'Stripe payment', 'texte' => "Une commande n'est validée qu'une fois le paiement confirmé par Stripe, via une notification signée (webhook). Un contrôle bloque les doublons si Stripe envoie deux fois la même notification.", 'texte_en' => "An order is only confirmed once Stripe has validated the payment, through a signed notification (webhook). A check blocks duplicates if Stripe sends the same notification twice."],
                    ['titre' => 'Sécurité et e-mails', 'titre_en' => 'Security and emails', 'texte' => "Connexion limitée à 5 tentatives par quart d'heure. E-mails de confirmation via Symfony Mailer, après avoir réglé un conflit avec la file d'attente Messenger.", 'texte_en' => "Login limited to 5 attempts per fifteen minutes. Confirmation emails via Symfony Mailer, after resolving a conflict with the Messenger queue."],
                    ['titre' => 'Mise en production', 'titre_en' => 'Going live', 'texte' => "Quatre conteneurs Docker sur un VPS Hetzner, certificat SSL renouvelé automatiquement. Je gère le serveur de bout en bout.", 'texte_en' => "Four Docker containers on a Hetzner VPS, SSL certificate renewed automatically. I manage the server end to end."],
                ],
                'resultats' => [
                    ['valeur' => '3 étapes', 'valeur_en' => '3 steps', 'label' => 'jusqu\'à la commande', 'label_en' => 'to place an order'],
                    ['valeur' => '360 px', 'label' => 'largeur minimale prise en charge', 'label_en' => 'minimum supported width'],
                    ['valeur' => 'En ligne', 'valeur_en' => 'Live', 'label' => 'depuis 2026', 'label_en' => 'since 2026'],
                ],
                'apprentissages' => [
                    "Organiser les données d'une boutique en ligne (produits, commandes, clients)",
                    "Brancher un paiement sécurisé (Stripe)",
                    "Suivre les stocks et les commandes",
                    "Concevoir une expérience mobile efficace",
                ],
                'apprentissages_en' => [
                    "Organising the data of an online shop (products, orders, customers)",
                    "Plugging in a secure payment (Stripe)",
                    "Keeping track of stock and orders",
                    "Designing an effective mobile experience",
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
                        ['nom' => 'Symfony 7', 'note' => "Le framework de Perline Cookies, DP Services et DANY AI : Doctrine, formulaires, sécurité, rôles et événements.", 'note_en' => "The framework behind Perline Cookies, DP Services and DANY AI: Doctrine, forms, security, roles and events."],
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