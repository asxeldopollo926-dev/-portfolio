<?php
/**
 * ============================================================
 *  CONFIGURATION DU PORTFOLIO — modifie tout ici.
 * ============================================================
 */

$site = [
    'name'      => 'ASXEL',
    'fullname'  => 'Dopollo Asxel',
    'role'      => 'Développeur Full-Stack · Web & Mobile',
    'tagline'   => 'Je conçois des sites, des plateformes de gestion et des applications mobiles rapides, élégantes et pensées pour le business.',
    'location'  => 'Cotonou, Bénin',
    'email'     => 'asxeldopollo926@gmail.com',
    'phone'     => '01 57 59 72 6',      // affichage (vérifie le numéro)
    'whatsapp'  => '229015759726',      // format international sans « + » : 229 + numéro
    'photo'     => 'assets/img/profile.png',
    'cv'        => '',                 // ex: 'assets/cv.pdf'
    'available' => true,
];

/* Compétences principales (icônes : https://simpleicons.org) */
$skills = [
    ['name' => 'PHP',        'icon' => 'php',        'level' => 92, 'desc' => 'Back-end, API, authentification, tableaux de bord'],
    ['name' => 'JavaScript', 'icon' => 'javascript', 'level' => 88, 'desc' => 'Interfaces dynamiques, animations, Fetch / AJAX'],
    ['name' => 'Vue.js',     'icon' => 'vuedotjs',   'level' => 80, 'desc' => 'SPA réactives, composants, state management'],
    ['name' => 'Flutter',    'icon' => 'flutter',    'level' => 78, 'desc' => 'Applications mobiles Android & iOS'],
];

/* Bande défilante (marquee) */
$stack = ['PHP', 'JavaScript', 'Vue.js', 'Flutter', 'Dart', 'MySQL', 'HTML5', 'CSS3', 'Git', 'REST API'];

/* Projets réalisés */
$projects = [
    [
        'slug'    => 'consilium',
        'title'   => 'Consilium — Étude notariale',
        'client'  => 'Me Singbo H. E., Notaire',
        'type'    => 'Site vitrine',
        'cat'     => 'web',
        'year'    => '2026',
        'image'   => 'assets/img/projects/consilium.png',
        'summary' => 'Site de présentation d’un cabinet notarial à Cotonou & Adjohoun : services, équipe, législation et prise de rendez-vous.',
        'details' => 'Un site institutionnel sobre et premium pour inspirer confiance : navigation en verre dépoli, mise en avant du notaire, présentation du cabinet, des services et de l’équipe, rubrique législation et appel à l’action « Prendre rendez-vous » permanent.',
        'features'=> ['Design premium sombre & doré', 'Pages Cabinet, Services, Équipe, Législation', 'Prise de rendez-vous intégrée', '100% responsive'],
        'stack'   => ['PHP', 'JavaScript', 'CSS3'],
        'url'     => '',
    ],
    [
        'slug'    => 'rdv-notaire',
        'title'   => 'Planning & Rendez-vous notarial',
        'client'  => 'Étude notariale',
        'type'    => 'Application de gestion',
        'cat'     => 'app',
        'year'    => '2026',
        'image'   => 'assets/img/projects/rdv-notaire.png',
        'summary' => 'Back-office de gestion des rendez-vous : planning hebdomadaire, liste des RDV, horaires du cabinet et envoi de courriels.',
        'details' => 'Le notaire gère son agenda en un clic : une case libre pour réserver ou se rendre indisponible, un clic sur un rendez-vous pour le solder. Planning de la semaine imprimable, prochain rendez-vous mis en avant, recherche de dossiers et clients, remarques & demandes, envoi de courriels.',
        'features'=> ['Planning semaine interactif', 'Gestion des disponibilités', 'Notifications & courriels', 'Recherche dossiers / clients', 'Impression du programme'],
        'stack'   => ['PHP', 'JavaScript', 'MySQL'],
        'url'     => '',
    ],
    [
        'slug'    => 'janice-immobilier',
        'title'   => 'Groupe Janice Internationale',
        'client'  => 'Agence immobilière',
        'type'    => 'Plateforme immobilière',
        'cat'     => 'web',
        'year'    => '2026',
        'image'   => 'assets/img/projects/janice.png',
        'summary' => 'Plateforme de vente, location et achat de biens immobiliers et terrains avec moteur de recherche par localisation, type et budget.',
        'details' => 'Une plateforme claire et moderne pour acheter, louer ou vendre : recherche filtrée (localisation, type de logement, budget en FCFA), statistiques d’annonces, pages Vendre / Louer / Achat / Estimation et blog.',
        'features'=> ['Recherche multi-critères', 'Parcours Acheter / Louer / Vendre', 'Module d’estimation', 'Blog & contact'],
        'stack'   => ['PHP', 'JavaScript', 'MySQL'],
        'url'     => '',
    ],
    [
        'slug'    => 'numa-boutique',
        'title'   => 'NUMA — Gestion de boutique',
        'client'  => 'Boutique NUMA',
        'type'    => 'Application de gestion',
        'cat'     => 'app',
        'year'    => '2026',
        'image'   => 'assets/img/projects/numa.png',
        'summary' => 'Caisse & gestion de stock : ventes, reçus, restes à régler, alertes de rupture et suivi des dépenses internes.',
        'details' => 'Un espace employé et un espace administrateur : enregistrement des ventes avec reçus numérotés, suivi du chiffre du jour et du mois, alertes de stock bas / rupture, déclaration des sorties et des dépenses (caisse ou avance de la patronne).',
        'features'=> ['Point de vente & reçus', 'Alertes stock bas / rupture', 'Suivi des dépenses', 'Rôles employé / administrateur', 'Statistiques journalières & mensuelles'],
        'stack'   => ['PHP', 'JavaScript', 'MySQL'],
        'url'     => '',
    ],
];

/* Projets en cours — remplace par tes vrais projets */
$wip = [
    ['title' => 'Application mobile', 'stack' => 'Flutter · Dart',     'progress' => 60, 'desc' => 'Décris ici ton projet mobile en cours.'],
    ['title' => 'Plateforme web',     'stack' => 'Vue.js · PHP API',   'progress' => 35, 'desc' => 'Décris ici ton projet web en cours.'],
];

/* Méthode de travail */
$process = [
    ['n' => '01', 'title' => 'Analyser',  'icon' => 'scan-search', 'desc' => 'Comprendre ton métier, tes clients et tes objectifs avant d’écrire une ligne.'],
    ['n' => '02', 'title' => 'Concevoir', 'icon' => 'pen-tool',    'desc' => 'Maquettes, architecture et base de données pensées pour durer.'],
    ['n' => '03', 'title' => 'Livrer',    'icon' => 'rocket',      'desc' => 'Code propre, rapide, testé — puis accompagnement après la mise en ligne.'],
];

if (!function_exists('e')) { function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); } }
