<?php
// checkout.php — Page Commande SneakHub (standalone, sans header/footer includes)
require_once __DIR__ . '/DataBase/db.php';

// Récup paramètres (depuis le bouton "Acheter")
$productId = isset($_REQUEST['id']) ? (int)$_REQUEST['id'] : 0;
$qty       = isset($_REQUEST['qty']) ? max(1, (int)$_REQUEST['qty']) : 1;
$sizeSel   = isset($_REQUEST['size']) ? htmlspecialchars(trim($_REQUEST['size']), ENT_QUOTES, 'UTF-8') : '';

// Charger le produit
$stmt = $pdo->prepare('SELECT * FROM sneaker WHERE id = :id LIMIT 1');
$stmt->execute([':id' => $productId]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    http_response_code(404);
}

// Données produit / prix
$model    = htmlspecialchars($product['model'] ?? 'Sneaker', ENT_QUOTES, 'UTF-8');
$brand    = htmlspecialchars($product['brand'] ?? '', ENT_QUOTES, 'UTF-8');
$price    = isset($product['price']) ? (float)$product['price'] : 0.0;
$percent  = isset($product['percent_show']) ? (float)$product['percent_show'] : 0.0;
$newprice = $percent > 0 ? ($price - ($price * $percent / 100)) : $price;
$imageName = trim((string)($product['image'] ?? ''));
$img      = $imageName !== '' ? 'uploads/' . htmlspecialchars($imageName, ENT_QUOTES, 'UTF-8') : 'item/back/BlackCat/blk1.png';
$imgAttr  = htmlspecialchars($img, ENT_QUOTES, 'UTF-8');

