<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - SneakHub</title>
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
            --success-color: #4CAF50;
            --error-color: #e74c3c;
            --whatsapp-color: #25D366;
            --whatsapp-dark: #1DA851;
            --shadow-light: 0 2px 20px rgba(0, 0, 0, 0.08);
            --shadow-medium: 0 8px 30px rgba(0, 0, 0, 0.12);
            --shadow-heavy: 0 20px 60px rgba(0, 0, 0, 0.15);
            --whatsapp-shadow: 0 8px 30px rgba(37, 211, 102, 0.3);
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: var(--off-white);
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
            width: 100%;
            z-index: 1000;
            transition: all 0.3s ease;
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
            transition: all 0.3s ease;
            position: relative;
            font-size: 0.95rem;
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
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }

        .nav-menu a:hover::after {
            width: 100%;
        }

        .nav-menu a.active {
            color: var(--primary-black);
        }

        .nav-menu a.active::after {
            width: 100%;
        }

        .header-actions {
            display: flex;
            gap: 0.5rem;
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
            transition: all 0.3s ease;
            border: 1px solid var(--medium-gray);
        }

        .header-icon:hover {
            background: var(--primary-black);
            color: var(--pure-white);
            transform: translateY(-2px);
            box-shadow: var(--shadow-medium);
        }

        /* WhatsApp Floating Button */
        .whatsapp-floating {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 70px;
            height: 70px;
            background: var(--whatsapp-color);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            font-size: 1.8rem;
            z-index: 1000;
            transition: all 0.3s ease;
            box-shadow: var(--whatsapp-shadow);
            animation: whatsappPulse 2s infinite;
        }

        .whatsapp-floating:hover {
            background: var(--whatsapp-dark);
            transform: scale(1.1);
            box-shadow: 0 12px 40px rgba(37, 211, 102, 0.4);
        }

        .whatsapp-floating::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            border: 2px solid var(--whatsapp-color);
            border-radius: 50%;
            animation: whatsappRipple 2s infinite;
        }

        @keyframes whatsappPulse {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }
        }

        @keyframes whatsappRipple {
            0% {
                transform: scale(1);
                opacity: 1;
            }

            100% {
                transform: scale(1.4);
                opacity: 0;
            }
        }

        /* Hero Section */
        .hero-section {
            margin-top: 90px;
            padding: 4rem 0;
            background: var(--pure-white);
            text-align: center;
            position: relative;
        }

        .hero-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .hero-title {
            font-size: 3rem;
            font-weight: 800;
            color: var(--primary-black);
            margin-bottom: 1rem;
            letter-spacing: -2px;
        }

        .hero-subtitle {
            font-size: 1.2rem;
            color: var(--dark-gray);
            margin-bottom: 2rem;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        /* WhatsApp CTA in Hero */
        .whatsapp-hero-cta {
            background: var(--whatsapp-color);
            color: white;
            padding: 1.2rem 2.5rem;
            border: none;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.8rem;
            transition: all 0.3s ease;
            box-shadow: var(--whatsapp-shadow);
            margin-top: 1rem;
        }

        .whatsapp-hero-cta:hover {
            background: var(--whatsapp-dark);
            transform: translateY(-3px);
            box-shadow: 0 12px 40px rgba(37, 211, 102, 0.4);
        }

        .whatsapp-hero-cta i {
            font-size: 1.3rem;
        }

        /* Contact Section */
        .contact-section {
            padding: 4rem 0;
        }

        .contact-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .contact-layout {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            margin-bottom: 6rem;
        }

        /* Contact Form */
        .contact-form-section {
            background: var(--pure-white);
            border-radius: 20px;
            padding: 3rem;
            box-shadow: var(--shadow-light);
            border: 1px solid var(--medium-gray);
        }

        .form-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary-black);
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .form-icon {
            background: var(--primary-black);
            color: var(--pure-white);
            width: 45px;
            height: 45px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            font-weight: 600;
            color: var(--primary-black);
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
        }

        .form-input {
            width: 100%;
            padding: 1rem;
            border: 2px solid var(--medium-gray);
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: var(--pure-white);
            color: var(--primary-black);
        }

        .form-input:focus {
            outline: none;
            border-color: var(--primary-black);
            box-shadow: 0 0 0 3px rgba(26, 26, 26, 0.1);
        }

        .form-textarea {
            min-height: 120px;
            resize: vertical;
        }

        .form-select {
            width: 100%;
            padding: 1rem;
            border: 2px solid var(--medium-gray);
            border-radius: 12px;
            font-size: 1rem;
            background: var(--pure-white);
            color: var(--primary-black);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .form-select:focus {
            outline: none;
            border-color: var(--primary-black);
            box-shadow: 0 0 0 3px rgba(26, 26, 26, 0.1);
        }

        .submit-btn {
            width: 100%;
            background: var(--primary-black);
            color: var(--pure-white);
            padding: 1.2rem 2rem;
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.7rem;
        }

        .submit-btn:hover {
            background: var(--soft-black);
            transform: translateY(-2px);
            box-shadow: var(--shadow-medium);
        }

        /* Contact Info */
        .contact-info-section {
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }

        .info-card {
            background: var(--pure-white);
            border-radius: 20px;
            padding: 2rem;
            box-shadow: var(--shadow-light);
            border: 1px solid var(--medium-gray);
            transition: all 0.3s ease;
        }

        .info-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-medium);
        }

        .info-card.whatsapp-card {
            background: linear-gradient(135deg, var(--whatsapp-color), var(--whatsapp-dark));
            color: white;
            border: none;
            position: relative;
            overflow: hidden;
        }

        .info-card.whatsapp-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
            animation: shimmer 3s infinite;
        }

        @keyframes shimmer {

            0%,
            100% {
                opacity: 0.3;
            }

            50% {
                opacity: 0.6;
            }
        }

        .info-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .info-icon {
            background: var(--primary-black);
            color: var(--pure-white);
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }

        .whatsapp-card .info-icon {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            backdrop-filter: blur(10px);
        }

        .info-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--primary-black);
        }

        .whatsapp-card .info-title {
            color: white;
        }

        .info-content {
            color: var(--dark-gray);
            line-height: 1.6;
            position: relative;
            z-index: 2;
        }

        .whatsapp-card .info-content {
            color: rgba(255, 255, 255, 0.9);
        }

        .info-content a {
            color: var(--primary-black);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .whatsapp-card .info-content a {
            color: white;
            font-weight: 700;
            text-decoration: underline;
        }

        .info-content a:hover {
            text-decoration: underline;
        }

        .whatsapp-btn {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            padding: 0.8rem 1.5rem;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50px;
            text-decoration: none;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin-top: 1rem;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .whatsapp-btn:hover {
            background: white;
            color: var(--whatsapp-color);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 255, 255, 0.3);
        }

        /* Why Choose Us Section */
        .why-choose-section {
            padding: 6rem 0;
            background: var(--pure-white);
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
            max-width: 600px;
            margin: 0 auto;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .feature-card {
            background: var(--light-gray);
            border-radius: 20px;
            padding: 2.5rem;
            text-align: center;
            transition: all 0.3s ease;
            border: 1px solid var(--medium-gray);
        }

        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-medium);
            background: var(--pure-white);
        }

        .feature-icon {
            background: var(--primary-black);
            color: var(--pure-white);
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin: 0 auto 1.5rem auto;
            transition: all 0.3s ease;
        }

        .feature-card:hover .feature-icon {
            transform: scale(1.1);
        }

        .feature-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--primary-black);
            margin-bottom: 1rem;
        }

        .feature-description {
            color: var(--dark-gray);
            line-height: 1.6;
        }

        .feature-highlight {
            color: var(--primary-black);
            font-weight: 600;
        }

        /* Payment Methods */
        .payment-methods {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-top: 1rem;
        }

        .payment-icon {
            font-size: 1.5rem;
            color: var(--primary-black);
        }

        /* Success Message */
        .success-message {
            position: fixed;
            top: 100px;
            right: 2rem;
            background: var(--success-color);
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 12px;
            box-shadow: var(--shadow-medium);
            transform: translateX(100%);
            transition: transform 0.3s ease;
            z-index: 1001;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .success-message.show {
            transform: translateX(0);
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

        /* Animations */
        .reveal {
            opacity: 0;
            transform: translateY(40px);
            transition: all 0.6s ease;
        }

        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .contact-layout {
                grid-template-columns: 1fr;
                gap: 3rem;
            }

            .features-grid {
                grid-template-columns: repeat(2, 1fr);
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

            .contact-form-section {
                padding: 2rem;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }

            .section-title {
                font-size: 2rem;
            }

            .whatsapp-floating {
                width: 60px;
                height: 60px;
                bottom: 20px;
                right: 20px;
                font-size: 1.5rem;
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

        @media (max-width: 480px) {
            .hero-title {
                font-size: 2rem;
            }

            .contact-container {
                padding: 0 1rem;
            }

            .contact-form-section {
                padding: 1.5rem;
            }

            .info-card {
                padding: 1.5rem;
            }

            .feature-card {
                padding: 2rem;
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

        /* Loading animation */
        .loading {
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }
    </style>
</head>

<body>
    <!-- WhatsApp Floating Button -->
    <a href="https://wa.me/41786405091?text=Bonjour%20SneakHub%2C%20j'ai%20une%20question%20concernant%20vos%20produits."
        class="whatsapp-floating" target="_blank" title="Contactez-nous sur WhatsApp"
        aria-label="Contacter sur WhatsApp">
        <i class="fab fa-whatsapp"></i>
    </a>

    <!-- Header -->
    <header class="modern-header">
        <div class="header-container">
            <a href="index.php" class="logo" aria-label="Accueil SneakHub">SneakSpot</a>
            <nav aria-label="Navigation principale">
                <ul class="nav-menu">
                    <li><a href="index.php">Accueil</a></li>
                    <li><a href="index.php">Sneakers</a></li>
                    <li><a href="contact.php" class="active">Contact</a></li>
                </ul>
            </nav>
            <div class="header-actions">
                <a href="#" class="header-icon" title="Mon compte" aria-label="Mon compte">
                    <i class="fas fa-user" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-container">
            <div class="reveal">
                <h1 class="hero-title">Contactez-nous</h1>
                <p class="hero-subtitle">
                    Une question, une demande ou besoin d'aide ? Notre équipe est là pour vous accompagner
                    dans votre expérience sneakers.
                </p>
                <a href="https://wa.me/41786405091?text=Bonjour%20SneakHub%2C%20j'aimerais%20avoir%20plus%20d'informations%20sur%20vos%20produits."
                    class="whatsapp-hero-cta" target="_blank">
                    <i class="fab fa-whatsapp"></i>
                    Contact direct WhatsApp
                </a>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact-section">
        <div class="contact-container">
            <div class="contact-layout">
                <!-- Contact Form -->
                <div class="contact-form-section reveal">
                    <h2 class="form-title">
                        <span class="form-icon">
                            <i class="fas fa-envelope"></i>
                        </span>
                        Envoyez-nous un message
                    </h2>

                    <form id="contactForm">
                        <div class="form-group">
                            <label class="form-label" for="name">Nom complet</label>
                            <input type="text" id="name" name="name" class="form-input" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="email">Email</label>
                            <input type="email" id="email" name="email" class="form-input" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="phone">Téléphone</label>
                            <input type="tel" id="phone" name="phone" class="form-input">
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="subject">Sujet</label>
                            <select id="subject" name="subject" class="form-select" required>
                                <option value="">Choisir un sujet</option>
                                <option value="question">Question produit</option>
                                <option value="commande">Suivi de commande</option>
                                <option value="retour">Retour/Échange</option>
                                <option value="sav">Service après-vente</option>
                                <option value="autre">Autre</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="message">Message</label>
                            <textarea id="message" name="message" class="form-input form-textarea" required
                                placeholder="Décrivez votre demande en détail..."></textarea>
                        </div>

                        <button type="submit" class="submit-btn" id="submitBtn">
                            <i class="fas fa-paper-plane"></i>
                            Envoyer le message
                        </button>
                    </form>
                </div>

                <!-- Contact Info -->
                <div class="contact-info-section">
                    <!-- WhatsApp Card - Mise en évidence -->
                    <div class="info-card whatsapp-card reveal">
                        <div class="info-header">
                            <div class="info-icon">
                                <i class="fab fa-whatsapp"></i>
                            </div>
                            <h3 class="info-title">Contact WhatsApp - Prioritaire</h3>
                        </div>
                        <div class="info-content">
                            <p><strong>Réponse immédiate garantie !</strong></p>
                            <p>Pour une assistance rapide et personnalisée, contactez-nous directement sur WhatsApp.</p>
                            <p><strong>Numéro:</strong> <a href="https://wa.me/41786405091">+41 78 640 50 91</a></p>
                            <a href="https://wa.me/41786405091?text=Bonjour%20SneakHub%2C%20j'ai%20besoin%20d'aide."
                                class="whatsapp-btn" target="_blank">
                                <i class="fab fa-whatsapp"></i>
                                Ouvrir WhatsApp
                            </a>
                        </div>
                    </div>

                    <div class="info-card reveal">
                        <div class="info-header">
                            <div class="info-icon">
                                <i class="fas fa-phone"></i>
                            </div>
                            <h3 class="info-title">Service Client</h3>
                        </div>
                        <div class="info-content">
                            <p>Disponibles pour répondre à toutes vos questions.</p>
                            <p><strong>Téléphone:</strong> <a href="tel:+41223456789">+41 22 732 0 732</a></p>
                            <p><strong>Email:</strong> <a href="mailto:contact@sneakhub.ch">contact@sneakhub.ch</a></p>
                        </div>
                    </div>

                    <div class="info-card reveal">
                        <div class="info-header">
                            <div class="info-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <h3 class="info-title">Notre Adresse</h3>
                        </div>
                        <div class="info-content">
                            <p><strong>SneakSpot Genève</strong></p>
                            <p>Rue de Monthoux 58<br>1201 Genève, Suisse</p>
                            <p><strong>Horaires:</strong><br>
                                Lun - Sam : 10h - 19h<br>
                                Dimanche : Fermé</p>
                        </div>
                    </div>

                    <div class="info-card reveal">
                        <div class="info-header">
                            <div class="info-icon">
                                <i class="fas fa-shipping-fast"></i>
                            </div>
                            <h3 class="info-title">Livraison & Retours</h3>
                        </div>
                        <div class="info-content">
                            <p><strong>Livraison gratuite</strong> dans tout Genève</p>
                            <p><strong>Livraison express</strong> disponible</p>
                            <p><strong>Retours gratuits</strong> sous 30 jours</p>
                            <p><strong>Remboursement</strong> en moins de 10 minutes</p>
                        </div>
                    </div>

                    <div class="info-card reveal">
                        <div class="info-header">
                            <div class="info-icon">
                                <i class="fas fa-credit-card"></i>
                            </div>
                            <h3 class="info-title">Paiements Sécurisés</h3>
                        </div>
                        <div class="info-content">
                            <p>Nous acceptons plusieurs moyens de paiement :</p>
                            <div class="payment-methods">
                                <i class="fab fa-cc-visa payment-icon" title="Visa"></i>
                                <i class="fab fa-cc-mastercard payment-icon" title="Mastercard"></i>
                                <i class="fab fa-paypal payment-icon" title="PayPal"></i>
                                <i class="fas fa-mobile-alt payment-icon" title="Twint"></i>
                                <i class="fas fa-money-bill payment-icon" title="Cash"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us Section -->
    <section class="why-choose-section">
        <div class="contact-container">
            <div class="section-header reveal">
                <h2 class="section-title">Pourquoi nous choisir ?</h2>
                <p class="section-subtitle">
                    La qualité est notre priorité absolue. Nous mettons un point d'honneur
                    à satisfaire pleinement nos clients.
                </p>
            </div>

            <div class="features-grid">
                <div class="feature-card reveal">
                    <div class="feature-icon">
                        <i class="fas fa-award"></i>
                    </div>
                    <h3 class="feature-title">Qualité Premium</h3>
                    <p class="feature-description">
                        La qualité est notre priorité absolue. Nous assurons l'excellence de nos chaussures
                        et mettons un point d'honneur à <span class="feature-highlight">satisfaire pleinement nos
                            clients</span>.
                    </p>
                </div>

                <div class="feature-card reveal">
                    <div class="feature-icon">
                        <i class="fas fa-truck"></i>
                    </div>
                    <h3 class="feature-title">Livraison Optimisée</h3>
                    <p class="feature-description">
                        Nous offrons la <span class="feature-highlight">livraison gratuite dans tout Genève</span>.
                        Pour les autres régions, des frais d'envoi sont appliqués avec
                        des options de livraison express.
                    </p>
                </div>

                <div class="feature-card reveal">
                    <div class="feature-icon">
                        <i class="fab fa-whatsapp"></i>
                    </div>
                    <h3 class="feature-title">Support WhatsApp 24/7</h3>
                    <p class="feature-description">
                        <span class="feature-highlight">Contact direct sur WhatsApp</span> pour une réponse immédiate.
                        Notre équipe vous accompagne personnellement via
                        <span class="feature-highlight">+41 78 640 50 91</span>.
                    </p>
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

    <!-- Success Message -->
    <div class="success-message" id="successMessage">
        <i class="fas fa-check-circle"></i>
        Message envoyé avec succès !
    </div>

    <script>
        // Form submission
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const submitBtn = document.getElementById('submitBtn');
            const successMessage = document.getElementById('successMessage');

            // Show loading
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner loading"></i> Envoi en cours...';

            // Simulate sending
            setTimeout(() => {
                // Show success message
                successMessage.classList.add('show');

                // Reset form
                this.reset();

                // Reset button
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Envoyer le message';

                // Hide success message after 3 seconds
                setTimeout(() => {
                    successMessage.classList.remove('show');
                }, 3000);
            }, 1500);
        });

        // Header scroll effect
        function headerScrollEffect() {
            const header = document.querySelector('.modern-header');

            window.addEventListener('scroll', () => {
                if (window.scrollY > 50) {
                    header.style.background = 'rgba(255, 255, 255, 0.98)';
                    header.style.boxShadow = '0 2px 20px rgba(0, 0, 0, 0.1)';
                } else {
                    header.style.background = 'rgba(255, 255, 255, 0.95)';
                    header.style.boxShadow = 'none';
                }
            });
        }

        // Animation de révélation au scroll
        function revealOnScroll() {
            const reveals = document.querySelectorAll('.reveal');

            reveals.forEach(reveal => {
                const windowHeight = window.innerHeight;
                const revealTop = reveal.getBoundingClientRect().top;
                const revealPoint = 100;

                if (revealTop < windowHeight - revealPoint) {
                    reveal.classList.add('active');
                }
            });
        }

        // WhatsApp floating button interactions
        function setupWhatsAppButton() {
            const whatsappBtn = document.querySelector('.whatsapp-floating');

            // Add click analytics
            whatsappBtn.addEventListener('click', function() {
                console.log('WhatsApp contact initiated');

                // Show temporary feedback
                this.style.transform = 'scale(0.9)';
                setTimeout(() => {
                    this.style.transform = 'scale(1)';
                }, 150);
            });

            // Pause animation on hover
            whatsappBtn.addEventListener('mouseenter', function() {
                this.style.animationPlayState = 'paused';
            });

            whatsappBtn.addEventListener('mouseleave', function() {
                this.style.animationPlayState = 'running';
            });
        }

        // Enhanced form validation
        function setupFormValidation() {
            const inputs = document.querySelectorAll('.form-input, .form-select');

            inputs.forEach(input => {
                input.addEventListener('blur', function() {
                    if (this.hasAttribute('required') && !this.value.trim()) {
                        this.style.borderColor = 'var(--error-color)';
                    } else {
                        this.style.borderColor = 'var(--medium-gray)';
                    }
                });

                input.addEventListener('input', function() {
                    if (this.value.trim()) {
                        this.style.borderColor = 'var(--medium-gray)';
                    }
                });
            });

            // Email validation
            const emailInput = document.getElementById('email');
            emailInput.addEventListener('blur', function() {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (this.value && !emailRegex.test(this.value)) {
                    this.style.borderColor = 'var(--error-color)';
                } else if (this.value) {
                    this.style.borderColor = 'var(--success-color)';
                }
            });
        }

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

        // Phone number formatting
        function setupPhoneFormatting() {
            const phoneInput = document.getElementById('phone');
            phoneInput.addEventListener('input', function() {
                // Allow only numbers, spaces, +, -, (, )
                this.value = this.value.replace(/[^\d\s+\-()]/g, '');
            });
        }

        // WhatsApp promotional notifications
        function setupWhatsAppPromo() {
            // Show WhatsApp promo after 30 seconds if no interaction
            setTimeout(() => {
                if (!localStorage.getItem('whatsapp_promo_shown')) {
                    showWhatsAppNotification();
                    localStorage.setItem('whatsapp_promo_shown', 'true');
                }
            }, 30000);
        }

        function showWhatsAppNotification() {
            const notification = document.createElement('div');
            notification.style.cssText = `
            position: fixed;
            bottom: 120px;
            right: 30px;
            background: var(--whatsapp-color);
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 12px;
            box-shadow: var(--whatsapp-shadow);
            z-index: 999;
            max-width: 280px;
            animation: slideInRight 0.5s ease;
            cursor: pointer;
        `;

            notification.innerHTML = `
            <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem;">
                <i class="fab fa-whatsapp" style="font-size: 1.2rem;"></i>
                <strong>Contact rapide !</strong>
                <button onclick="this.parentElement.parentElement.remove()" 
                        style="margin-left: auto; background: none; border: none; color: white; font-size: 1.2rem; cursor: pointer;">×</button>
            </div>
            <p style="margin: 0; font-size: 0.9rem; opacity: 0.9;">
                Besoin d'aide ? Contactez-nous directement sur WhatsApp pour une réponse immédiate !
            </p>
        `;

            notification.addEventListener('click', function(e) {
                if (e.target.tagName !== 'BUTTON') {
                    window.open(
                        'https://wa.me/41786405091?text=Bonjour%20SneakHub%2C%20j\'ai%20vu%20votre%20notification%20et%20j\'aimerais%20avoir%20des%20informations.',
                        '_blank');
                    this.remove();
                }
            });

            document.body.appendChild(notification);

            // Auto remove after 10 seconds
            setTimeout(() => {
                if (notification.parentElement) {
                    notification.remove();
                }
            }, 10000);
        }

        // Copy contact info to clipboard
        function setupCopyToClipboard() {
            const contactInfos = document.querySelectorAll(
                '.info-content a[href^="tel:"], .info-content a[href^="mailto:"], .info-content a[href^="https://wa.me/"]'
            );

            contactInfos.forEach(info => {
                info.addEventListener('dblclick', function(e) {
                    e.preventDefault();

                    const text = this.textContent.trim();
                    navigator.clipboard.writeText(text).then(() => {
                        // Show feedback
                        const originalText = this.textContent;
                        this.textContent = 'Copié !';
                        this.style.color = 'var(--success-color)';

                        setTimeout(() => {
                            this.textContent = originalText;
                            this.style.color = '';
                        }, 1000);
                    });
                });
            });
        }

        // WhatsApp button click tracking
        function trackWhatsAppClicks() {
            const whatsappLinks = document.querySelectorAll('a[href*="wa.me"]');

            whatsappLinks.forEach(link => {
                link.addEventListener('click', function() {
                    console.log('WhatsApp link clicked:', this.href);

                    // Add visual feedback
                    this.style.transform = 'scale(0.95)';
                    setTimeout(() => {
                        this.style.transform = 'scale(1)';
                    }, 200);
                });
            });
        }

        // Auto-resize textarea
        function setupAutoResize() {
            const textarea = document.getElementById('message');

            textarea.addEventListener('input', function() {
                this.style.height = 'auto';
                this.style.height = this.scrollHeight + 'px';
            });
        }

        // Form progress indicator
        function setupFormProgress() {
            const form = document.getElementById('contactForm');
            const requiredInputs = form.querySelectorAll('[required]');
            const submitBtn = document.getElementById('submitBtn');

            function updateProgress() {
                let filledCount = 0;

                requiredInputs.forEach(input => {
                    if (input.value.trim()) {
                        filledCount++;
                    }
                });

                const progress = (filledCount / requiredInputs.length) * 100;

                // Update button appearance based on progress
                if (progress === 100) {
                    submitBtn.style.background = 'var(--success-color)';
                    submitBtn.innerHTML = '<i class="fas fa-check"></i> Prêt à envoyer';
                } else {
                    submitBtn.style.background = 'var(--primary-black)';
                    submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Envoyer le message';
                }
            }

            requiredInputs.forEach(input => {
                input.addEventListener('input', updateProgress);
                input.addEventListener('blur', updateProgress);
            });
        }

        // Add CSS animation for notification
        const style = document.createElement('style');
        style.textContent = `
        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
    `;
        document.head.appendChild(style);

        // Initialize everything
        document.addEventListener('DOMContentLoaded', function() {
            headerScrollEffect();
            revealOnScroll();
            setupWhatsAppButton();
            setupFormValidation();
            setupPhoneFormatting();
            setupWhatsAppPromo();
            setupCopyToClipboard();
            trackWhatsAppClicks();
            setupAutoResize();
            setupFormProgress();
            setTimeout(animateFooter, 500);

            // Initial reveal check
            setTimeout(() => {
                revealOnScroll();
            }, 100);
        });

        // Optimized scroll listener
        let ticking = false;

        function requestTick() {
            if (!ticking) {
                requestAnimationFrame(() => {
                    revealOnScroll();
                    animateFooter();
                    ticking = false;
                });
                ticking = true;
            }
        }

        window.addEventListener('scroll', requestTick);

        // Add enhanced hover effects
        document.querySelectorAll('.feature-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-12px) scale(1.02)';
            });

            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1)';
            });
        });

        // Log for debugging
        console.log('📞 Contact page loaded successfully!');
        console.log('💬 WhatsApp: +41 78 640 50 91');
        console.log('💡 Double-clic sur email/téléphone pour copier');
    </script>
</body>

</html>