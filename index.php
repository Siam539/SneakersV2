<?php
// Chargement des données
require_once "DataBase/DB.php";
$sql = "SELECT * FROM sneaker";
$req = $pdo->prepare($sql);
$req->execute();
$sneakers = $req->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SneakHub - Boutique de Chaussures Premium</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    :root {
        --primary-black: #1a1a1a;
        --soft-black: #2d2d2d;
        --off-white: #fafafa;
        --pure-white: #ffffff;
        --light-gray: #f5f5f5;
        --medium-gray: #e0e0e0;
        --dark-gray: #666666;
        --accent-color: #000000;
        --shadow-light: 0 2px 20px rgba(0, 0, 0, 0.08);
        --shadow-medium: 0 8px 30px rgba(0, 0, 0, 0.12);
    }

    body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        background: var(--off-white);
        color: var(--primary-black);
        line-height: 1.6;
        overflow-x: hidden;
    }

    /* Header */
    .modern-header {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border-bottom: 1px solid var(--medium-gray);
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        z-index: 1000;
        transition: all .3s ease;
    }

    .header-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 1rem 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .logo {
        font-size: 2rem;
        font-weight: 800;
        color: var(--primary-black);
        text-decoration: none;
        letter-spacing: -1px;
    }

    .nav-menu {
        display: flex;
        list-style: none;
        gap: 2rem;
    }

    .nav-menu a {
        color: var(--dark-gray);
        text-decoration: none;
        font-weight: 500;
        transition: all .3s;
        position: relative;
        font-size: .95rem;
    }

    .nav-menu a:hover {
        color: var(--primary-black);
    }

    .nav-menu a::after {
        content: '';
        position: absolute;
        width: 0;
        height: 2px;
        bottom: -8px;
        left: 50%;
        background: var(--primary-black);
        transition: all .3s;
        transform: translateX(-50%);
    }

    .nav-menu a:hover::after {
        width: 100%;
    }

    .header-actions {
        display: flex;
        gap: .5rem;
        align-items: center;
    }

    .header-icon {
        background: var(--pure-white);
        color: var(--primary-black);
        width: 44px;
        height: 44px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: all .3s;
        border: 1px solid var(--medium-gray);
    }

    .header-icon:hover {
        background: var(--primary-black);
        color: var(--pure-white);
        transform: translateY(-2px);
        box-shadow: var(--shadow-medium);
    }

    /* Hero */
    .hero-section {
        margin-top: 80px;
        padding: 4rem 0 6rem;
        background: var(--pure-white);
        position: relative;
    }

    .hero-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 2rem;
    }

    .hero-content {
        text-align: center;
        max-width: 800px;
        margin: 0 auto;
    }

    .hero-title {
        font-size: 4rem;
        font-weight: 800;
        color: var(--primary-black);
        margin-bottom: 1.5rem;
        letter-spacing: -2px;
        line-height: 1.1;
    }

    .hero-subtitle {
        font-size: 1.2rem;
        color: var(--dark-gray);
        margin-bottom: 3rem;
        font-weight: 400;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
    }

    .cta-button {
        background: var(--primary-black);
        color: var(--pure-white);
        padding: 1rem 2.5rem;
        border: none;
        border-radius: 8px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all .3s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        box-shadow: var(--shadow-light);
    }

    .cta-button:hover {
        background: var(--soft-black);
        transform: translateY(-2px);
        box-shadow: var(--shadow-medium);
    }

    /* Stats */
    .stats-section {
        padding: 4rem 0;
        background: var(--light-gray);
    }

    .stats-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 2rem;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 3rem;
        text-align: center;
    }

    .stat-item h3 {
        font-size: 2.5rem;
        font-weight: 800;
        color: var(--primary-black);
        margin-bottom: .5rem;
    }

    .stat-item p {
        color: var(--dark-gray);
        font-weight: 500;
    }

    /* Marques */
    .brands-section {
        padding: 6rem 0;
        background: var(--pure-white);
    }

    .brands-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 2rem;
    }

    .section-header {
        text-align: center;
        margin-bottom: 4rem;
    }

    .section-title {
        font-size: 2.5rem;
        font-weight: 800;
        color: var(--primary-black);
        margin-bottom: 1rem;
        letter-spacing: -1px;
    }

    .section-subtitle {
        font-size: 1.1rem;
        color: var(--dark-gray);
        font-weight: 400;
    }

    .brands-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
    }

    .brand-card {
        background: var(--pure-white);
        border-radius: 16px;
        padding: 2rem;
        text-align: center;
        border: 1px solid var(--medium-gray);
        transition: all .3s;
        cursor: pointer;
    }

    .brand-card:hover {
        transform: translateY(-8px);
        box-shadow: var(--shadow-medium);
        border-color: var(--primary-black);
    }

    .brand-img {
        width: 100%;
        height: 200px;
        object-fit: cover;
        border-radius: 12px;
        margin-bottom: 1.5rem;
        filter: grayscale(20%);
        transition: filter .3s;
    }

    .brand-card:hover .brand-img {
        filter: grayscale(0%);
    }

    .brand-title {
        font-size: 1.3rem;
        font-weight: 700;
        color: var(--primary-black);
        margin: 0;
    }

    /* Produits */
    .products-section {
        padding: 6rem 0;
        background: var(--off-white);
    }

    .products-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 2rem;
    }

    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 2rem;
    }

    .product-card {
        background: var(--pure-white);
        border-radius: 16px;
        padding: 1.5rem;
        border: 1px solid var(--medium-gray);
        transition: all .3s;
        position: relative;
        cursor: pointer;
    }

    .product-card:hover {
        transform: translateY(-8px);
        box-shadow: var(--shadow-medium);
        border-color: var(--primary-black);
    }

    .product-link {
        text-decoration: none;
        color: inherit;
        display: block;
    }

    .product-image {
        width: 100%;
        height: 280px;
        object-fit: cover;
        border-radius: 12px;
        margin-bottom: 1.5rem;
        background: var(--light-gray);
        transition: transform .3s;
    }

    .product-card:hover .product-image {
        transform: scale(1.02);
    }

    .discount-badge {
        position: absolute;
        top: 1rem;
        left: 1rem;
        background: var(--primary-black);
        color: var(--pure-white);
        padding: .5rem 1rem;
        border-radius: 20px;
        font-weight: 600;
        font-size: .85rem;
        z-index: 2;
    }

    .product-info {
        margin-bottom: 1.5rem;
    }

    .product-name {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--primary-black);
        margin-bottom: .5rem;
    }

    .product-brand {
        font-size: .9rem;
        color: var(--dark-gray);
        font-weight: 500;
        margin-bottom: 1rem;
    }

    .product-prices {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .new-price {
        font-size: 1.4rem;
        font-weight: 800;
        color: var(--primary-black);
    }

    .old-price {
        font-size: 1.1rem;
        color: var(--dark-gray);
        text-decoration: line-through;
        font-weight: 500;
    }

    .product-actions {
        display: flex;
        gap: .75rem;
    }

    .action-btn {
        flex: 1;
        padding: .85rem;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        transition: all .3s;
        font-weight: 600;
        text-decoration: none;
        text-align: center;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: .5rem;
        font-size: .9rem;
    }

    .cart-btn {
        background: var(--primary-black);
        color: var(--pure-white);
        border: 1px solid var(--primary-black);
    }

    .cart-btn:hover {
        background: var(--soft-black);
        transform: translateY(-1px);
        box-shadow: var(--shadow-light);
    }

    .favorite-btn {
        background: var(--pure-white);
        color: var(--primary-black);
        border: 1px solid var(--medium-gray);
        width: 48px;
    }

    .favorite-btn:hover,
    .favorite-btn.active {
        background: var(--primary-black);
        color: var(--pure-white);
        border-color: var(--primary-black);
    }

    /* Newsletter */
    .newsletter-section {
        padding: 4rem 0;
        background: var(--primary-black);
        color: var(--pure-white);
    }

    .newsletter-container {
        max-width: 800px;
        margin: 0 auto;
        padding: 0 2rem;
        text-align: center;
    }

    .newsletter-title {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 1rem;
    }

    .newsletter-subtitle {
        font-size: 1.1rem;
        color: rgba(255, 255, 255, .8);
        margin-bottom: 2rem;
    }

    .newsletter-form {
        display: flex;
        gap: 1rem;
        max-width: 400px;
        margin: 0 auto;
    }

    .newsletter-input {
        flex: 1;
        padding: 1rem;
        border: 1px solid rgba(255, 255, 255, .2);
        border-radius: 8px;
        background: rgba(255, 255, 255, .1);
        color: var(--pure-white);
        font-size: 1rem;
    }

    .newsletter-input::placeholder {
        color: rgba(255, 255, 255, .6);
    }

    .newsletter-btn {
        background: var(--pure-white);
        color: var(--primary-black);
        padding: 1rem 1.5rem;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all .3s;
    }

    .newsletter-btn:hover {
        background: var(--light-gray);
    }

    /* Reveal */
    .reveal {
        opacity: 0;
        transform: translateY(40px);
        transition: all .6s ease;
    }

    .reveal.active {
        opacity: 1;
        transform: translateY(0);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .header-container {
            flex-direction: column;
            gap: 1rem;
            padding: 1rem;
        }

        .nav-menu {
            flex-wrap: wrap;
            justify-content: center;
            gap: 1.5rem;
        }

        .hero-title {
            font-size: 2.5rem;
        }

        .hero-subtitle {
            font-size: 1.1rem;
        }

        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 2rem;
        }

        .products-grid,
        .brands-grid {
            grid-template-columns: 1fr;
        }

        .newsletter-form {
            flex-direction: column;
        }

        .section-title {
            font-size: 2rem;
        }
    }

    @media (max-width: 480px) {
        .hero-title {
            font-size: 2rem;
        }

        .stats-grid {
            grid-template-columns: 1fr;
        }

        .stat-item h3 {
            font-size: 2rem;
        }
    }

    * {
        scroll-behavior: smooth;
    }

    .cta-button:focus,
    .action-btn:focus,
    .header-icon:focus {
        outline: 2px solid var(--primary-black);
        outline-offset: 2px;
    }
    </style>
