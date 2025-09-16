<?php
// Chargement des données
require_once "DataBase/db.php";
$sql = "SELECT * FROM sneaker";
$req = $pdo->prepare($sql);
$req->execute();
$sneakers = $req->fetchAll(PDO::FETCH_ASSOC);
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
            --shadow-light: 0 2px 20px rgba(0, 0, 0, .08);
            --shadow-medium: 0 8px 30px rgba(0, 0, 0, .12);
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
            background: rgba(255, 255, 255, .95);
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
            flex: 0 0 48px;
            width: 48px;
            padding: .85rem 0;
        }

        .favorite-btn:hover,
        .favorite-btn.active {
            background: var(--primary-black);
            color: var(--pure-white);
            border-color: var(--primary-black);
        }

        /* Footer moderne */
        .modern-footer {
            background: linear-gradient(135deg, var(--primary-black) 0%, var(--soft-black) 100%);
            color: var(--pure-white);
            position: relative;
            overflow: hidden;
        }

        .modern-footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        }

        .footer-main {
            padding: 4rem 0 2rem;
            position: relative;
        }

        .footer-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr 1.5fr;
            gap: 3rem;
            margin-bottom: 3rem;
        }

        .footer-brand {
            max-width: 350px;
        }

        .footer-logo {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--pure-white);
            text-decoration: none;
            letter-spacing: -1px;
            display: inline-block;
            margin-bottom: 1.5rem;
            transition: all 0.3s ease;
        }

        .footer-logo:hover {
            transform: scale(1.05);
            text-shadow: 0 0 20px rgba(255, 255, 255, 0.3);
        }

        .footer-description {
            color: rgba(255, 255, 255, 0.8);
            line-height: 1.6;
            margin-bottom: 2rem;
            font-size: 1rem;
        }

        .social-links {
            display: flex;
            gap: 1rem;
        }

        .social-link {
            width: 44px;
            height: 44px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--pure-white);
            text-decoration: none;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .social-link:hover {
            background: var(--pure-white);
            color: var(--primary-black);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 255, 255, 0.2);
        }

        .footer-section h3 {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            color: var(--pure-white);
            position: relative;
        }

        .footer-section h3::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 30px;
            height: 2px;
            background: linear-gradient(90deg, var(--pure-white), transparent);
        }

        .footer-links {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-links li {
            margin-bottom: 0.75rem;
        }

        .footer-links a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s ease;
            font-weight: 400;
            position: relative;
            display: inline-block;
        }

        .footer-links a:hover {
            color: var(--pure-white);
            transform: translateX(5px);
        }

        .footer-links a::before {
            content: '→';
            position: absolute;
            left: -20px;
            opacity: 0;
            transition: all 0.3s ease;
        }

        .footer-links a:hover::before {
            opacity: 1;
            left: -15px;
        }

        .newsletter-section {
            max-width: 400px;
        }

        .newsletter-form {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .newsletter-input {
            padding: 1rem;
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.1);
            color: var(--pure-white);
            font-size: 1rem;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }

        .newsletter-input:focus {
            outline: none;
            border-color: var(--pure-white);
            box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.1);
            background: rgba(255, 255, 255, 0.15);
        }

        .newsletter-input::placeholder {
            color: rgba(255, 255, 255, 0.6);
        }

        .newsletter-btn {
            background: linear-gradient(45deg, var(--pure-white), #f0f0f0);
            color: var(--primary-black);
            padding: 1rem 1.5rem;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 1rem;
        }

        .newsletter-btn:hover {
            background: linear-gradient(45deg, #f0f0f0, #e0e0e0);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 255, 255, 0.3);
        }

        .footer-divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            margin: 2rem 0;
        }

        .footer-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
            padding: 1.5rem 0;
        }

        .footer-copyright {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.9rem;
        }

        .footer-copyright a {
            color: var(--pure-white);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .footer-copyright a:hover {
            text-shadow: 0 0 10px rgba(255, 255, 255, 0.5);
        }

        .footer-legal {
            display: flex;
            gap: 2rem;
            flex-wrap: wrap;
        }

        .footer-legal a {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .footer-legal a:hover {
            color: var(--pure-white);
        }

        .footer-decoration {
            position: absolute;
            top: 0;
            right: 0;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.05) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .footer-decoration::before {
            content: '';
            position: absolute;
            top: 50px;
            left: 50px;
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.03) 0%, transparent 70%);
            border-radius: 50%;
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

        /* Animation footer */
        .footer-animate {
            opacity: 0;
            transform: translateY(30px);
            animation: footerFadeIn 0.8s ease forwards;
        }

        @keyframes footerFadeIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .footer-animate:nth-child(1) {
            animation-delay: 0.1s;
        }

        .footer-animate:nth-child(2) {
            animation-delay: 0.2s;
        }

        .footer-animate:nth-child(3) {
            animation-delay: 0.3s;
        }

        .footer-animate:nth-child(4) {
            animation-delay: 0.4s;
        }

        .footer-animate:nth-child(5) {
            animation-delay: 0.5s;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .footer-grid {
                grid-template-columns: repeat(3, 1fr);
                gap: 2rem;
            }

            .footer-brand {
                grid-column: 1 / -1;
                max-width: none;
                text-align: center;
                margin-bottom: 2rem;
            }
        }

        @media (max-width:768px) {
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

            .section-title {
                font-size: 2rem;
            }

            .footer-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 2rem;
            }

            .footer-main {
                padding: 3rem 0 1.5rem;
            }

            .footer-container {
                padding: 0 1.5rem;
            }

            .footer-bottom {
                flex-direction: column;
                text-align: center;
                gap: 1.5rem;
            }

            .footer-legal {
                justify-content: center;
            }
        }

        @media (max-width:480px) {
            .hero-title {
                font-size: 2rem;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .stat-item h3 {
                font-size: 2rem;
            }

            .footer-grid {
                grid-template-columns: 1fr;
                gap: 2rem;
            }

            .footer-brand {
                text-align: center;
            }

            .social-links {
                justify-content: center;
            }

            .footer-legal {
                flex-direction: column;
                gap: 1rem;
            }

            .newsletter-section {
                max-width: none;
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
    <!-- Header -->
    <header class="modern-header">
        <div class="header-container">
            <a href="index.php" class="logo" aria-label="Accueil SneakHub">SneakSpot</a>
            <nav aria-label="Navigation principale">
                <ul class="nav-menu">
                    <li><a href="index.php">Accueil</a></li>
                    <li><a href="#products">Sneakers</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </nav>
            <div class="header-actions">
                <a href="#" class="header-icon" title="Mon compte" aria-label="Mon compte">
                    <i class="fas fa-user" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </header>

    <!-- Hero -->
    <section class="hero-section">
        <div class="hero-container">
            <div class="hero-content reveal">
                <h1 class="hero-title">Collection Premium 2025</h1>
                <p class="hero-subtitle">
                    Découvrez notre sélection exclusive de sneakers avec les dernières tendances et des prix
                    exceptionnels.
                    Qualité garantie et livraison rapide.
                </p>
                <a href="#products" class="cta-button"><i class="fas fa-arrow-right" aria-hidden="true"></i> Voir le
                    catalogue</a>
            </div>
        </div>
    </section>

    <!-- Stats -->
    <section class="stats-section" aria-label="Statistiques">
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

    <!-- Marques -->
    <section class="brands-section" id="brands">
        <div class="brands-container">
            <div class="section-header reveal">
                <h2 class="section-title">Nos Marques Partenaires</h2>
                <p class="section-subtitle">Les plus grandes marques de sneakers vous attendent</p>
            </div>
            <div class="brands-grid">
                <div class="brand-card reveal">
                    <img src="brands/dior.jpg" alt="Marque Dior" class="brand-img">
                    <h3 class="brand-title">Dior</h3>
                </div>
                <div class="brand-card reveal">
                    <img src="brands/jordan.jpg" alt="Marque Jordan" class="brand-img">
                    <h3 class="brand-title">Jordan</h3>
                </div>
                <div class="brand-card reveal">
                    <img src="brands/nike.jpg" alt="Marque Nike" class="brand-img">
                    <h3 class="brand-title">Nike</h3>
                </div>
            </div>
        </div>
    </section>

    <!-- Produits -->
    <section class="products-section" id="products">
        <div class="products-container">
            <div class="section-header reveal">
                <h2 class="section-title">Nouveautés</h2>
                <p class="section-subtitle">Les derniers modèles qui font sensation</p>
            </div>

            <?php if (empty($sneakers)): ?>
                <p class="reveal" style="text-align:center; color:#666;">Aucun produit pour le moment.</p>
            <?php else: ?>
                <div class="products-grid">
                    <?php foreach ($sneakers as $data):
                        $percent  = isset($data['percent_show']) ? (float)$data['percent_show'] : 0.0;
                        $price    = isset($data['price']) ? (float)$data['price'] : 0.0;
                        $newprice = $percent > 0 ? ($price - ($price * $percent / 100)) : $price;

                        $model = htmlspecialchars($data['model'] ?? 'Modèle', ENT_QUOTES, 'UTF-8');
                        $brand = htmlspecialchars($data['brand'] ?? '', ENT_QUOTES, 'UTF-8');

                        // Image (fallback propre si vide/absente)
                        $imageName = trim((string)($data['image'] ?? ''));
                        $imgPath   = $imageName !== '' ? "item/back/" . $imageName : "item/back/BlackCat/blk1.png";
                        $imgAttr   = htmlspecialchars($imgPath, ENT_QUOTES, 'UTF-8');

                        $id = (int)($data['id'] ?? 0);
                    ?>
                        <div class="product-card reveal">
                            <?php if ($percent > 0): ?>
                                <div class="discount-badge">-<?= (int)$percent; ?>%</div>
                            <?php endif; ?>

                            <a class="product-link" href="product.php?sneaker=<?= $id; ?>"
                                title="Voir le produit <?= $model; ?>">
                                <img src="<?= $imgAttr; ?>" alt="<?= $model; ?>" class="product-image"
                                    onerror="this.onerror=null;this.src='item/back/BlackCat/blk1.png';">
                            </a>

                            <div class="product-info">
                                <h3 class="product-name"><?= $model; ?></h3>
                                <?php if ($brand): ?><p class="product-brand"><?= $brand; ?></p><?php endif; ?>

                                <div class="product-prices">
                                    <?php if ($percent > 0): ?>
                                        <span class="new-price"><?= number_format($newprice, 2, '.', ' '); ?> CHF</span>
                                        <span class="old-price"><?= number_format($price, 2, '.', ' '); ?> CHF</span>
                                    <?php else: ?>
                                        <span class="new-price"><?= number_format($price, 2, '.', ' '); ?> CHF</span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="product-actions">
                                <a href="product.php" class="action-btn cart-btn">
                                    <i class="fas fa-shopping-cart" aria-hidden="true"></i> Acheter
                                </a>

                                <form method="POST" action="add_to_favorites.php" style="margin:0">
                                    <input type="hidden" name="favorite_id" value="<?= $id; ?>">

                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer class="modern-footer">
        <div class="footer-decoration"></div>

        <div class="footer-main">
            <div class="footer-container">
                <div class="footer-grid">
                    <!-- Branding -->
                    <div class="footer-brand footer-animate">
                        <a href="index.php" class="footer-logo">SneakSpot</a>
                        <p class="footer-description">
                            Votre destination premium pour les sneakers les plus exclusives.
                            Découvrez notre collection soigneusement sélectionnée des plus grandes marques mondiales.
                        </p>
                        <div class="social-links">
                            <a href="https://www.facebook.com" class="social-link" aria-label="Facebook"
                                target="_blank">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="https://www.instagram.com" class="social-link" aria-label="Instagram"
                                target="_blank">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a href="https://www.twitter.com" class="social-link" aria-label="Twitter" target="_blank">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="https://www.youtube.com" class="social-link" aria-label="YouTube" target="_blank">
                                <i class="fab fa-youtube"></i>
                            </a>
                            <a href="https://www.tiktok.com" class="social-link" aria-label="TikTok" target="_blank">
                                <i class="fab fa-tiktok"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Navigation -->
                    <div class="footer-section footer-animate">
                        <h3>Navigation</h3>
                        <ul class="footer-links">
                            <li><a href="index.php">Accueil</a></li>
                            <li><a href="#products">Sneakers</a></li>
                            <li><a href="#brands">Marques</a></li>
                            <li><a href="contact.php">Contact</a></li>
                            <li><a href="about.php">À propos</a></li>
                        </ul>
                    </div>

                    <!-- Catégories -->
                    <div class="footer-section footer-animate">
                        <h3>Catégories</h3>
                        <ul class="footer-links">
                            <li><a href="category.php?brand=nike">Nike</a></li>
                            <li><a href="category.php?brand=jordan">Jordan</a></li>
                            <li><a href="category.php?brand=dior">Dior</a></li>
                            <li><a href="category.php?type=nouveautes">Nouveautés</a></li>
                            <li><a href="category.php?type=promos">Promotions</a></li>
                        </ul>
                    </div>

                    <!-- Support -->
                    <div class="footer-section footer-animate">
                        <h3>Support</h3>
                        <ul class="footer-links">
                            <li><a href="help.php">Centre d'aide</a></li>
                            <li><a href="shipping.php">Livraison</a></li>
                            <li><a href="returns.php">Retours</a></li>
                            <li><a href="size-guide.php">Guide des tailles</a></li>
                            <li><a href="faq.php">FAQ</a></li>
                        </ul>
                    </div>

                    <!-- Newsletter -->
                    <div class="footer-section newsletter-section footer-animate">
                        <h3>Restez connecté</h3>
                        <p style="color: rgba(255, 255, 255, 0.8); margin-bottom: 1rem; font-size: 0.9rem;">
                            Recevez nos dernières nouveautés et offres exclusives directement dans votre boîte mail.
                        </p>
                        <form class="newsletter-form" onsubmit="handleNewsletterSubmit(event)">
                            <input type="email" class="newsletter-input" placeholder="Votre adresse email" required
                                aria-label="Adresse email pour la newsletter">
                            <button type="submit" class="newsletter-btn">
                                S'abonner <i class="fas fa-paper-plane" style="margin-left: 0.5rem;"></i>
                            </button>
                        </form>
                    </div>
                </div>

                <div class="footer-divider"></div>

                <div class="footer-bottom">
                    <div class="footer-copyright">
                        © 2025 SneakSpot. Tous droits réservés. | Développé par
                        <a href="https://codenest.ch" target="_blank">CodeNest.ch</a>
                    </div>
                    <div class="footer-legal">
                        <a href="privacy.php">Politique de confidentialité</a>
                        <a href="terms.php">Conditions d'utilisation</a>
                        <a href="cookies.php">Politique des cookies</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Animation de révélation au scroll
        function revealOnScroll() {
            document.querySelectorAll('.reveal').forEach(el => {
                const windowHeight = window.innerHeight;
                const top = el.getBoundingClientRect().top;
                if (top < windowHeight - 100) el.classList.add('active');
            });
        }

        // Smooth scroll (ne bloque que si une cible existe)
        document.querySelectorAll('a[href^="#"]').forEach(link => {
            link.addEventListener('click', function(e) {
                const selector = this.getAttribute('href');
                if (!selector) return;
                const target = document.querySelector(selector);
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

        // Toggle favoris (visuel uniquement)
        document.addEventListener('click', (e) => {
            const btn = e.target.closest('.favorite-btn');
            if (btn) {
                // Le formulaire se soumettra quand même (POST), ici c'est juste le feedback visuel rapide
                btn.classList.toggle('active');
            }
        });

        // Gestion de la newsletter
        function handleNewsletterSubmit(event) {
            event.preventDefault();
            const form = event.target;
            const button = form.querySelector('.newsletter-btn');
            const input = form.querySelector('.newsletter-input');

            // Animation de succès
            button.innerHTML = 'Inscrit ! <i class="fas fa-check" style="margin-left: 0.5rem;"></i>';
            button.style.background = 'linear-gradient(45deg, #4CAF50, #45a049)';
            button.style.color = 'white';

            // Reset après 3 secondes
            setTimeout(() => {
                button.innerHTML = 'S\'abonner <i class="fas fa-paper-plane" style="margin-left: 0.5rem;"></i>';
                button.style.background = '';
                button.style.color = '';
                form.reset();
            }, 3000);
        }

        // Animation d'entrée au scroll pour le footer
        function animateFooter() {
            const footer = document.querySelector('.modern-footer');
            const footerTop = footer.offsetTop;
            const scrollTop = window.pageYOffset;
            const windowHeight = window.innerHeight;

            if (scrollTop + windowHeight > footerTop + 100) {
                const animateElements = footer.querySelectorAll('.footer-animate');
                animateElements.forEach((element, index) => {
                    setTimeout(() => {
                        element.style.animationPlayState = 'running';
                    }, index * 100);
                });
            }
        }

        // Init
        document.addEventListener('DOMContentLoaded', () => {
            revealOnScroll();
            setTimeout(animateFooter, 500);
        });

        let ticking = false;
        window.addEventListener('scroll', () => {
            if (!ticking) {
                requestAnimationFrame(() => {
                    revealOnScroll();
                    animateFooter();
                    ticking = false;
                });
                ticking = true;
            }
        });
    </script>
</body>

</html>