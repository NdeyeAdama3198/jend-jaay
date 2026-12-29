<?php
/**
 * Script pour créer les images manquantes des produits
 */

$images_dir = __DIR__ . '/assets/images/products';

// Images manquantes à créer
$missing_images = [
    'tomate.jpg' => [220, 50, 50],      // Rouge
    'pomme.jpg' => [100, 150, 50],      // Vert
    'salade.jpg' => [50, 150, 80]       // Vert foncé
];

echo "<h2>Création des images manquantes</h2>";
echo "<ul>";

foreach ($missing_images as $image_name => $color_rgb) {
    $image_path = $images_dir . '/' . $image_name;
    
    if (file_exists($image_path)) {
        echo "<li>✓ " . htmlspecialchars($image_name) . " (existe déjà)</li>";
        continue;
    }
    
    // Créer une image placeholder simple
    $width = 400;
    $height = 300;
    
    $image = imagecreatetruecolor($width, $height);
    
    $color = imagecolorallocate($image, $color_rgb[0], $color_rgb[1], $color_rgb[2]);
    $white = imagecolorallocate($image, 255, 255, 255);
    $gray = imagecolorallocate($image, 200, 200, 200);
    
    // Remplir le fond
    imagefilledrectangle($image, 0, 0, $width, $height, $color);
    
    // Ajouter un pattern simple
    for ($i = 0; $i < 20; $i++) {
        $x = rand(0, $width);
        $y = rand(0, $height);
        $radius = rand(10, 50);
        imagefilledellipse($image, $x, $y, $radius, $radius, $gray);
    }
    
    // Ajouter le texte avec la police intégrée
    $text = ucfirst(pathinfo($image_name, PATHINFO_FILENAME));
    $font_size = 5;
    
    $text_width = strlen($text) * 9; // Aproximativement
    $x = ($width - $text_width) / 2;
    $y = ($height - 16) / 2;
    
    imagestring($image, $font_size, max(5, $x), max(5, $y), $text, $white);
    
    // Sauvegarder l'image
    if (imagejpeg($image, $image_path, 85)) {
        chmod($image_path, 0644);
        echo "<li>✓ " . htmlspecialchars($image_name) . " (créée)</li>";
    } else {
        echo "<li>✗ " . htmlspecialchars($image_name) . " (erreur de création)</li>";
    }
    
    imagedestroy($image);
}

echo "</ul>";
echo "<p><a href='update_product_images.php'>Mettre à jour les produits</a></p>";
?>
