<?php
require 'connexion.php';
session_start();
$user = $_SESSION['utilisateur'] ?? null;
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
// Si pas d'id valide, rediriger
if ($id === 0) { header('Location: index.php'); exit; }

// Enregistrer dans l'historique si connecté
if ($user && $id > 0) {
    $pdo->prepare("INSERT INTO historique (utilisateur_id, region_id) VALUES (?, ?)")
        ->execute([$user['id'], $id]);
}

// Vérifier si c'est un favori
$est_favori = false;
if ($user) {
    $chk = $pdo->prepare("SELECT id FROM favoris WHERE utilisateur_id = ? AND region_id = ?");
    $chk->execute([$user['id'], $id]);
    $est_favori = (bool)$chk->fetch();
}
if ($id === 0) { header('Location: index.php'); exit; }
$stmt = $pdo->prepare("SELECT * FROM regions WHERE id = ?");
$stmt->execute([$id]);
$region = $stmt->fetch();
if (!$region) { header('Location: index.php'); exit; }
$stmt2 = $pdo->prepare("SELECT nom FROM provinces WHERE region_id = ? ORDER BY nom");
$stmt2->execute([$id]);
$provinces = $stmt2->fetchAll();
$stmt3 = $pdo->prepare("SELECT id, nom, chef_lieu FROM regions WHERE id != ? ORDER BY id LIMIT 4");
$stmt3->execute([$id]);
$autres = $stmt3->fetchAll();
$num_region = str_pad($id, 2, '0', STR_PAD_LEFT);
$est_nouvelle = in_array($region['nom'], ['Soum','Sirba','Tapoa','Sourou']);
// Slug pour les images : on normalise le nom
$slug = strtolower($region['nom']);
$slug = str_replace(['ô','é','è','ê','à','â','î','û','ù','ä','ë','ï','ö','ü'],
                    ['o','e','e','e','a','a','i','u','u','a','e','i','o','u'], $slug);
$slug = preg_replace('/[^a-z0-9]/', '', $slug);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title><?= htmlspecialchars($region['nom']) ?> — Vitrine du Burkina Faso</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900;1,700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/region.css">
</head>


<body>

<!-- ===== NAVIGATION ===== -->
<nav id="navbar">
    <a href="index.php" class="nav-logo">
        <img src="assets/images/logo.png" alt="Blason Burkina Faso" class="logo-blason"
             onerror="this.style.display='none'">
        <span>Burkina Faso</span>
    </a>
    <div class="nav-links-right">
        <a href="index.php#regions" class="nav-back">← Toutes les régions</a>
        <a href="index.php" class="nav-back">🏠 Accueil</a>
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
    </div>
</nav>

<!-- ===== HERO ===== -->
<header class="region-hero"
        style="background-image: linear-gradient(rgba(13,43,26,0.75), rgba(13,43,26,0.85)),
                    url('assets/images/<?= htmlspecialchars($region['image_principale']) ?>');">
    <p class="hero-breadcrumb">
        <a href="index.php">Accueil</a> &nbsp;/&nbsp; Région <?= $num_region ?>
    </p>
    <div class="hero-region-num">
        Région N° <?= $num_region ?>
        <?php if ($est_nouvelle): ?>
        <span class="badge-new">NOUVELLE</span>
        <?php endif; ?>
    </div>
    <h1 class="hero-title">
        <?= htmlspecialchars($region['nom']) ?>
        <?php if (!empty($region['sous_titre'])): ?>
        <span class="sous-titre">
            <?= htmlspecialchars($region['sous_titre']) ?> — <?= htmlspecialchars($region['chef_lieu']) ?>
        </span>
        <?php endif; ?>
    </h1>
    <div class="hero-chips">
        <a href="#presentation" class="chip">🌾 Présentation</a>
        <a href="#potentialites" class="chip">💡 Potentialités</a>
        <a href="#tourisme" class="chip">🌳 Tourisme</a>
        <a href="#culture" class="chip accent">🎭 Culture</a>
    </div>

    <?php if ($user): ?>
    <button class="btn-favori <?= $est_favori ? 'actif' : '' ?>"
            data-region-id="<?= $id ?>"
            id="btn-favori">
        <?= $est_favori ? '❤️ Favori' : '🤍 Ajouter aux favoris' ?>
    </button>
    <?php else: ?>
    <a href="connexion_user.php" class="chip" style="margin-top:0.5rem;">
        🤍 Connectez-vous pour bénéficier une meilleur utilisation de notre site !
    </a>
    <?php endif; ?>
</header>

