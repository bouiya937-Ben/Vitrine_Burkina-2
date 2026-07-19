<?php require 'connexion.php';
session_start();
$user = $_SESSION['utilisateur'] ?? null;

// Récupérer favoris et historique si connecté
$favoris_ids  = [];
$recents      = [];
if ($user) {
    $fav = $pdo->prepare("SELECT region_id FROM favoris WHERE utilisateur_id = ?");
    $fav->execute([$user['id']]);
    $favoris_ids = array_column($fav->fetchAll(), 'region_id');

    $hist = $pdo->prepare("
        SELECT DISTINCT r.id, r.nom, r.chef_lieu, r.image_principale
        FROM historique h
        JOIN regions r ON h.region_id = r.id
        WHERE h.utilisateur_id = ?
        ORDER BY h.visité_at DESC LIMIT 4
    ");
    $hist->execute([$user['id']]);
    $recents = $hist->fetchAll();
}
$stmt = $pdo->query("SELECT * FROM regions ORDER BY id");
$regions = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Vitrine du Burkina Faso — 17 Régions</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900;1,700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

  <!-- ===== NAVIGATION ===== -->
  <nav id="navbar">
    <a href="index.php" class="nav-logo">
      <img src="assets/images/logo.png" alt="Blason Burkina Faso" class="logo-blason"
           onerror="this.style.display='none'">
      Burkina Faso
    </a>
    <div class="nav-links-right">
        <a href="#regions" class="nav-back">Toutes les régions</a>
        <a href="#apropos" class="nav-back">À propos</a>
        <a href="quiz.php" class="nav-back">🎯 Quiz</a>
        <?php if ($user): ?>
        <div class="nav-user">
            <span class="nav-user-name">👤 <?= htmlspecialchars(explode(' ', $user['nom'])[0]) ?></span>
            <div class="nav-user-dropdown">
                <a href="profil.php">Mon profil</a>
                <a href="deconnexion.php">Déconnexion</a>
            </div>
        </div>
        <?php else: ?>
        <a href="connexion_user.php" class="nav-back">Connexion</a>
        <a href="inscription.php" class="nav-btn-inscription">S'inscrire</a>
        <?php endif; ?>
    </div>
  </nav>

  <!-- ===== HERO ===== -->
  <section class="hero">
    <span class="hero-badge">🌍 Vitrine officielle · 2025–2026</span>
    <h1 class="hero-title">
      Découvrez le<br><span>Burkina Faso</span>
    </h1>
    <p class="hero-subtitle">
      Un voyage à travers les 17 régions administratives — leurs richesses culturelles, économiques et touristiques.
    </p>
    <div class="hero-cta">
      <a href="#regions" class="btn-primary">Explorer les régions</a>
      <a href="#apropos" class="btn-secondary">En savoir plus</a>
    </div>
    <div class="hero-stats">
      <div class="stat-item">
        <div class="stat-number">17</div>
        <div class="stat-label">Régions</div>
      </div>
      <div class="stat-item">
        <div class="stat-number">47</div>
        <div class="stat-label">Provinces</div>
      </div>
      <div class="stat-item">
        <div class="stat-number">22M+</div>
        <div class="stat-label">Habitants</div>
      </div>
      <div class="stat-item">
        <div class="stat-number">274K</div>
        <div class="stat-label">km²</div>
      </div>
    </div>
  </section>

  <!-- ===== INTRO ===== -->
  <div class="section-intro" id="regions">
    <span class="section-tag">Exploration</span>
    <h2 class="section-title">Les 17 régions du <em>pays des Hommes intègres</em></h2>
    <div class="divider"></div>
    <p class="section-desc">
      Cliquez sur une région pour découvrir ses potentialités, son histoire, sa culture et ses opportunités économiques.
    </p>
  </div>

  <!-- ===== BARRE DE RECHERCHE ===== -->
  <div class="filter-bar">
    <span class="search-icon">🔍</span>
    <input type="text" id="searchInput"
           placeholder="Rechercher une région ou un chef-lieu..."/>
  </div>

  <?php if ($user && !empty($recents)): ?>
  <div class="section-perso">
      <div class="section-perso-inner">
          <h3>👋 Bon retour, <?= htmlspecialchars(explode(' ', $user['nom'])[0]) ?> !</h3>
          <p>Vos régions récemment visitées :</p>
          <div class="recents-grid">
              <?php foreach ($recents as $r): ?>
              <a href="region.php?id=<?= $r['id'] ?>" class="recent-card">
                  <img src="assets/images/<?= htmlspecialchars($r['image_principale']) ?>"
                      alt="<?= htmlspecialchars($r['nom']) ?>"
                      onerror="this.src='assets/images/logo.png'">
                  <span><?= htmlspecialchars($r['nom']) ?></span>
              </a>
              <?php endforeach; ?>
          </div>
      </div>
  </div>
  <?php endif; ?>

  <!-- ===== GRILLE DES RÉGIONS ===== -->
  <section class="regions-section">
    <div class="regions-grid" id="regionsGrid">

      <?php
      $couleurs = ['rouge', 'vert', 'jaune'];
      $nouvelles = ['Soum', 'Sirba', 'Tapoa', 'Sourou'];
      foreach ($regions as $i => $region):
        $couleur = $couleurs[$i % 3];
        $est_nouvelle = in_array($region['nom'], $nouvelles);
        $num = str_pad($i + 1, 2, '0', STR_PAD_LEFT);
        $data_name = strtolower($region['nom'] . ' ' . $region['chef_lieu']);
      ?>
      <a href="region.php?id=<?= $region['id'] ?>"
        class="region-card"
        data-name="<?= htmlspecialchars($data_name) ?>">
          <div class="card-image">
              <img src="assets/images/<?= htmlspecialchars($region['image_principale']) ?>"
                  alt="<?= htmlspecialchars($region['nom']) ?>"
                  onerror="this.src='assets/images/logo.png'">
              <div class="card-banner <?= $couleur ?>"></div>
          </div>
          <div class="card-body">
              <div class="card-number">Région <?= $num ?></div>
              <?php if ($est_nouvelle): ?>
              <span class="card-new">Nouvelle</span>
              <?php endif; ?>
              <div class="card-name"><?= htmlspecialchars($region['nom']) ?></div>
              <div class="card-chef"><?= htmlspecialchars($region['chef_lieu']) ?></div>
              <div class="card-arrow">Découvrir →</div>
          </div>
      </a>
      <?php endforeach; ?>

    </div>
  </section>

  <!-- ===== À PROPOS ===== -->
  <section class="about-section" id="apropos">
    <div class="about-inner">
      <div class="about-text">
        <span class="section-tag">Le pays des Hommes intègres</span>
        <h2 class="section-title">Un pays riche de diversité</h2>
        <div class="divider" style="margin-left:0;"></div>
        <p class="section-desc">
          Au cœur de l'Afrique de l'Ouest, le <strong>Burkina Faso</strong> — la « Terre des
          Hommes Intègres » — se déploie comme une mosaïque vivante d'une richesse culturelle,
          naturelle et économique absolument exceptionnelle. Ses 17 régions administratives
          représentent de véritables écosystèmes humains et géographiques, chacun possédant
          une âme, des traditions séculaires et des potentialités économiques uniques qui
          dessinent ensemble le visage d'une nation résiliente et résolument tournée vers l'avenir.
        </p>
        <a href="https://www.google.com/search?q=Burkina+Faso" target="_blank" class="more-link">
          Voir plus d'infos →
        </a>
      </div>
      <div class="about-facts">
        <div class="fact-box">
          <div class="fact-value">60+</div>
          <div class="fact-key">Groupes ethniques</div>
        </div>
        <div class="fact-box">
          <div class="fact-value">1960</div>
          <div class="fact-key">Année d'indépendance</div>
        </div>
        <div class="fact-box">
          <div class="fact-value">Mooré</div>
          <div class="fact-key">Langue nationale principale</div>
        </div>
        <div class="fact-box">
          <div class="fact-value">Ouaga</div>
          <div class="fact-key">Capitale nationale</div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== FOOTER ===== -->
  <footer>
    <p>© 2025–2026 · Vitrine du <strong>Burkina Faso</strong> · Projet Web Dynamique</p>
  </footer>

  <!-- ===== JAVASCRIPT ===== -->
  <script>
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', () => {
      navbar.classList.toggle('scrolled', window.scrollY > 50);
    });

    const searchInput = document.getElementById('searchInput');
    const cards = document.querySelectorAll('.region-card');

    searchInput.addEventListener('input', () => {
      const query = searchInput.value.toLowerCase().trim();
      cards.forEach(card => {
        const data = card.getAttribute('data-name').toLowerCase();
        card.classList.toggle('hidden', !data.includes(query));
      });
    });

    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.style.opacity = '1';
          entry.target.style.transform = 'translateY(0)';
        }
      });
    }, { threshold: 0.1 });

    cards.forEach(card => {
      card.style.opacity = '0';
      card.style.transform = 'translateY(20px)';
      card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
      observer.observe(card);
    });
  </script>

</body>
</html>