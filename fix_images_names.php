<?php
/**
 * Script de correction des noms d'images
 * Renomme les images pour qu'elles correspondent aux attentes de la BD
 */

$images_dir = __DIR__ . '/assets/images/products';
$results = [];

// Mapping des renommages à effectuer
$renaming_map = [
    'choux verts.jpg' => 'choux.jpg',
    'choux verts.png' => 'choux.png',
    'maïs.jpg' => 'mais.jpg',
    'maïs.png' => 'mais.png',
    'piment rouge.jpg' => 'piment.jpg',
    'piment rouge.png' => 'piment.png',
    'carottes.jpg' => 'carotte.jpg',
    'carottes.png' => 'carotte.png',
];

foreach ($renaming_map as $old_name => $new_name) {
    $old_path = $images_dir . '/' . $old_name;
    $new_path = $images_dir . '/' . $new_name;
    
    if (file_exists($old_path)) {
        if (rename($old_path, $new_path)) {
            $results[] = "✅ Renommé : $old_name → $new_name";
            chmod($new_path, 0644);
        } else {
            $results[] = "❌ Erreur : Impossible de renommer $old_name";
        }
    }
}

// Vider le cache
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Correction Noms Images - Jënd-Jaay</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #00853E 0%, #FFCD00 100%);
            min-height: 100vh;
            padding: 40px 0;
        }
        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        .card-header {
            background: linear-gradient(135deg, #00853E, #006B32);
            color: white;
            border-radius: 20px 20px 0 0 !important;
            padding: 30px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="card-header text-center">
                <i class="bi bi-check-circle-fill" style="font-size: 4rem;"></i>
                <h2 class="mt-3 mb-0">Correction des Noms d'Images</h2>
            </div>
            <div class="card-body p-4">
                <?php if (empty($results)): ?>
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i>
                        Aucun fichier à renommer. Toutes les images ont déjà les bons noms !
                    </div>
                <?php else: ?>
                    <div class="alert alert-success">
                        <h5><i class="bi bi-check-circle-fill"></i> Opérations Effectuées</h5>
                    </div>
                    <ul class="list-group">
                        <?php foreach ($results as $result): ?>
                        <li class="list-group-item"><?php echo $result; ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
                
                <hr class="my-4">
                
                <div class="text-center">
                    <a href="force_refresh.php" class="btn btn-primary btn-lg">
                        <i class="bi bi-arrow-clockwise"></i> Vider le Cache
                    </a>
                    <a href="index.php" class="btn btn-success btn-lg">
                        <i class="bi bi-house-fill"></i> Voir le Site
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
