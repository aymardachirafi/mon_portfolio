<?php
/* ===========================
   DONNÉES DU PORTFOLIO
=========================== */
$profil = [
  'nom'      => 'Aymard ACHIRAFI',
  'titre'    => 'Développeur Web',
  'email'    => 'aymard_81@live.fr',
  'tel'      => '06 63 67 15 04',
  'location' => 'Montmagny, 95360',
  'github'   => 'https://github.com/aymardachirafi',
  'resume'   => 'Développeur web polyvalent, diplômé en Smart Systems & IoT, avec une expertise en conception frontend et back-end. Passionné par la création de solutions web performantes et modernes, je maîtrise PHP, JavaScript, MySQL, et des frameworks comme Symfony et Laravel. Mon expérience en méthodologies agiles et en gestion de projet garantit des livrables adaptés aux besoins clients.',
];

$experiences = [
  [
    'id'          => 0,
    'year'        => '2024',
    'title'       => 'Développeur Web',
    'company'     => 'Association pour aide aux cours',
    'location'    => "M'Tsapéré, Mayotte",
    'intro'       => 'Mission freelance pour une association proposant des cours religieux à des jeunes.',
    'description' => "Dans le cadre d'une mission freelance, j'ai pris en charge la conception complète d'une plateforme numérique pour une association dédiée à l'enseignement religieux des jeunes à Mayotte. Ce projet m'a permis d'intervenir aussi bien côté frontend que backend.",
    'tasks'       => [
      'Réalisation de la partie front et back d\'une plateforme web sous WordPress.',
      'Création d\'une base de données MySQL pour regrouper et organiser les différents cours.',
      'Paramétrage et personnalisation du thème WordPress selon les besoins de l\'association.',
      'Mise en place d\'un espace membre pour les apprenants.',
    ],
    'techs' => ['WordPress', 'PHP', 'MySQL', 'HTML5', 'CSS3', 'JavaScript'],
  ],
  [
    'id'          => 1,
    'year'        => '2022 – 2023',
    'title'       => 'Développeur Web',
    'company'     => 'EMC2 Studio',
    'location'    => 'Montmagny',
    'intro'       => 'PME spécialisée dans le numérique (6 salariés), rattaché à une équipe de développeurs web.',
    'description' => "Intégré à l'équipe technique d'EMC2 Studio, une Entreprise de Services du Numérique, j'ai travaillé sur plusieurs projets clients en parallèle, allant de la maintenance et modernisation de code legacy à la création de nouvelles plateformes web.",
    'tasks'       => [
      'Mise à jour avec restructuration d\'un code ayant des éléments PHP obsolètes.',
      'Optimisation d\'un site web avec ajout et modification de fonctionnalités en front.',
      'Suivi quotidien assuré auprès des clients pour garantir un site répondant à 100% de leurs attentes.',
      'Élaboration de la plateforme web « CSE Select TT » sous WordPress avec PHP et JavaScript.',
      'Création d\'une nouvelle base de données MySQL et migration de l\'ancienne vers la nouvelle.',
      'Mise en page de la plateforme e-commerce « 1944 » en HTML et CSS.',
    ],
    'techs' => ['PHP', 'JavaScript', 'WordPress', 'MySQL', 'HTML5', 'CSS3'],
  ],
  [
    'id'          => 2,
    'year'        => '2020',
    'title'       => 'Développeur PHP / Symfony',
    'company'     => 'ETIC Services',
    'location'    => 'Mamoudzou, Mayotte',
    'intro'       => 'Seul développeur en charge de la conception complète d\'une plateforme web.',
    'description' => "Rattaché à aucune équipe en tant que seul profil technique, j'ai piloté de A à Z la conception et le développement d'une plateforme web métier. Ce poste a nécessité une grande autonomie et une maîtrise de l'ensemble de la chaîne technique.",
    'tasks'       => [
      'Conception d\'A à Z d\'une plateforme web sous PHP et React avec Symfony.',
      'Création de la base de données sous PostgreSQL avec l\'outil PhpPgAdmin.',
      'Tests au fil des avancées du produit avec Docker sous machine virtuelle Debian.',
      'Documentation technique et suivi des livraisons.',
    ],
    'techs' => ['PHP', 'Symfony', 'React', 'PostgreSQL', 'Docker', 'Debian'],
  ],
  [
    'id'          => 3,
    'year'        => '2019',
    'title'       => 'Développeur Front-End',
    'company'     => 'Homie',
    'location'    => 'Paris',
    'intro'       => 'Rattaché au pôle web, en charge du développement front du site « My Homie Business ».',
    'description' => "Au sein du pôle web de Homie à Paris, j'ai intégré l'équipe pour travailler sur le développement frontend de la plateforme « My Homie Business ». Ce projet m'a permis d'approfondir mon expérience avec Laravel et les bonnes pratiques de versionning.",
    'tasks'       => [
      'Réalisation de la partie front du site web « My Homie Business » sous PHP/JavaScript avec Laravel.',
      'Travail approfondi sur la base de données en relation avec le site sous MySQL via phpMyAdmin.',
      'Mise à jour des avancées du projet avec l\'utilisation de Git.',
      'Collaboration avec l\'équipe backend pour l\'intégration des APIs.',
    ],
    'techs' => ['PHP', 'Laravel', 'JavaScript', 'MySQL', 'Git', 'HTML5', 'CSS3'],
  ],
];

