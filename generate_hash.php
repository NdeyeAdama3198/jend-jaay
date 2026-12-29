<?php
// Générer le hash du mot de passe Admin123!
$password = 'Admin123!';
$hash = password_hash($password, PASSWORD_BCRYPT);

echo "Mot de passe : $password\n";
echo "Hash : $hash\n";
echo "\n";
echo "Commande SQL :\n";
echo "UPDATE users SET password = '$hash' WHERE email = 'admin@marche.local';\n";
