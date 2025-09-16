<?php
require_once "DataBase/db.php";

// Récupération sécurisée de l'ID produit
$id = isset($_GET['sneaker']) ? (int)$_GET['sneaker'] : 0;

// Chargement du produit
$stmt = $pdo->prepare("SELECT * FROM sneaker WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    http_response_code(404);
    echo "<h1 style='font-family:Inter,system-ui,sans-serif;text-align:center;margin-top:4rem'>Produit introuvable</h1>";
    exit;
}

// Données produit
$model   = htmlspecialchars($product['model'] ?? 'Sneaker');
$brand   = htmlspecialchars($product['brand'] ?? '');
$cat     = htmlspecialchars($product['category'] ?? 'Sneakers');
$price   = isset($product['price']) ? (float)$product['price'] : 0.0;
$percent = isset($product['percent_show']) ? (float)$product['percent_show'] : 0.0;
$newprice = $percent > 0 ? ($price - ($price * $percent / 100)) : $price;
$economy  = max(0, $price - $newprice);
$desc    = htmlspecialchars($product['description'] ?? "");

// Images (grande + miniatures). Si votre BDD a image2, image3, image4, on les prend; sinon on duplique.
$img1 = 'item/back/' . htmlspecialchars($product['image'] ?? '');
$img2 = 'item/back/' . htmlspecialchars($product['image2'] ?? ($product['image'] ?? ''));
$img3 = 'item/back/' . htmlspecialchars($product['image3'] ?? ($product['image'] ?? ''));
$img4 = 'item/back/' . htmlspecialchars($product['image4'] ?? ($product['image'] ?? ''));
$thumbs = array_unique(array_filter([$img1, $img2, $img3, $img4]));