$subtotal = $newprice * $qty;
$vatRate  = 0.081; // TVA Suisse 8.1%
$vatAmt   = round($subtotal * $vatRate, 2);
$shipping = 0.00;  // par défaut (Suisse)
$total    = round($subtotal + $shipping + $vatAmt, 2);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Commande - SneakHub</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
    <style>
    /* ====== Base + Thème (identique à index) ====== */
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
        --success-color: #16a34a;
    }

    body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        background: var(--off-white);
        color: var(--primary-black);
        line-height: 1.6;
    }

    a {
        color: inherit;
    }

    /* ====== Page Checkout ====== */
    .page-wrap {
        padding: 40px 0 80px;
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 2rem;
    }

    /* En-tête local (pas le header global) */
    .local-hero {
        background: var(--pure-white);
        border-bottom: 1px solid var(--medium-gray);
        box-shadow: var(--shadow-light);
        margin-bottom: 30px;
    }

    .local-hero .container {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 20px 2rem;
    }

    .logo-text {
        font-size: 1.5rem;
        font-weight: 800;
        letter-spacing: -.5px;
    }

    .back-link {
        text-decoration: none;
        border: 1px solid var(--medium-gray);
        background: var(--pure-white);
        padding: .6rem 1rem;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        font-weight: 600;
    }

    .back-link:hover {
        background: var(--light-gray);
    }

    .checkout-title {
        font-size: 2.3rem;
        font-weight: 800;
        text-align: center;
        letter-spacing: -1px;
        margin: 10px 0 30px;
    }

    .layout {
        display: grid;
        grid-template-columns: 1fr 380px;
        gap: 40px;
    }

    .card {
        background: var(--pure-white);
        border-radius: 16px;
        padding: 24px;
        border: 1px solid var(--medium-gray);
        box-shadow: var(--shadow-light);
    }

    .section-title {
        font-size: 1.2rem;
        font-weight: 800;
        display: flex;
        align-items: center;
        gap: .65rem;
        margin-bottom: 18px;
    }

    .section-icon {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        background: var(--primary-black);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: .9rem;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }

    .form-group {
        margin-bottom: 16px;
    }

    label {
        display: block;
        font-weight: 600;
        margin-bottom: 6px;
        font-size: .95rem;
    }

    .required {
        color: #e74c3c;
    }

    .input,
    select.input {
        width: 100%;
        padding: 14px;
        border: 2px solid var(--medium-gray);
        border-radius: 8px;
        font-size: 1rem;
        background: #fff;
        color: var(--primary-black);
        transition: .25s;
    }

    .input:focus {
        outline: none;
        border-color: var(--primary-black);
        box-shadow: 0 0 0 3px rgba(26, 26, 26, .1);
    }

    .input.error {
        border-color: #e74c3c;
        box-shadow: 0 0 0 3px rgba(231, 76, 60, .12);
    }

    .checkbox {
        display: flex;
        align-items: center;
        gap: .6rem;
        margin: 14px 0;
    }

    .checkbox input {
        width: 18px;
        height: 18px;
        appearance: none;
        border: 2px solid var(--medium-gray);
        border-radius: 4px;
        position: relative;
        cursor: pointer;
    }

    .checkbox input:checked {
        background: var(--primary-black);
        border-color: var(--primary-black);
    }

    .checkbox input:checked::after {
        content: '\2713';
        color: #fff;
        position: absolute;
        font-size: .8rem;
        top: 45%;
        left: 50%;
        transform: translate(-50%, -50%);
        font-weight: 700;
    }

    .checkbox label {
        color: var(--dark-gray);
        font-size: .95rem;
    }

    .methods {
        display: grid;
        gap: 10px;
    }

    .method {
        border: 2px solid var(--medium-gray);
        border-radius: 10px;
        padding: 14px;
        cursor: pointer;
        background: #fff;
        transition: .25s;
    }

    .method:hover {
        border-color: var(--dark-gray);
    }

    .method.selected {
        border-color: var(--primary-black);
        background: var(--light-gray);
    }

    .method-head {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .radio {
        width: 18px;
        height: 18px;
        border: 2px solid var(--medium-gray);
        border-radius: 50%;
        position: relative;
    }

    .method.selected .radio {
        border-color: var(--primary-black);
    }

    .method.selected .radio::after {
        content: '';
        width: 9px;
        height: 9px;
        background: var(--primary-black);
        border-radius: 50%;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
    }

    .method i {
        font-size: 1.2rem;
    }

    .method h4 {
        font-size: 1rem;
        margin: 0;
    }

    .method p {
        margin: 2px 0 0;
        font-size: .9rem;
        color: var(--dark-gray);
    }

    aside.summary {
        position: sticky;
        top: 20px;
        height: fit-content;
    }

    .item {
        display: flex;
        gap: 14px;
        padding: 14px 0;
        border-bottom: 1px solid var(--medium-gray);
    }

    .item:last-child {
        border-bottom: none;
    }

    .thumb {
        width: 80px;
        height: 80px;
        border-radius: 10px;
        object-fit: cover;
        background: var(--light-gray);
    }

    .item h4 {
        font-size: 1rem;
        margin: 0 0 4px;
    }

    .muted {
        color: var(--dark-gray);
        font-size: .9rem;
    }

    .price {
        margin-left: auto;
        font-weight: 800;
    }

    .breakdown {
        padding: 14px 0;
        border-bottom: 1px solid var(--medium-gray);
    }

    .row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 8px;
    }

    .row strong {
        font-weight: 800;
    }

    .total {
        padding-top: 14px;
        border-top: 2px solid var(--primary-black);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .total .label {
        font-size: 1.05rem;
        font-weight: 800;
    }

    .total .val {
        font-size: 1.25rem;
        font-weight: 900;
    }

    .btn-primary {
        width: 100%;
        margin-top: 18px;
        padding: 16px;
        border: none;
        border-radius: 12px;
        background: var(--primary-black);
        color: #fff;
        font-weight: 800;
        font-size: 1.05rem;
        cursor: pointer;
        transition: .2s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: .6rem;
    }

    .btn-primary:hover {
        background: var(--soft-black);
        transform: translateY(-2px);
        box-shadow: var(--shadow-medium);
    }

    .btn-primary:disabled {
        background: var(--medium-gray);
        color: var(--dark-gray);
        transform: none;
        box-shadow: none;
        cursor: not-allowed;
    }

    .secure {
        background: var(--light-gray);
        border-radius: 8px;
        padding: 10px;
        margin-top: 12px;
        text-align: center;
        font-size: .9rem;
        color: var(--dark-gray);
    }

    /* Modal succès */
    .overlay {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, .45);
        opacity: 0;
        visibility: hidden;
        transition: .2s;
        z-index: 40;
    }

    .overlay.show {
        opacity: 1;
        visibility: visible;
    }

    .modal {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%) scale(.98);
        background: #fff;
        border-radius: 16px;
        padding: 32px;
        width: min(520px, 94vw);
        box-shadow: var(--shadow-medium);
        z-index: 50;
        opacity: 0;
        visibility: hidden;
        transition: .2s;
        text-align: center;
    }

    .modal.show {
        opacity: 1;
        visibility: visible;
        transform: translate(-50%, -50%) scale(1);
    }

    .modal i {
        font-size: 3rem;
        color: var(--success-color);
        margin-bottom: 8px;
    }

    .modal .close-link {
        margin-top: 14px;
        display: inline-block;
        text-decoration: none;
        padding: 10px 16px;
        border-radius: 10px;
        background: var(--primary-black);
        color: #fff;
        font-weight: 700;
    }

    @media (max-width:1024px) {
        .layout {
            grid-template-columns: 1fr;
            gap: 26px;
        }

        aside.summary {
            position: static;
        }
    }

    @media (max-width:768px) {
        .form-row {
            grid-template-columns: 1fr;
        }

        .checkout-title {
            font-size: 1.9rem;
        }
    }
    </style>