<!-- ===== STATS BAND ===== -->
<div class="stats-band">
    <div class="stat-cell">
        <div class="stat-val">
            <?= $region['population']
                ? '~'.number_format($region['population']/1000000, 1, ',', ' ').'M'
                : 'N/A' ?>
        </div>
        <div class="stat-lbl">Habitants</div>
    </div>
    <div class="stat-cell">
        <div class="stat-val">
            <?= $region['superficie']
                ? number_format($region['superficie'], 0, ',', ' ')
                : 'N/A' ?>
        </div>
        <div class="stat-lbl">km²</div>
    </div>
    <div class="stat-cell">
        <div class="stat-val"><?= count($provinces) ?></div>
        <div class="stat-lbl">Provinces</div>
    </div>
    <div class="stat-cell">
        <div class="stat-val"><?= htmlspecialchars($region['climat'] ?? 'N/A') ?></div>
        <div class="stat-lbl">Climat</div>
    </div>
</div>

<!-- ===== CONTENU PRINCIPAL ===== -->
<div class="page-content">

    <!-- COLONNE PRINCIPALE -->
    <main class="main-col">

        <!-- PRÉSENTATION -->
        <section id="presentation" class="reveal">
            <div class="section-label">Présentation</div>
            <h2 class="section-heading">La région de <?= htmlspecialchars($region['nom']) ?></h2>
            <div class="sep"></div>

            <!-- TEXTE PARTIE 1 -->
           <div class="col-texte">
                <?= $region['description'] ?>
            </div>

            <!-- 2 PREMIÈRES IMAGES CÔTE À CÔTE -->
            <div class="images-row">
                <div class="img-wrap">
                    <img src="assets/images/regions/<?= $slug ?>1.jpg"
                        alt="<?= htmlspecialchars($region['nom']) ?> - vue 1"
                        onerror="this.parentElement.style.display='none'">
                </div>
                <div class="img-wrap">
                    <img src="assets/images/regions/<?= $slug ?>2.jpg"
                        alt="<?= htmlspecialchars($region['nom']) ?> - vue 2"
                        onerror="this.parentElement.style.display='none'">
                </div>
            </div>
            <p class="img-caption"><?= htmlspecialchars($region['nom']) ?> — Vues de la région</p>

            <!-- TEXTE PARTIE 2 -->
             <div class="col-texte" style="margin-top:1.5rem;">
                <?= $region['description2'] ?>
            </div>
           

            <!-- 3 DERNIÈRES IMAGES CÔTE À CÔTE -->
            <div class="images-row images-row--3">
                <div class="img-wrap">
                    <img src="assets/images/regions/<?= $slug ?>3.jpg"
                        alt="<?= htmlspecialchars($region['nom']) ?> - vue 3"
                        onerror="this.parentElement.style.display='none'">
                </div>
                <div class="img-wrap">
                    <img src="assets/images/regions/<?= $slug ?>4.jpg"
                        alt="<?= htmlspecialchars($region['nom']) ?> - vue 4"
                        onerror="this.parentElement.style.display='none'">
                </div>
                <div class="img-wrap">
                    <img src="assets/images/regions/<?= $slug ?>5.jpg"
                        alt="<?= htmlspecialchars($region['nom']) ?> - vue 5"
                        onerror="this.parentElement.style.display='none'">
                </div>
            </div>
            <p class="img-caption"><?= htmlspecialchars($region['nom']) ?> — Sites et paysages</p>

        </section>


       <!-- POTENTIALITÉS -->
        <section id="potentialites" class="reveal">
            <div class="section-label">Potentialités</div>
            <h2 class="section-heading">Forces &amp; Opportunités</h2>
            <div class="sep"></div>

            <?php if (!empty($region['potentialites_detail'])): ?>
                <?php
                $parties_poten = explode('[IMAGE_BREAK]', $region['potentialites_detail']);
                $poten1 = $parties_poten[0] ?? '';
                $poten2 = $parties_poten[1] ?? '';
                ?>

                <!-- TEXTE PARTIE 1 -->
                <div class="col-texte">
                    <?= $poten1 ?>
                </div>

                <!-- 2 IMAGES CÔTE À CÔTE -->
                <div class="images-row" style="margin-top:1.5rem;">
                    <div class="img-wrap">
                        <img src="assets/images/regions/<?= $slug ?>6.jpg"
                            alt="Potentialités <?= htmlspecialchars($region['nom']) ?>"
                            onerror="this.parentElement.style.display='none'">
                    </div>
                    <div class="img-wrap">
                        <img src="assets/images/regions/<?= $slug ?>7.jpg"
                            alt="Potentialités <?= htmlspecialchars($region['nom']) ?>"
                            onerror="this.parentElement.style.display='none'">
                    </div>
                </div>
                <p class="img-caption">Potentialités de <?= htmlspecialchars($region['nom']) ?></p>

                <!-- TEXTE PARTIE 2 -->
                <?php if ($poten2): ?>
                <div class="col-texte" style="margin-top:2rem;">
                    <?= $poten2 ?>
                </div>
                <?php endif; ?>

                <!-- 3 IMAGES CÔTE À CÔTE -->
                <div class="images-row images-row--3" style="margin-top:1.5rem;">
                    <div class="img-wrap">
                        <img src="assets/images/regions/<?= $slug ?>8.jpg"
                            alt="Potentialités <?= htmlspecialchars($region['nom']) ?>"
                            onerror="this.parentElement.style.display='none'">
                    </div>
                    <div class="img-wrap">
                        <img src="assets/images/regions/<?= $slug ?>9.jpg"
                            alt="Potentialités <?= htmlspecialchars($region['nom']) ?>"
                            onerror="this.parentElement.style.display='none'">
                    </div>
                    <div class="img-wrap">
                        <img src="assets/images/regions/<?= $slug ?>10.jpg"
                            alt="Potentialités <?= htmlspecialchars($region['nom']) ?>"
                            onerror="this.parentElement.style.display='none'">
                    </div>
                </div>
                <p class="img-caption">Ressources et opportunités — <?= htmlspecialchars($region['nom']) ?></p>

            <?php else: ?>
                <!-- FALLBACK : affichage simple si pas de détail -->
                <div class="col-texte">
                    <div class="potentialites-tags">
                        <?php foreach (explode(',', $region['potentialites']) as $item): ?>
                        <span class="poten-tag"><?= htmlspecialchars(trim($item)) ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="images-row images-row--3" style="margin-top:1.5rem;">
                    <?php for ($i = 6; $i <= 10; $i++): ?>
                    <div class="img-wrap">
                        <img src="assets/images/regions/<?= $slug ?><?= $i ?>.jpg"
                            alt="Potentialités <?= htmlspecialchars($region['nom']) ?>"
                            onerror="this.parentElement.style.display='none'">
                    </div>
                    <?php endfor; ?>
                </div>
                <p class="img-caption">Potentialités de <?= htmlspecialchars($region['nom']) ?></p>
            <?php endif; ?>

        </section>

       <!-- TOURISME -->
        <section id="tourisme" class="reveal">
            <div class="section-label">Tourisme</div>
            <h2 class="section-heading">Sites &amp; Attractions</h2>
            <div class="sep"></div>

            <?php if (!empty($region['tourisme_detail'])): ?>
                <?php
                // Divise le contenu en 2 parties au marqueur [IMAGE_BREAK]
                $parties = explode('[IMAGE_BREAK]', $region['tourisme_detail']);
                $partie1 = $parties[0] ?? '';
                $partie2 = $parties[1] ?? '';
                ?>

                <!-- PARTIE 1 : Sites 1 et 2 -->
                <div class="col-texte">
                    <?= $partie1 ?>
                </div>

                <!-- 2 IMAGES après sites 1 et 2 -->
                <div class="images-row" style="margin-top:1.5rem;">
                    <div class="img-wrap">
                        <img src="assets/images/regions/<?= $slug ?>11.jpg"
                            alt="Tourisme <?= htmlspecialchars($region['nom']) ?>"
                            onerror="this.parentElement.style.display='none'">
                    </div>
                    <div class="img-wrap">
                        <img src="assets/images/regions/<?= $slug ?>12.jpg"
                            alt="Tourisme <?= htmlspecialchars($region['nom']) ?>"
                            onerror="this.parentElement.style.display='none'">
                    </div>
                </div>
                <p class="img-caption">Sites touristiques — <?= htmlspecialchars($region['nom']) ?></p>

                <!-- PARTIE 2 : Sites 3 et 4 -->
                <?php if ($partie2): ?>
                <div class="col-texte" style="margin-top:2rem;">
                    <?= $partie2 ?>
                </div>
                <?php endif; ?>

                <!-- 3 IMAGES après sites 3 et 4 -->
                <div class="images-row images-row--3" style="margin-top:1.5rem;">
                    <div class="img-wrap">
                        <img src="assets/images/regions/<?= $slug ?>13.jpg"
                            alt="Tourisme <?= htmlspecialchars($region['nom']) ?>"
                            onerror="this.parentElement.style.display='none'">
                    </div>
                    <div class="img-wrap">
                        <img src="assets/images/regions/<?= $slug ?>14.jpg"
                            alt="Tourisme <?= htmlspecialchars($region['nom']) ?>"
                            onerror="this.parentElement.style.display='none'">
                    </div>
                    <div class="img-wrap">
                        <img src="assets/images/regions/<?= $slug ?>15.jpg"
                            alt="Tourisme <?= htmlspecialchars($region['nom']) ?>"
                            onerror="this.parentElement.style.display='none'">
                    </div>
                </div>
                <p class="img-caption">Attractions de <?= htmlspecialchars($region['nom']) ?></p>

            <?php else: ?>
                <!-- FALLBACK si pas de détail -->
                <div class="col-texte">
                    <ul class="sites-list">
                        <?php foreach (explode(',', $region['tourisme']) as $i => $site): ?>
                        <li>
                            <div class="site-num"><?= $i+1 ?></div>
                            <div class="site-info">
                                <strong><?= htmlspecialchars(trim($site)) ?></strong>
                            </div>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="images-row images-row--3" style="margin-top:1.5rem;">
                    <?php for ($i = 11; $i <= 15; $i++): ?>
                    <div class="img-wrap">
                        <img src="assets/images/regions/<?= $slug ?><?= $i ?>.jpg"
                            alt="Tourisme <?= htmlspecialchars($region['nom']) ?>"
                            onerror="this.parentElement.style.display='none'">
                    </div>
                    <?php endfor; ?>
                </div>
            <?php endif; ?>

        </section>

       <!-- CULTURE -->
        <section id="culture" class="reveal">
            <div class="section-label">Culture &amp; Identité</div>
            <h2 class="section-heading">Vie culturelle</h2>
            <div class="sep"></div>

            <?php if (!empty($region['culture_detail'])): ?>
                <?php
                $parties = explode('[IMAGE_BREAK]', $region['culture_detail']);
                $partie1 = $parties[0] ?? '';
                $partie2 = $parties[1] ?? '';
                ?>

                <!-- TEXTE PARTIE 1 : Masques + Musique -->
                <div class="col-texte">
                    <?= $partie1 ?>
                </div>

                <!-- 2 IMAGES après partie 1 -->
                <div class="images-row" style="margin-top:1.5rem;">
                    <div class="img-wrap">
                        <img src="assets/images/regions/<?= $slug ?>16.jpg"
                            alt="Culture <?= htmlspecialchars($region['nom']) ?>"
                            onerror="this.parentElement.style.display='none'">
                    </div>
                    <div class="img-wrap">
                        <img src="assets/images/regions/<?= $slug ?>17.jpg"
                            alt="Culture <?= htmlspecialchars($region['nom']) ?>"
                            onerror="this.parentElement.style.display='none'">
                    </div>
                </div>
                <p class="img-caption">Culture et traditions — <?= htmlspecialchars($region['nom']) ?></p>

                <!-- TEXTE PARTIE 2 : Gastronomie -->
                <?php if ($partie2): ?>
                <div class="col-texte" style="margin-top:2rem;">
                    <?= $partie2 ?>
                </div>
                <?php endif; ?>

                <!-- 2 IMAGES après partie 2 -->
                <div class="images-row" style="margin-top:1.5rem;">
                    <div class="img-wrap">
                        <img src="assets/images/regions/<?= $slug ?>18.jpg"
                            alt="Gastronomie <?= htmlspecialchars($region['nom']) ?>"
                            onerror="this.parentElement.style.display='none'">
                    </div>
                    <div class="img-wrap">
                        <img src="assets/images/regions/<?= $slug ?>19.jpg"
                            alt="Gastronomie <?= htmlspecialchars($region['nom']) ?>"
                            onerror="this.parentElement.style.display='none'">
                    </div>
                </div>
                <p class="img-caption">Gastronomie et vie locale — <?= htmlspecialchars($region['nom']) ?></p>

            <?php else: ?>
                <!-- FALLBACK -->
                <div class="col-texte">
                    <?php if (!empty($region['culture'])): ?>
                    <div class="culture-items">
                        <?php foreach (explode(',', $region['culture']) as $item): ?>
                        <div class="culture-item">
                            <h4><?= htmlspecialchars(trim($item)) ?></h4>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                    <?php if (!empty($region['gastronomie'])): ?>
                    <div class="poten-label" style="margin-top:1.5rem;">Gastronomie</div>
                    <div class="potentialites-tags">
                        <?php foreach (explode(',', $region['gastronomie']) as $plat): ?>
                        <span class="poten-tag"><?= htmlspecialchars(trim($plat)) ?></span>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="images-row images-row--3" style="margin-top:1.5rem;">
                    <?php for ($i = 16; $i <= 19; $i++): ?>
                    <div class="img-wrap">
                        <img src="assets/images/regions/<?= $slug ?><?= $i ?>.jpg"
                            alt="Culture <?= htmlspecialchars($region['nom']) ?>"
                            onerror="this.parentElement.style.display='none'">
                    </div>
                    <?php endfor; ?>
                </div>
            <?php endif; ?>

        </section>

    </main>

    <!-- ===== SIDEBAR ===== -->
    <aside class="sidebar">

        <!-- Informations clés -->
        <div class="side-card reveal">
            <div class="side-card-header">📋 Informations clés</div>
            <div class="side-card-body">
                <div class="info-row">
                    <span class="info-key">Chef-lieu</span>
                    <span class="info-val"><?= htmlspecialchars($region['chef_lieu']) ?></span>
                </div>
                <div class="info-row">
                    <span class="info-key">Superficie</span>
                    <span class="info-val">
                        <?= $region['superficie']
                            ? number_format($region['superficie'], 0, ',', ' ').' km²'
                            : 'N/A' ?>
                    </span>
                </div>
                <div class="info-row">
                    <span class="info-key">Population</span>
                    <span class="info-val">
                        <?= $region['population']
                            ? '~'.number_format($region['population'], 0, ',', ' ').' hab.'
                            : 'N/A' ?>
                    </span>
                </div>
                <div class="info-row">
                    <span class="info-key">Nb. provinces</span>
                    <span class="info-val"><?= count($provinces) ?></span>
                </div>
                <?php if (!empty($region['climat'])): ?>
                <div class="info-row">
                    <span class="info-key">Climat</span>
                    <span class="info-val"><?= htmlspecialchars($region['climat']) ?></span>
                </div>
                <?php endif; ?>
                <?php if (!empty($region['ethnies'])): ?>
                <div class="info-row">
                    <span class="info-key">Ethnies</span>
                    <span class="info-val"><?= htmlspecialchars($region['ethnies']) ?></span>
                </div>
                <?php endif; ?>
                <?php if (!empty($region['langues'])): ?>
                <div class="info-row">
                    <span class="info-key">Langues</span>
                    <span class="info-val"><?= htmlspecialchars($region['langues']) ?></span>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Provinces -->
        <?php if (!empty($provinces)): ?>
        <div class="side-card reveal">
            <div class="side-card-header">🗺️ Provinces</div>
            <div class="province-tags">
                <?php foreach ($provinces as $p): ?>
                <span class="p-tag"><?= htmlspecialchars($p['nom']) ?></span>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Autres régions -->
        <div class="side-card reveal">
            <div class="side-card-header">🧭 Autres régions</div>
            <div class="region-nav">
                <?php foreach ($autres as $a): ?>
                <a href="region.php?id=<?= $a['id'] ?>">
                    <span class="r-arrow">→</span>
                    <span class="r-name"><?= htmlspecialchars($a['nom']) ?></span>
                    <span class="r-city"><?= htmlspecialchars($a['chef_lieu']) ?></span>
                </a>
                <?php endforeach; ?>
            </div>
        </div>

    </aside>