// Tailles (facultatif): si champ `sizes` (ex: "39,40,41,42-OUT,43,44,45-OUT,46") alors -OUT rend indisponible
$sizes = [];
if (!empty($product['sizes'])) {
    foreach (explode(',', $product['sizes']) as $raw) {
        $raw = trim($raw);
        if ($raw === '') continue;
        $unavailable = stripos($raw, '-OUT') !== false;
        $num = (int)preg_replace('/[^0-9]/', '', $raw);
        if ($num) $sizes[] = ['v' => $num, 'out' => $unavailable];
    }
}
// Si pas de tailles en BDD, on propose une grille par défaut
if (!$sizes) {
    $sizes = [39, 40, 41, 42, 43, 44, 45, 46];
    $sizes = array_map(fn($v) => ['v' => $v, 'out' => false], $sizes);
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $model; ?> - SneakHub</title>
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
        --dark-gray: #666;
        --success-color: #4CAF50;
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
        width: 100%;
        z-index: 1000;
        transition: all .3s ease
    }

    .header-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 1rem 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center
    }

    .logo {
        font-size: 2rem;
        font-weight: 800;
        color: var(--primary-black);
        text-decoration: none;
        letter-spacing: -1px
    }

    .nav-menu {
        display: flex;
        list-style: none;
        gap: 2rem
    }

    .nav-menu a {
        color: var(--dark-gray);
        text-decoration: none;
        font-weight: 500;
        transition: all .3s ease;
        position: relative;
        font-size: .95rem
    }

    .nav-menu a:hover {
        color: var(--primary-black)
    }

    .nav-menu a::after {
        content: '';
        position: absolute;
        width: 0;
        height: 2px;
        bottom: -8px;
        left: 50%;
        background: var(--primary-black);
        transition: all .3s ease;
        transform: translateX(-50%)
    }

    .nav-menu a:hover::after {
        width: 100%
    }

    .header-actions {
        display: flex;
        gap: .5rem;
        align-items: center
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
        transition: all .3s ease;
        border: 1px solid var(--medium-gray)
    }

    .header-icon:hover {
        background: var(--primary-black);
        color: var(--pure-white);
        transform: translateY(-2px);
        box-shadow: var(--shadow-medium)
    }

    /* Breadcrumb */
    .breadcrumb-section {
        margin-top: 90px;
        padding: 1.5rem 0;
        background: var(--pure-white);
        border-bottom: 1px solid var(--medium-gray)
    }

    .breadcrumb-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 2rem
    }

    .breadcrumb {
        display: flex;
        align-items: center;
        gap: .5rem;
        font-size: .9rem
    }

    .breadcrumb a {
        color: var(--dark-gray);
        text-decoration: none
    }

    .breadcrumb a:hover {
        color: var(--primary-black)
    }

    .breadcrumb-separator {
        color: var(--dark-gray)
    }

    .breadcrumb-current {
        color: var(--primary-black);
        font-weight: 500
    }

    /* Product */
    .product-section {
        padding: 4rem 0;
        background: var(--pure-white)
    }

    .product-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 2rem
    }

    .product-layout {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 4rem;
        align-items: start
    }

    .product-gallery {
        position: sticky;
        top: 120px
    }

    .main-image-container {
        position: relative;
        margin-bottom: 1rem;
        background: var(--light-gray);
        border-radius: 20px;
        overflow: hidden
    }

    .main-image {
        width: 100%;
        height: 500px;
        object-fit: cover;
        cursor: zoom-in;
        transition: transform .3s ease
    }

    .main-image:hover {
        transform: scale(1.05)
    }

    .discount-badge {
        position: absolute;
        top: 1.5rem;
        left: 1.5rem;
        background: var(--primary-black);
        color: #fff;
        padding: .7rem 1.3rem;
        border-radius: 25px;
        font-weight: 700;
        font-size: .9rem;
        z-index: 2
    }

    .wishlist-main {
        position: absolute;
        top: 1.5rem;
        right: 1.5rem;
        background: rgba(255, 255, 255, .9);
        backdrop-filter: blur(10px);
        color: var(--primary-black);
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        border: none;
        cursor: pointer;
        transition: all .3s ease;
        z-index: 2
    }

    .wishlist-main:hover {
        background: var(--primary-black);
        color: #fff;
        transform: scale(1.1)
    }

    .wishlist-main.active {
        background: #e74c3c;
        color: #fff
    }

    .thumbnail-gallery {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: .75rem
    }

    .thumbnail {
        width: 100%;
        height: 80px;
        object-fit: cover;
        border-radius: 8px;
        cursor: pointer;
        transition: all .3s ease;
        border: 2px solid transparent
    }

    .thumbnail:hover,
    .thumbnail.active {
        border-color: var(--primary-black);
        opacity: .8
    }

    .product-info {
        padding: 1rem 0
    }

    .product-category {
        color: var(--dark-gray);
        font-size: .9rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: .5rem
    }

    .product-title {
        font-size: 2.5rem;
        font-weight: 800;
        color: var(--primary-black);
        margin-bottom: 1rem;
        letter-spacing: -1px;
        line-height: 1.2
    }

    .product-rating {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 2rem
    }

    .stars {
        display: flex;
        color: #ffc107
    }

    .rating-text {
        color: var(--dark-gray);
        font-size: .9rem
    }

    .product-prices {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 2rem
    }

    .current-price {
        font-size: 2.2rem;
        font-weight: 800;
        color: var(--primary-black)
    }

    .original-price {
        font-size: 1.5rem;
        color: var(--dark-gray);
        text-decoration: line-through;
        font-weight: 500
    }

    .savings {
        background: #e8f5e8;
        color: #2d7d2d;
        padding: .4rem 1rem;
        border-radius: 20px;
        font-size: .9rem;
        font-weight: 600
    }

    .product-description {
        font-size: 1.1rem;
        color: var(--dark-gray);
        line-height: 1.7;
        margin-bottom: 2.5rem
    }

    .size-selection {
        margin-bottom: 2.5rem
    }

    .size-label {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--primary-black);
        margin-bottom: 1rem
    }

    .size-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(70px, 1fr));
        gap: .75rem
    }

    .size-option {
        background: #fff;
        border: 2px solid var(--medium-gray);
        padding: 1rem .5rem;
        text-align: center;
        border-radius: 8px;
        cursor: pointer;
        transition: all .3s ease;
        font-weight: 600;
        font-size: .95rem
    }

    .size-option:hover {
        border-color: var(--primary-black);
        background: var(--light-gray)
    }

    .size-option.selected {
        background: var(--primary-black);
        color: #fff;
        border-color: var(--primary-black)
    }

    .size-option.unavailable {
        background: var(--light-gray);
        color: var(--dark-gray);
        cursor: not-allowed;
        opacity: .5
    }

    .quantity-section {
        margin-bottom: 2.5rem
    }

    .quantity-label {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--primary-black);
        margin-bottom: 1rem
    }

    .quantity-controls {
        display: flex;
        align-items: center;
        border: 2px solid var(--medium-gray);
        border-radius: 8px;
        width: fit-content
    }

    .quantity-btn {
        background: #fff;
        border: none;
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all .3s ease;
        font-size: 1.2rem;
        color: var(--primary-black)
    }

    .quantity-btn:hover {
        background: var(--light-gray)
    }

    .quantity-input {
        border: none;
        width: 60px;
        height: 45px;
        text-align: center;
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--primary-black)
    }

    .action-buttons {
        display: flex;
        gap: 1rem;
        margin-bottom: 3rem
    }

    .buy-now {
        flex: 1;
        background: #fff;
        color: var(--primary-black);
        padding: 1.2rem 2rem;
        border: 2px solid var(--primary-black);
        border-radius: 12px;
        font-size: 1.1rem;
        font-weight: 700;
        cursor: pointer;
        transition: all .3s ease;
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: .7rem
    }

    .buy-now:hover {
        background: var(--primary-black);
        color: #fff;
        transform: translateY(-2px);
        box-shadow: var(--shadow-medium)
    }

    .product-features {
        background: var(--light-gray);
        padding: 2rem;
        border-radius: 16px;
        margin-bottom: 3rem
    }

    .features-title {
        font-size: 1.3rem;
        font-weight: 700;
        color: var(--primary-black);
        margin-bottom: 1.5rem
    }

    .features-list {
        display: grid;
        gap: 1rem
    }

    .feature-item {
        display: flex;
        align-items: center;
        gap: 1rem
    }

    .feature-icon {
        background: var(--primary-black);
        color: #fff;
        width: 35px;
        height: 35px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: .9rem
    }

    .feature-text {
        font-size: 1rem;
        color: var(--dark-gray);
        font-weight: 500
    }

    .shipping-info {
        border: 1px solid var(--medium-gray);
        border-radius: 12px;
        padding: 1.5rem
    }

    .shipping-title {
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--primary-black);
        margin-bottom: 1rem
    }

    .shipping-options {
        display: grid;
        gap: 1rem
    }

    .shipping-option {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem;
        background: var(--light-gray);
        border-radius: 8px
    }

    .shipping-method {
        display: flex;
        align-items: center;
        gap: .7rem
    }

    .shipping-icon {
        color: var(--primary-black);
        font-size: 1.1rem
    }

    .shipping-details h4 {
        font-size: 1rem;
        font-weight: 600;
        color: var(--primary-black);
        margin-bottom: .2rem
    }

    .shipping-details p {
        font-size: .9rem;
        color: var(--dark-gray)
    }

    .shipping-price {
        font-weight: 700;
        color: var(--primary-black)
    }

    /* Footer moderne */
    .modern-footer {
        background: linear-gradient(135deg, var(--primary-black) 0%, var(--soft-black) 100%);
        color: var(--pure-white);
        position: relative;
        overflow: hidden;
        margin-top: 4rem;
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

    @media (max-width:1024px) {
        .product-layout {
            grid-template-columns: 1fr;
            gap: 3rem
        }

        .product-gallery {
            position: static
        }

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
            padding: 1rem
        }

        .nav-menu {
            flex-wrap: wrap;
            justify-content: center;
            gap: 1.5rem
        }

        .product-title {
            font-size: 2rem
        }

        .current-price {
            font-size: 1.8rem
        }

        .action-buttons {
            flex-direction: column
        }

        .size-grid {
            grid-template-columns: repeat(4, 1fr)
        }

        .thumbnail-gallery {
            grid-template-columns: repeat(3, 1fr)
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
        .product-container {
            padding: 0 1rem
        }

        .main-image {
            height: 350px
        }

        .thumbnail {
            height: 60px
        }

        .size-grid {
            grid-template-columns: repeat(3, 1fr)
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

    .fade-in {
        opacity: 0;
        transform: translateY(30px);
        transition: all .6s ease
    }

    .fade-in.visible {
        opacity: 1;
        transform: translateY(0)
    }

    .success-message {
        position: fixed;
        top: 100px;
        right: 2rem;
        background: var(--success-color);
        color: #fff;
        padding: 1rem 1.5rem;
        border-radius: 8px;
        box-shadow: var(--shadow-medium);
        transform: translateX(100%);
        transition: transform .3s ease;
        z-index: 1001
    }

    .success-message.show {
        transform: translateX(0)
    }
    </style>
</head>

<body>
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

    <section class="breadcrumb-section">
        <div class="breadcrumb-container">
            <nav class="breadcrumb" aria-label="Fil d'ariane">
                <a href="index.php">Accueil</a>
                <span class="breadcrumb-separator">></span>
                <a href="#products">Sneakers</a>
                <span class="breadcrumb-separator">></span>
                <span class="breadcrumb-current"><?= $model; ?></span>
            </nav>
        </div>
    </section>

    <section class="product-section">
        <div class="product-container">
            <div class="product-layout">
                <!-- Gallery -->
                <div class="product-gallery">
                    <div class="main-image-container">
                        <?php if ($percent > 0): ?><div class="discount-badge">-<?= (int)$percent; ?>%</div>
                        <?php endif; ?>
                        <form method="POST" action="add_to_favorites.php"
                            style="position:absolute;top:1.5rem;right:1.5rem;z-index:3;">
                            <input type="hidden" name="favorite_id" value="<?= (int)$product['id']; ?>">
                            <button class="wishlist-main" type="submit" title="Ajouter aux favoris"><i
                                    class="fas fa-heart"></i></button>
                        </form>
                        <img src="<?= $img1; ?>" alt="<?= $model; ?>" class="main-image" id="mainImage"
                            onerror="this.src='brands/nike.jpg'">
                    </div>
                    <div class="thumbnail-gallery">
                        <?php foreach ($thumbs as $i => $src): ?>
                        <img src="<?= $src; ?>" alt="Vue <?= $i + 1; ?>"
                            class="thumbnail <?= $i === 0 ? 'active' : ''; ?>" onclick="changeImage(this)">
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Infos produit -->
                <div class="product-info fade-in">
                    <div class="product-category"><?= $brand ?: 'Sneaker'; ?></div>
                    <h1 class="product-title"><?= $model; ?></h1>

                    <div class="product-rating">
                        <div class="stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                        </div>
                        <span class="rating-text">4.5/5 (127 avis)</span>
                    </div>

                    <div class="product-prices">
                        <span class="current-price"><?= number_format($newprice, 2, '.', ' '); ?> CHF</span>
                        <?php if ($percent > 0): ?>
                        <span class="original-price"><?= number_format($price, 2, '.', ' '); ?> CHF</span>
                        <span class="savings">Économisez <?= number_format($economy, 2, '.', ' '); ?> CHF</span>
                        <?php endif; ?>
                    </div>

                    <?php if ($desc): ?>
                    <p class="product-description"><?= nl2br($desc); ?></p>
                    <?php else: ?>
                    <p class="product-description">Découvrez notre <?= $model; ?> avec matériaux premium, confort et
                        style intemporel. Parfait pour un usage quotidien ou pour vos sorties spéciales.</p>
                    <?php endif; ?>

                    <!-- Tailles -->
                    <div class="size-selection">
                        <div class="size-label">Choisir la taille (EU)</div>
                        <div class="size-grid">
                            <?php foreach ($sizes as $s): $cls = $s['out'] ? 'size-option unavailable' : 'size-option'; ?>
                            <div class="<?= $cls; ?>" onclick="selectSize(this)" data-size="<?= (int)$s['v']; ?>">
                                <?= (int)$s['v']; ?></div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Quantité -->
                    <div class="quantity-section">
                        <div class="quantity-label">Quantité</div>
                        <div class="quantity-controls">
                            <button class="quantity-btn" onclick="decreaseQuantity()"><i
                                    class="fas fa-minus"></i></button>
                            <input type="number" class="quantity-input" value="1" min="1" max="5" id="quantity">
                            <button class="quantity-btn" onclick="increaseQuantity()"><i
                                    class="fas fa-plus"></i></button>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="action-buttons">
                        <a href="/checkout.php" class="buy-now" id="buyNowBtn">
                            <i class="fas fa-bolt"></i> Acheter maintenant
                        </a>
                    </div>

                    <!-- Formulaire caché vers checkout.php -->
                    <form id="buyNowForm" action="checkout.php" method="GET" style="display:none">
                        <input type="hidden" name="id" value="<?= (int)$product['id']; ?>">
                        <input type="hidden" name="size" id="buyNowSize" value="">
                        <input type="hidden" name="qty" id="buyNowQty" value="1">
                    </form>

                    <!-- Caractéristiques -->
                    <div class="product-features fade-in">
                        <h3 class="features-title">Caractéristiques</h3>
                        <div class="features-list">
                            <div class="feature-item">
                                <div class="feature-icon"><i class="fas fa-award"></i></div><span
                                    class="feature-text">Matériaux premium</span>
                            </div>
                            <div class="feature-item">
                                <div class="feature-icon"><i class="fas fa-running"></i></div><span
                                    class="feature-text">Confort au quotidien</span>
                            </div>
                            <div class="feature-item">
                                <div class="feature-icon"><i class="fas fa-shield-alt"></i></div><span
                                    class="feature-text">100% Authentique</span>
                            </div>
                            <div class="feature-item">
                                <div class="feature-icon"><i class="fas fa-heart"></i></div><span
                                    class="feature-text">Style iconique</span>
                            </div>
                        </div>
                    </div>

                    <!-- Livraison -->
                    <div class="shipping-info fade-in">
                        <h3 class="shipping-title">Livraison & Retour</h3>
                        <div class="shipping-options">
                            <div class="shipping-option">
                                <div class="shipping-method"><i class="fas fa-truck shipping-icon"></i>
                                    <div class="shipping-details">
                                        <h4>Livraison standard</h4>
                                        <p>5-7 jours ouvrés</p>
                                    </div>
                                </div><span class="shipping-price">Gratuite</span>
                            </div>
                            <div class="shipping-option">
                                <div class="shipping-method"><i class="fas fa-shipping-fast shipping-icon"></i>
                                    <div class="shipping-details">
                                        <h4>Livraison express</h4>
                                        <p>24-48h</p>
                                    </div>
                                </div><span class="shipping-price">9.90 CHF</span>
                            </div>
                            <div class="shipping-option">
                                <div class="shipping-method"><i class="fas fa-undo shipping-icon"></i>
                                    <div class="shipping-details">
                                        <h4>Retour gratuit</h4>
                                        <p>30 jours pour changer d'avis</p>
                                    </div>
                                </div><span class="shipping-price">Gratuit</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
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

    <div class="success-message" id="successMessage"><i class="fas fa-check-circle"></i> Produit ajouté au panier !
    </div>

    <script>
    function changeImage(thumbnail) {
        const main = document.getElementById('mainImage');
        document.querySelectorAll('.thumbnail').forEach(t => t.classList.remove('active'));
        thumbnail.classList.add('active');
        main.src = thumbnail.src;
    }

    function selectSize(el) {
        if (el.classList.contains('unavailable')) return;
        document.querySelectorAll('.size-option').forEach(s => s.classList.remove('selected'));
        el.classList.add('selected');
    }

    function decreaseQuantity() {
        const q = document.getElementById('quantity');
        const v = parseInt(q.value) || 1;
        if (v > 1) q.value = v - 1;
    }

    function increaseQuantity() {
        const q = document.getElementById('quantity');
        const v = parseInt(q.value) || 1;
        const m = parseInt(q.max) || 5;
        if (v < m) q.value = v + 1;
    }

    function addToCart(productId) {
        const selected = document.querySelector('.size-option.selected');
        if (!selected) {
            alert('Veuillez sélectionner une taille');
            return;
        }
        const qty = document.getElementById('quantity').value;
        showToast();
    }

    function showToast() {
        const m = document.getElementById('successMessage');
        m.classList.add('show');
        setTimeout(() => m.classList.remove('show'), 3000);
    }

    // Buy now functionality
    document.getElementById('buyNowBtn').addEventListener('click', function(e) {
        e.preventDefault();
        const sizeEl = document.querySelector('.size-option.selected');
        if (!sizeEl) {
            alert('Veuillez sélectionner une taille');
            return;
        }
        document.getElementById('buyNowSize').value = sizeEl.dataset.size || '';
        document.getElementById('buyNowQty').value = document.getElementById('quantity')?.value || 1;
        document.getElementById('buyNowForm').submit();
    });

    // Gestion de la newsletter
    function handleNewsletterSubmit(event) {
        event.preventDefault();
        const form = event.target;
        const button = form.querySelector('.newsletter-btn');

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
        animateFooter();
    });

    // Fade-in on scroll
    const els = [...document.querySelectorAll('.fade-in')];
    const obs = new IntersectionObserver((entries) => {
        entries.forEach(e => {
            if (e.isIntersecting) e.target.classList.add('visible');
        });
    }, {
        threshold: .1
    });
    els.forEach(el => obs.observe(el));

    // Initialize everything
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(() => {
            els.forEach(el => el.classList.add('visible'));
            animateFooter();
        }, 200);
    });

    // Back to top functionality
    window.addEventListener('scroll', () => {
        const b = document.getElementById('backToTop');
        if (b) {
            b.style.display = window.scrollY > 500 ? 'flex' : 'none';
        }
    });

    function scrollToTop() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    }
    </script>

    <button id="backToTop" onclick="scrollToTop()"
        style="position:fixed;bottom:2rem;right:2rem;background:var(--primary-black);color:#fff;border:none;border-radius:50%;width:50px;height:50px;cursor:pointer;display:none;align-items:center;justify-content:center;box-shadow:var(--shadow-medium);transition:all .3s ease;z-index:1000;"
        onmouseover="this.style.transform='translateY(-3px)'" onmouseout="this.style.transform='translateY(0)'">
        <i class="fas fa-arrow-up"></i>
    </button>
</body>

</html>