</head>

<body>
    <!-- Header épuré -->
    <header class="modern-header">
        <div class="header-container">
            <a href="#" class="logo">SneakSpot</a>
            <nav>
                <ul class="nav-menu">
                    <li><a href="#">Accueil</a></li>
                    <li><a href="#products">Catalogue</a></li>
                    <li><a href="#brands">Marques</a></li>
                    <li><a href="#promos">Promotions</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </nav>
            <div class="header-actions">
                <a href="#" class="header-icon" title="Rechercher"><i class="fas fa-search"></i></a>
                <a href="favorites.php" class="header-icon" title="Favoris"><i class="fas fa-heart"></i></a>
                <a href="call.php" class="header-icon" title="Panier / Commander"><i
                        class="fas fa-shopping-bag"></i></a>
                <a href="#" class="header-icon" title="Mon compte"><i class="fas fa-user"></i></a>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-container">
            <div class="hero-content reveal">
                <h1 class="hero-title">Collection Premium 2025</h1>
                <p class="hero-subtitle">Découvrez notre sélection exclusive de sneakers avec les dernières tendances et
                    des prix exceptionnels. Qualité garantie et livraison rapide.</p>
                <a href="#products" class="cta-button"><i class="fas fa-arrow-right"></i> Voir le catalogue</a>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="stats-container">
            <div class="stats-grid reveal">
                <div class="stat-item">
                    <h3>500+</h3>
                    <p>Modèles disponibles</p>
                </div>
                <div class="stat-item">
                    <h3>50+</h3>
                    <p>Marques premium</p>
                </div>
                <div class="stat-item">
                    <h3>24h</h3>
                    <p>Livraison express</p>
                </div>
                <div class="stat-item">
                    <h3>98%</h3>
                    <p>Clients satisfaits</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Marques -->
    <section class="brands-section" id="brands">
        <div class="brands-container">
            <div class="section-header reveal">
                <h2 class="section-title">Nos Marques Partenaires</h2>
                <p class="section-subtitle">Les plus grandes marques de sneakers vous attendent</p>
            </div>
            <div class="brands-grid">
                <div class="brand-card reveal">
                    <img src="brands/dior.jpg" alt="Dior" class="brand-img">
                    <h3 class="brand-title">Dior</h3>
                </div>
                <div class="brand-card reveal">
                    <img src="brands/jordan.jpg" alt="Jordan" class="brand-img">
                    <h3 class="brand-title">Jordan</h3>
                </div>
                <div class="brand-card reveal">
                    <img src="brands/nike.jpg" alt="Nike" class="brand-img">
                    <h3 class="brand-title">Nike</h3>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Produits (dynamique PHP) -->
    <section class="products-section" id="products">
        <div class="products-container">
            <div class="section-header reveal">
                <h2 class="section-title">Nouveautés</h2>
                <p class="section-subtitle">Les derniers modèles qui font sensation</p>
            </div>
            <div class="products-grid">
                <?php foreach ($sneakers as $data):
                    $percent = isset($data['percent_show']) ? (float)$data['percent_show'] : 0;
                    $price = isset($data['price']) ? (float)$data['price'] : 0;
                    $newprice = $price;
                    if ($percent > 0) {
                        $newprice = $price - ($price * $percent / 100);
                    }
                    $model = htmlspecialchars($data['model'] ?? 'Modèle');
                    $brand = htmlspecialchars($data['brand'] ?? '');
                    $img = 'item/back/' . htmlspecialchars($data['image'] ?? '');
                    $id = (int)($data['id'] ?? 0);
                ?>
                <div class="product-card reveal">
                    <?php if ($percent > 0): ?><div class="discount-badge">-<?= (int)$percent; ?>%</div><?php endif; ?>
                    <a class="product-link" href="single-product.php?sneaker=<?= $id; ?>" title="Voir le produit">
                        <img src="<?= $img; ?>" alt="<?= $model; ?>" class="product-image"
                            onerror="this.src='item/back/BlackCat/blk1.png'">
                    </a>
                    <div class="product-info">
                        <h3 class="product-name"><?= $model; ?></h3>
                        <?php if ($brand): ?><p class="product-brand"><?= $brand; ?></p><?php endif; ?>
                        <div class="product-prices">
                            <?php if ($percent > 0): ?><span
                                class="new-price"><?= number_format($newprice, 2, '.', ' '); ?> CHF</span>
                            <span class="old-price"><?= number_format($price, 2, '.', ' '); ?> CHF</span>
                            <?php else: ?><span class="new-price"><?= number_format($price, 2, '.', ' '); ?>
                                CHF</span><?php endif; ?>
                        </div>
                    </div>
                    <div class="product-actions">
                        <a href="call.php" class="action-btn cart-btn"><i class="fas fa-shopping-cart"></i> Acheter</a>
                        <form method="POST" action="add_to_favorites.php" style="margin:0">
                            <input type="hidden" name="favorite_id" value="<?= $id; ?>">
                            <button class="action-btn favorite-btn" type="submit" title="Ajouter aux favoris"><i
                                    class="fas fa-heart"></i></button>
                        </form>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Newsletter -->
    <section class="newsletter-section">
        <div class="newsletter-container reveal">
            <h2 class="newsletter-title">Restez informé</h2>
            <p class="newsletter-subtitle">Recevez nos dernières nouveautés et offres exclusives</p>
            <form class="newsletter-form"
                onsubmit="event.preventDefault(); this.querySelector('.newsletter-btn').textContent='Inscrit!'; setTimeout(()=>{ this.querySelector('.newsletter-btn').textContent=\'S\' + 'abonner'; this.reset(); }, 2000);">
                <input type="email" class="newsletter-input" placeholder="Votre adresse email" required>
                <button type="submit" class="newsletter-btn">S'abonner</button>
            </form>
        </div>
    </section>

    <script>
    // Animation de révélation au scroll
    function revealOnScroll() {
        document.querySelectorAll('.reveal').forEach(el => {
            const windowHeight = window.innerHeight;
            const top = el.getBoundingClientRect().top;
            if (top < windowHeight - 100) el.classList.add('active');
        });
    }
    // Smooth scroll
    document.querySelectorAll('a[href^="#"]').forEach(link => {
        link.addEventListener('click', function(e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    // Header scroll effect
    const header = document.querySelector('.modern-header');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            header.style.background = 'rgba(255,255,255,0.98)';
            header.style.boxShadow = '0 2px 20px rgba(0,0,0,0.1)';
        } else {
            header.style.background = 'rgba(255,255,255,0.95)';
            header.style.boxShadow = 'none';
        }
    });
    // Toggle favoris (visuel)
    document.addEventListener('click', (e) => {
        if (e.target.closest('.favorite-btn') && e.target.tagName !== 'FORM') {
            const btn = e.target.closest('.favorite-btn');
            btn.classList.toggle('active');
        }
    });
    // Init
    document.addEventListener('DOMContentLoaded', () => {
        revealOnScroll();
    });
    let ticking = false;
    window.addEventListener('scroll', () => {
        if (!ticking) {
            requestAnimationFrame(() => {
                revealOnScroll();
                ticking = false;
            });
            ticking = true;
        }
    });
    </script>
</body>

</html>