$competences = [
  [
    'icon'  => '🖥️',
    'label' => 'Programmation Web',
    'items' => [
      ['name' => 'PHP',        'pct' => 90],
      ['name' => 'JavaScript', 'pct' => 85],
      ['name' => 'HTML5',      'pct' => 95],
      ['name' => 'CSS3',       'pct' => 90],
      ['name' => 'JQuery / Ajax', 'pct' => 75],
    ],
  ],
  [
    'icon'  => '⚙️',
    'label' => 'Frameworks & Bibliothèques',
    'items' => [
      ['name' => 'Symfony',   'pct' => 85],
      ['name' => 'Laravel',   'pct' => 80],
      ['name' => 'React',     'pct' => 70],
      ['name' => 'Bootstrap', 'pct' => 85],
      ['name' => 'Angular',   'pct' => 60],
    ],
  ],
  [
    'icon'  => '🗄️',
    'label' => 'Base de données',
    'items' => [
      ['name' => 'MySQL',      'pct' => 88],
      ['name' => 'PostgreSQL', 'pct' => 80],
      ['name' => 'MongoDB',    'pct' => 60],
      ['name' => 'PL/SQL',     'pct' => 65],
    ],
  ],
  [
    'icon'  => '🛠️',
    'label' => 'Outils & Méthodes',
    'items' => [
      ['name' => 'Git / GitHub', 'pct' => 88],
      ['name' => 'Docker',       'pct' => 70],
      ['name' => 'Agile/Scrum',  'pct' => 80],
      ['name' => 'Linux',        'pct' => 72],
    ],
  ],
];

$autres_techs = [
  'WordPress', 'Prestashop', 'Drupal',
  'XML', 'Jira', 'Redmine',
  'Eclipse', 'VS Code', 'PhpMyAdmin',
  'PhpPgAdmin', 'Kanban', 'Debian', 'Ubuntu',
];

$formations = [
  [
    'year'   => '2020 – 2021',
    'degree' => 'Mastère Spécialisé Smart Systems & IoT',
    'school' => 'CY Tech, Cergy',
  ],
  [
    'year'   => '2018 – 2020',
    'degree' => 'Master Management de Projets Informatique',
    'school' => 'ITIC, Paris',
  ],
  [
    'year'   => '2017 – 2018',
    'degree' => 'Bachelor Webmaster',
    'school' => 'ITIC, Paris',
  ],
  [
    'year'   => '2014 – 2017',
    'degree' => 'DUT Informatique',
    'school' => 'IUT Paris 13, Villetaneuse',
  ],
];

