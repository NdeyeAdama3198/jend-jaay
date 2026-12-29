<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="Content-Language" content="fr">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Jënd-Jaay - Plateforme sénégalaise de vente en ligne 🇸🇳">
    <meta name="author" content="Jënd-Jaay">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>Jënd-Jaay</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <!-- Google Fonts - Poppins (Support complet des accents) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Custom CSS - Version 3.0 Moderne -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css?v=3.0.<?php echo time(); ?>">
    
    <!-- Ultra-Modern CSS 2026 - Dernière Génération -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/ultra-modern.css?v=3.0.<?php echo time(); ?>">
    
    <!-- Désactivation des animations pour affichage correct des images -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/no-animations.css?v=3.0.<?php echo time(); ?>">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?php echo BASE_URL; ?>assets/images/favicon.ico">
</head>
<body<?php echo (strpos($_SERVER['PHP_SELF'], '/admin/') !== false) ? ' class="admin-page"' : ''; ?>>
    <?php if (strpos($_SERVER['PHP_SELF'], '/admin/') === false): ?>
        <?php include __DIR__ . '/navbar.php'; ?>
    <?php endif; ?>
    
    <main class="main-content">




