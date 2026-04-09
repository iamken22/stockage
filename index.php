<?php
session_start();
$errors = ['login' => '', 'register' => ''];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MonStock — Gestion de Stock</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="page-wrapper">

  
    <div class="left-panel">
        <div class="left-inner">

            <div class="brand">
                <div class="brand-icon">
                    <svg width="22" height="22" viewBox="0 0 22 22" fill="none">
                        <rect x="1" y="1" width="8" height="8" rx="2" fill="white" opacity="0.9"/>
                        <rect x="13" y="1" width="8" height="8" rx="2" fill="white" opacity="0.6"/>
                        <rect x="1" y="13" width="8" height="8" rx="2" fill="white" opacity="0.6"/>
                        <rect x="13" y="13" width="8" height="8" rx="2" fill="white" opacity="0.9"/>
                    </svg>
                </div>
                <span class="brand-name">MonStock</span>
            </div>

            <div class="hero-text">
                <h1>Gérez votre<br><span class="accent">stock</span> avec<br>précision.</h1>
                <p class="tagline">Une plateforme centralisée pour suivre vos produits, ventes et inventaires en temps réel.</p>
            </div>

            <div class="stats-row">
                <div class="stat">
                    <span class="stat-number">100%</span>
                    <span class="stat-label">Temps réel</span>
                </div>
                <div class="stat-divider"></div>
                <div class="stat">
                    <span class="stat-number">Multi</span>
                    <span class="stat-label">Rôles & accès</span>
                </div>
                <div class="stat-divider"></div>
                <div class="stat">
                    <span class="stat-number">Stock</span>
                    <span class="stat-label">Par catégorie</span>
                </div>
            </div>

            <div class="features">
                <div class="feature-item">
                    <div class="feature-dot"></div>
                    <span>Suivi des ventes et détails par produit</span>
                </div>
                <div class="feature-item">
                    <div class="feature-dot"></div>
                    <span>Gestion des rôles : Admin, Vendeur, Superviseur</span>
                </div>
                <div class="feature-item">
                    <div class="feature-dot"></div>
                    <span>Catégorisation intelligente des stocks</span>
                </div>
                <div class="feature-item">
                    <div class="feature-dot"></div>
                    <span>Historique complet des transactions</span>
                </div>
            </div>

            <div class="left-footer">
                &copy; <?php echo date('Y'); ?> MonStock. Tous droits réservés.
            </div>
        </div>

        <div class="bg-circle bg-circle-1"></div>
        <div class="bg-circle bg-circle-2"></div>
        <div class="bg-circle bg-circle-3"></div>
    </div>

  
    <div class="right-panel">
        <div class="right-inner">
            <p class="form-welcome">Bienvenue sur MonStock</p>
            <?php
                require 'inter.php';
                $form       = isset($_GET['form']) && $_GET['form'] === 'register' ? 'register' : 'login';
                $result     = handleFormSubmission();
                $activeForm = $result['activeForm'] ?? $form;
                $errors     = $result['errors']     ?? $errors;
                $message    = $result['message']    ?? '';
                echo showForm($activeForm, $errors, $message);
            ?>
        </div>
    </div>

</div>

</body>
</html>