$langues = [
  ['flag' => '🇫🇷', 'name' => 'Français',  'level' => 'Langue maternelle'],
  ['flag' => '🇬🇧', 'name' => 'Anglais',   'level' => 'Autonome'],
  ['flag' => '🇪🇸', 'name' => 'Espagnol',  'level' => 'Avancé+'],
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($profil['nom']) ?> — Portfolio</title>
  <meta name="description" content="<?= htmlspecialchars($profil['resume']) ?>" />
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>

<!-- ===================== NAV ===================== -->
<nav>
  <div class="nav-logo">AA/</div>
  <ul class="nav-links">
    <li><a href="#hero">Accueil</a></li>
    <li><a href="#experience">Expériences</a></li>
    <li><a href="#skills">Compétences</a></li>
    <li><a href="#formation">Formation</a></li>
    <li><a href="#contact">Contact</a></li>
  </ul>
</nav>

<!-- ===================== HERO ===================== -->
<section id="hero">
  <div class="hero-bg"></div>
  <div class="hero-particles" id="particles"></div>
  <div class="hero-content">
    <div class="hero-badge">Disponible pour de nouvelles opportunités</div>

    <h1 class="hero-name">
      <?php
        $parts = explode(' ', $profil['nom'], 2);
        echo htmlspecialchars($parts[0]) . ' <span>' . htmlspecialchars($parts[1]) . '</span>';
      ?>
    </h1>

    <div class="hero-typewriter">
      <span id="typewriter-text"></span><span class="cursor"></span>
    </div>

    <p class="hero-summary"><?= htmlspecialchars($profil['resume']) ?></p>

    <div class="hero-cta">
      <a href="#experience" class="btn btn-primary">Voir mes expériences</a>
      <a href="#contact"    class="btn btn-outline">Me contacter</a>
    </div>

    <div class="hero-info">
      <div class="hero-info-item">
        <span class="icon">📍</span>
        <span><?= htmlspecialchars($profil['location']) ?></span>
      </div>
      <div class="hero-info-item">
        <span class="icon">✉️</span>
        <a href="mailto:<?= htmlspecialchars($profil['email']) ?>" style="color:inherit;text-decoration:none;">
          <?= htmlspecialchars($profil['email']) ?>
        </a>
      </div>
      <div class="hero-info-item">
        <span class="icon">📞</span>
        <span><?= htmlspecialchars($profil['tel']) ?></span>
      </div>
      <div class="hero-info-item">
        <span class="icon">🐙</span>
        <a href="<?= htmlspecialchars($profil['github']) ?>" target="_blank" rel="noopener" style="color:inherit;text-decoration:none;">
          github.com/aymardachirafi
        </a>
      </div>
    </div>
  </div>
</section>

<!-- ===================== EXPÉRIENCES ===================== -->
<section id="experience">
  <div class="section-title reveal">
    <h2>Mes <span>Expériences</span></h2>
    <p>Cliquez sur une carte pour en savoir plus</p>
  </div>
  <div class="section-divider reveal"></div>

  <div class="carousel-wrapper reveal">
    <div class="carousel-track" id="carousel-track">
      <?php foreach ($experiences as $exp): ?>
      <div class="exp-card">
        <div class="exp-card-inner">
          <div class="exp-year"><?= htmlspecialchars($exp['year']) ?></div>
          <h3><?= htmlspecialchars($exp['title']) ?></h3>
          <div class="exp-company">🏢 <?= htmlspecialchars($exp['company']) ?></div>
          <div class="exp-location">📍 <?= htmlspecialchars($exp['location']) ?></div>
          <p class="exp-intro"><?= htmlspecialchars($exp['intro']) ?></p>
          <div class="exp-tags">
            <?php foreach (array_slice($exp['techs'], 0, 4) as $tech): ?>
              <span class="exp-tag"><?= htmlspecialchars($tech) ?></span>
            <?php endforeach; ?>
          </div>
          <button class="exp-more-btn" onclick="openModal(<?= $exp['id'] ?>)">
            Voir le détail ›
          </button>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <div class="carousel-nav">
      <button class="carousel-btn" id="prev-btn" aria-label="Précédent">&#8592;</button>
      <div class="carousel-dots">
        <?php foreach ($experiences as $i => $exp): ?>
          <div class="dot <?= $i === 0 ? 'active' : '' ?>" data-idx="<?= $i ?>"></div>
        <?php endforeach; ?>
      </div>
      <button class="carousel-btn" id="next-btn" aria-label="Suivant">&#8594;</button>
    </div>
  </div>
</section>

<!-- ===================== COMPÉTENCES ===================== -->
<section id="skills">
  <div class="section-title reveal">
    <h2>Mes <span>Compétences</span></h2>
    <p>Technologies maîtrisées et outils utilisés</p>
  </div>
  <div class="section-divider reveal"></div>

  <div class="skills-grid">
    <?php foreach ($competences as $cat): ?>
    <div class="skill-category reveal">
      <div class="skill-category-header">
        <div class="skill-cat-icon"><?= $cat['icon'] ?></div>
        <h3><?= htmlspecialchars($cat['label']) ?></h3>
      </div>
      <?php foreach ($cat['items'] as $skill): ?>
      <div class="skill-item">
        <div class="skill-item-top">
          <span class="skill-name"><?= htmlspecialchars($skill['name']) ?></span>
          <span class="skill-pct"><?= $skill['pct'] ?>%</span>
        </div>
        <div class="skill-bar">
          <div class="skill-bar-fill" data-pct="<?= $skill['pct'] ?>"></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endforeach; ?>
  </div>

  <div class="skills-tags-section reveal">
    <p class="skills-tags-title">Autres technologies &amp; outils</p>
    <div class="skills-tags">
      <?php foreach ($autres_techs as $tech): ?>
        <span class="skill-tag"><?= htmlspecialchars($tech) ?></span>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===================== FORMATION ===================== -->
<section id="formation">
  <div class="section-title reveal">
    <h2>Ma <span>Formation</span></h2>
    <p>Un parcours académique orienté numérique et innovation</p>
  </div>
  <div class="section-divider reveal"></div>

  <div class="timeline">
    <?php foreach ($formations as $f): ?>
    <div class="timeline-item">
      <div class="timeline-dot"></div>
      <div class="timeline-year"><?= htmlspecialchars($f['year']) ?></div>
      <h3><?= htmlspecialchars($f['degree']) ?></h3>
      <div class="timeline-school">🎓 <?= htmlspecialchars($f['school']) ?></div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- ===================== CONTACT ===================== -->
<section id="contact">
  <div class="section-title reveal">
    <h2>Me <span>Contacter</span></h2>
    <p>Je suis ouvert aux opportunités — n'hésitez pas à me joindre</p>
  </div>
  <div class="section-divider reveal"></div>

  <div class="contact-grid">
    <div class="contact-card reveal">
      <span class="contact-icon">✉️</span>
      <h3>Email</h3>
      <a href="mailto:<?= htmlspecialchars($profil['email']) ?>"><?= htmlspecialchars($profil['email']) ?></a>
    </div>
    <div class="contact-card reveal">
      <span class="contact-icon">📞</span>
      <h3>Téléphone</h3>
      <p><?= htmlspecialchars($profil['tel']) ?></p>
    </div>
    <div class="contact-card reveal">
      <span class="contact-icon">📍</span>
      <h3>Localisation</h3>
      <p><?= htmlspecialchars($profil['location']) ?></p>
    </div>
    <div class="contact-card reveal">
      <span class="contact-icon">🐙</span>
      <h3>GitHub</h3>
      <a href="<?= htmlspecialchars($profil['github']) ?>" target="_blank" rel="noopener">github.com/aymardachirafi</a>
    </div>
  </div>

  <div class="lang-grid">
    <?php foreach ($langues as $l): ?>
    <div class="lang-item reveal">
      <span class="lang-flag"><?= $l['flag'] ?></span>
      <div class="lang-name"><?= htmlspecialchars($l['name']) ?></div>
      <div class="lang-level"><?= htmlspecialchars($l['level']) ?></div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- ===================== FOOTER ===================== -->
<footer>
  <p>Conçu avec ❤️ par <span><?= htmlspecialchars($profil['nom']) ?></span> — <?= date('Y') ?></p>
</footer>

<!-- ===================== MODAL ===================== -->
<div class="modal-overlay" id="modal-overlay">
  <div class="modal" role="dialog" aria-modal="true">
    <button class="modal-close" id="modal-close" aria-label="Fermer">✕</button>
    <div class="modal-year"  id="modal-year"></div>
    <h2 id="modal-title"></h2>
    <div class="modal-company"  id="modal-company"></div>
    <div class="modal-location" id="modal-location"></div>

    <div class="modal-section-title">À propos de ce poste</div>
    <p class="modal-description" id="modal-desc"></p>

    <div class="modal-section-title">Missions réalisées</div>
    <ul class="modal-tasks" id="modal-tasks"></ul>

    <div class="modal-section-title">Technologies utilisées</div>
    <div class="modal-techs" id="modal-techs"></div>
  </div>
</div>

<!-- ===================== DATA FOR JS ===================== -->
<script>
const experiencesData = <?php echo json_encode($experiences, JSON_UNESCAPED_UNICODE); ?>;
</script>
<script src="js/script.js"></script>
</body>
</html>