</head>

<body>
    <!-- Bandeau local (pas de header global) -->
    <div class="local-hero">
        <div class="container">
            <div class="logo-text">SneakSpot</div>
            <a class="back-link" href="index.php#products"><i class="fas fa-arrow-left"></i> Retour au catalogue</a>
        </div>
    </div>

    <main class="page-wrap">
        <div class="container">
            <?php if (!$product): ?>
            <h1 class="checkout-title">Produit introuvable</h1>
            <?php else: ?>
            <h1 class="checkout-title">Finaliser votre commande</h1>
            <div class="layout">
                <!-- Colonne formulaire -->
                <section>
                    <div class="card">
                        <h2 class="section-title"><span class="section-icon"><i
                                    class="fas fa-user"></i></span>Informations de livraison</h2>
                        <form id="checkoutForm" novalidate>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="firstName">Prénom <span class="required">*</span></label>
                                    <input class="input" type="text" id="firstName" name="firstName" required />
                                </div>
                                <div class="form-group">
                                    <label for="lastName">Nom <span class="required">*</span></label>
                                    <input class="input" type="text" id="lastName" name="lastName" required />
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="email">Email <span class="required">*</span></label>
                                <input class="input" type="email" id="email" name="email" required />
                            </div>
                            <div class="form-group">
                                <label for="phone">Téléphone <span class="required">*</span></label>
                                <input class="input" type="tel" id="phone" name="phone" required />
                            </div>
                            <div class="form-group">
                                <label for="address">Adresse <span class="required">*</span></label>
                                <input class="input" type="text" id="address" name="address" required />
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="city">Ville <span class="required">*</span></label>
                                    <input class="input" type="text" id="city" name="city" required />
                                </div>
                                <div class="form-group">
                                    <label for="postal">Code postal <span class="required">*</span></label>
                                    <input class="input" type="text" id="postal" name="postal" required />
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="country">Pays <span class="required">*</span></label>
                                <select class="input" id="country" name="country" required>
                                    <option value="">Sélectionner un pays</option>
                                    <option value="CH" selected>Suisse</option>
                                    <option value="FR">France</option>
                                    <option value="DE">Allemagne</option>
                                    <option value="IT">Italie</option>
                                    <option value="AT">Autriche</option>
                                </select>
                            </div>
                        </form>
                    </div>

                    <div class="card">
                        <h2 class="section-title"><span class="section-icon"><i
                                    class="fas fa-credit-card"></i></span>Méthode de paiement</h2>
                        <div class="methods">
                            <div class="method selected" data-method="card" onclick="selectMethod(this)">
                                <div class="method-head">
                                    <div class="radio"></div>
                                    <i class="fas fa-credit-card"></i>
                                    <div>
                                        <h4>Carte bancaire</h4>
                                        <p>Visa, Mastercard, American Express</p>
                                    </div>
                                </div>
                            </div>
                            <div class="method" data-method="paypal" onclick="selectMethod(this)">
                                <div class="method-head">
                                    <div class="radio"></div>
                                    <i class="fab fa-paypal"></i>
                                    <div>
                                        <h4>PayPal</h4>
                                        <p>Paiement sécurisé avec PayPal</p>
                                    </div>
                                </div>
                            </div>
                            <div class="method" data-method="bank" onclick="selectMethod(this)">
                                <div class="method-head">
                                    <div class="radio"></div>
                                    <i class="fas fa-university"></i>
                                    <div>
                                        <h4>Virement bancaire</h4>
                                        <p>Paiement par virement SEPA</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="checkbox">
                            <input type="checkbox" id="terms" required />
                            <label for="terms">J'accepte les <a href="#">conditions générales</a> et la <a
                                    href="#">politique de confidentialité</a></label>
                        </div>
                        <div class="checkbox">
                            <input type="checkbox" id="newsletter" />
                            <label for="newsletter">Je souhaite recevoir la newsletter et les offres</label>
                        </div>
                    </div>
                </section>

                <!-- Colonne récap -->
                <aside class="summary card">
                    <h2 class="section-title"><span class="section-icon"><i
                                class="fas fa-shopping-bag"></i></span>Récapitulatif</h2>
                    <div class="item">
                        <img class="thumb" src="<?= $imgAttr; ?>" alt="<?= $model; ?>"
                            onerror="this.onerror=null;this.src='item/back/BlackCat/blk1.png'" />
                        <div>
                            <h4><?= $model; ?></h4>
                            <?php if ($brand): ?><div class="muted">Marque : <?= $brand; ?></div><?php endif; ?>
                            <?php if ($sizeSel): ?><div class="muted">Taille : <?= $sizeSel; ?> EU</div><?php endif; ?>
                            <div class="muted">Quantité : <span id="sumQty"><?= (int)$qty; ?></span></div>
                        </div>
                        <div class="price" id="sumLine"><?= number_format($newprice * $qty, 2, '.', ' '); ?> CHF</div>
                    </div>

                    <div class="breakdown">
                        <div class="row"><span class="muted">Sous-total</span><span
                                id="sumSubtotal"><strong><?= number_format($subtotal, 2, '.', ' '); ?>
                                    CHF</strong></span></div>
                        <div class="row"><span class="muted">Livraison</span><span id="sumShip">Gratuite</span></div>
                        <div class="row"><span class="muted">TVA (8.1%)</span><span
                                id="sumVat"><?= number_format($vatAmt, 2, '.', ' '); ?> CHF</span></div>
                    </div>

                    <div class="total">
                        <div class="label">Total</div>
                        <div class="val" id="sumTotal"><?= number_format($total, 2, '.', ' '); ?> CHF</div>
                    </div>

                    <button class="btn-primary" id="orderBtn" type="button" onclick="processOrder()">
                        <i class="fas fa-lock"></i> Passer la commande
                    </button>
                    <div class="secure"><i class="fas fa-shield-alt" style="color:var(--success-color)"></i> Paiement
                        100% sécurisé — Données cryptées SSL</div>
                </aside>
            </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- Modal succès -->
    <div class="overlay" id="overlay"></div>
    <div class="modal" id="successModal">
        <i class="fas fa-check-circle"></i>
        <h3>Commande confirmée !</h3>
        <p>Merci pour votre achat. Vous recevrez un email de confirmation sous peu.</p>
        <p><strong>Numéro de commande :</strong> <span id="orderNumber"></span></p>
        <a class="close-link" href="index.php">Retour à l'accueil</a>
    </div>

    <script>
    // Validation basique
    function validateForm() {
        const form = document.getElementById('checkoutForm');
        const required = form.querySelectorAll('input[required], select[required]');
        let ok = true;
        required.forEach(el => {
            if (!el.value.trim()) {
                el.classList.add('error');
                ok = false;
            } else {
                el.classList.remove('error');
            }
        });
        if (!document.getElementById('terms').checked) {
            ok = false;
            alert("Veuillez accepter les conditions générales.");
        }
        // Email simple
        const email = document.getElementById('email');
        if (email.value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value)) {
            email.classList.add('error');
            ok = false;
        }
        // Formats de téléphone & CP CH
        const phone = document.getElementById('phone');
        phone.value = phone.value.replace(/[^\d\s+\-()]/g, '');
        const postal = document.getElementById('postal');
        postal.value = postal.value.replace(/[^\d]/g, '').slice(0, 4);
        return ok;
    }

    // Sélecteur méthode de paiement
    function selectMethod(el) {
        document.querySelectorAll('.method').forEach(m => m.classList.remove('selected'));
        el.classList.add('selected');
    }

    // Recalcul livraison selon pays
    (function() {
        const shipEl = document.getElementById('sumShip');
        const totalEl = document.getElementById('sumTotal');
        const baseSubtotal = parseFloat('<?= number_format($subtotal, 2, '.', ''); ?>');
        const baseVat = parseFloat('<?= number_format($vatAmt, 2, '.', ''); ?>');

        function recalc() {
            const val = document.getElementById('country').value;
            let ship = 0;
            let shipText = 'Gratuite';
            if (['FR', 'DE', 'IT', 'AT'].includes(val)) {
                ship = 9.90;
                shipText = '9.90 CHF';
            } else if (val && val !== 'CH') {
                ship = 19.90;
                shipText = '19.90 CHF';
            }
            const tot = (baseSubtotal + baseVat + ship).toFixed(2);
            shipEl.textContent = shipText;
            totalEl.textContent = tot + ' CHF';
        }
        const country = document.getElementById('country');
        if (country) {
            country.addEventListener('change', recalc);
            recalc();
        }
    })();

    // Soumission simulée
    function processOrder() {
        if (!validateForm()) return;
        const btn = document.getElementById('orderBtn');
        const overlay = document.getElementById('overlay');
        const modal = document.getElementById('successModal');
        const num = document.getElementById('orderNumber');
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Traitement...';
        setTimeout(() => {
            num.textContent = 'SH' + Math.floor(Math.random() * 1e6).toString().padStart(6, '0');
            overlay.classList.add('show');
            modal.classList.add('show');
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-lock"></i> Passer la commande';
        }, 900);
    }
    </script>
</body>

</html>