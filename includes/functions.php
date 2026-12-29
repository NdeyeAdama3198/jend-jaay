<?php
/**
 * Fonctions utilitaires globales
 */

/**
 * Vérifie si l'utilisateur est connecté
 * @return bool
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Vérifie si l'utilisateur a un rôle spécifique
 * @param string $role
 * @return bool
 */
function hasRole($role) {
    return isset($_SESSION['role']) && $_SESSION['role'] === $role;
}

/**
 * Redirige vers une page
 * @param string $url
 */
function redirect($url) {
    header("Location: " . $url);
    exit();
}

/**
 * Protège une page (nécessite une connexion)
 * @param string|null $required_role
 */
function requireLogin($required_role = null) {
    if (!isLoggedIn()) {
        $_SESSION['error'] = "Vous devez être connecté pour accéder à cette page.";
        redirect(BASE_URL . 'auth/login.php');
    }
    
    if ($required_role && !hasRole($required_role)) {
        $_SESSION['error'] = "Vous n'avez pas les permissions nécessaires.";
        redirect(BASE_URL . 'index.php');
    }
}

/**
 * Nettoie et sécurise une chaîne
 * @param string $data
 * @return string
 */
function cleanInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * Valide un email
 * @param string $email
 * @return bool
 */
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Valide un mot de passe
 * @param string $password
 * @return bool
 */
function validatePassword($password) {
    // Au moins 8 caractères, 1 majuscule, 1 minuscule, 1 chiffre
    return strlen($password) >= 8 
           && preg_match('/[A-Z]/', $password)
           && preg_match('/[a-z]/', $password)
           && preg_match('/[0-9]/', $password);
}

/**
 * Génère un token CSRF
 * @return string
 */
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Vérifie un token CSRF
 * @param string $token
 * @return bool
 */
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Affiche un message flash
 * @param string $type (success, error, warning, info)
 * @return string
 */
function displayFlashMessage() {
    $types = ['success', 'error', 'warning', 'info'];
    $html = '';
    
    foreach ($types as $type) {
        if (isset($_SESSION[$type])) {
            $alert_class = 'alert-' . ($type === 'error' ? 'danger' : $type);
            $html .= '<div class="alert ' . $alert_class . ' alert-dismissible fade show" role="alert">';
            $html .= htmlspecialchars($_SESSION[$type]);
            $html .= '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
            $html .= '</div>';
            unset($_SESSION[$type]);
        }
    }
    
    return $html;
}

/**
 * Formate un prix en Franc CFA
 * @param float $price
 * @return string
 */
function formatPrice($price) {
    return number_format($price, 0, ',', ' ') . ' FCFA';
}

/**
 * Formate une date
 * @param string $date
 * @return string
 */
function formatDate($date) {
    return date('d/m/Y à H:i', strtotime($date));
}

/**
 * Upload d'un fichier image
 * @param array $file
 * @param string $destination_folder
 * @return string|false Nom du fichier ou false
 */
function uploadImage($file, $destination_folder) {
    // Vérifier si un fichier a été uploadé
    if (!isset($file['tmp_name']) || empty($file['tmp_name'])) {
        return false;
    }
    
    // Vérifier les erreurs
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return false;
    }
    
    // Vérifier la taille
    if ($file['size'] > MAX_FILE_SIZE) {
        return false;
    }
    
    // Vérifier le type MIME
    $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime_type = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    if (!in_array($mime_type, $allowed_types)) {
        return false;
    }
    
    // Générer un nom unique
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid('img_', true) . '.' . $extension;
    
    // Chemin de destination
    $destination = UPLOAD_PATH . $destination_folder . '/' . $filename;
    
    // Déplacer le fichier
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return $filename;
    }
    
    return false;
}

/**
 * Génère le badge de statut
 * @param string $status
 * @return string
 */
function getStatusBadge($status) {
    $badges = [
        'pending' => '<span class="badge bg-warning text-dark">En attente</span>',
        'approved' => '<span class="badge bg-success">Approuvé</span>',
        'rejected' => '<span class="badge bg-danger">Rejeté</span>',
        'confirmed' => '<span class="badge bg-info">Confirmée</span>',
        'shipped' => '<span class="badge bg-primary">Expédiée</span>',
        'delivered' => '<span class="badge bg-success">Livrée</span>',
        'cancelled' => '<span class="badge bg-danger">Annulée</span>',
        'completed' => '<span class="badge bg-success">Complété</span>',
        'failed' => '<span class="badge bg-danger">Échoué</span>'
    ];
    
    return $badges[$status] ?? '<span class="badge bg-secondary">' . htmlspecialchars($status) . '</span>';
}

/**
 * Tronque un texte
 * @param string $text
 * @param int $length
 * @return string
 */
function truncate($text, $length = 100) {
    if (strlen($text) > $length) {
        return substr($text, 0, $length) . '...';
    }
    return $text;
}

/**
 * Pagination
 * @param int $total_items
 * @param int $items_per_page
 * @param int $current_page
 * @param string $url
 * @return string
 */
function paginate($total_items, $items_per_page, $current_page, $url) {
    $total_pages = ceil($total_items / $items_per_page);
    
    if ($total_pages <= 1) {
        return '';
    }
    
    $html = '<nav aria-label="Pagination"><ul class="pagination justify-content-center">';
    
    // Bouton précédent
    if ($current_page > 1) {
        $html .= '<li class="page-item"><a class="page-link" href="' . $url . '?page=' . ($current_page - 1) . '">Précédent</a></li>';
    } else {
        $html .= '<li class="page-item disabled"><span class="page-link">Précédent</span></li>';
    }
    
    // Numéros de page
    for ($i = 1; $i <= $total_pages; $i++) {
        if ($i == $current_page) {
            $html .= '<li class="page-item active"><span class="page-link">' . $i . '</span></li>';
        } else {
            $html .= '<li class="page-item"><a class="page-link" href="' . $url . '?page=' . $i . '">' . $i . '</a></li>';
        }
    }
    
    // Bouton suivant
    if ($current_page < $total_pages) {
        $html .= '<li class="page-item"><a class="page-link" href="' . $url . '?page=' . ($current_page + 1) . '">Suivant</a></li>';
    } else {
        $html .= '<li class="page-item disabled"><span class="page-link">Suivant</span></li>';
    }
    
    $html .= '</ul></nav>';
    
    return $html;
}