</div>

<!-- ===== FOOTER ===== -->
<footer>
    <p>
        <a href="index.php">← Retour à l'accueil</a>
        &nbsp;·&nbsp;
        © 2025–2026 · Vitrine du <strong>Burkina Faso</strong> · Projet Web Dynamique
    </p>
</footer>

<script>
// Scroll reveal
const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => {
        if (e.isIntersecting) {
            e.target.classList.add('visible');
            observer.unobserve(e.target);
        }
    });
}, { threshold: 0.1 });
document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

// Navbar scroll effect
window.addEventListener('scroll', () => {
    document.getElementById('navbar').classList.toggle('scrolled', window.scrollY > 50);
});

<?php if ($user): ?>
// Bouton favori
document.getElementById('btn-favori')?.addEventListener('click', async function() {
    const btn = this;
    const regionId = btn.dataset.regionId;
    const res = await fetch('toggle_favori.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'region_id=' + regionId
    });
    const data = await res.json();
    if (data.status === 'ajouté') {
        btn.textContent = '❤️ Favori';
        btn.classList.add('actif');
    } else if (data.status === 'retiré') {
        btn.textContent = '🤍 Ajouter aux favoris';
        btn.classList.remove('actif');
    }
});
<?php endif; ?>
</script>

</body>
</html>