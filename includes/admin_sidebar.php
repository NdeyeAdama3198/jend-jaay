<?php
/**
 * Sidebar verticale pour l'administration
 */
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!-- Sidebar verticale -->
<div class="admin-sidebar">
    <div class="sidebar-header">
        <h5 class="mb-0">
            <i class="bi bi-shield-check"></i> Administration
        </h5>
    </div>
    
    <nav class="sidebar-nav">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?php echo $current_page === 'index.php' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>admin/index.php">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo $current_page === 'approve_vendors.php' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>admin/approve_vendors.php">
                    <i class="bi bi-clock-history"></i> Vendeurs en attente
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo $current_page === 'manage_orders.php' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>admin/manage_orders.php">
                    <i class="bi bi-list-check"></i> Commandes
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo $current_page === 'view_carts.php' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>admin/view_carts.php">
                    <i class="bi bi-cart3"></i> Paniers
                </a>
            </li>
            <li class="nav-item">
                <hr class="sidebar-divider">
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo BASE_URL; ?>index.php" target="_blank">
                    <i class="bi bi-house"></i> Voir le site
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo BASE_URL; ?>auth/logout.php">
                    <i class="bi bi-box-arrow-right"></i> Déconnexion
                </a>
            </li>
        </ul>
    </nav>
</div>

<style>
/* Masquer la navbar principale sur les pages admin */
body.admin-page nav.navbar {
    display: none !important;
}

body.admin-page main.main-content {
    margin-top: 0 !important;
    padding-top: 0 !important;
}

/* Masquer le footer sur les pages admin pour éviter qu'il ne déforme la sidebar */
body.admin-page footer {
    display: none !important;
}

/* Sidebar verticale */
.admin-sidebar {
    position: fixed;
    left: 0;
    top: 0;
    height: 100vh;
    width: 250px;
    background: linear-gradient(180deg, #00853E 0%, #00A651 100%);
    color: white;
    z-index: 1000;
    box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
    overflow-y: auto;
}

.sidebar-header {
    padding: 1.5rem 1rem;
    background: rgba(0, 0, 0, 0.2);
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    text-align: center;
}

.sidebar-header h5 {
    color: white;
    font-weight: 700;
    font-size: 1.1rem;
}

.sidebar-nav {
    padding: 1rem 0;
}

.sidebar-nav .nav {
    list-style: none;
    padding: 0;
    margin: 0;
}

.sidebar-nav .nav-item {
    margin: 0.25rem 0;
}

.sidebar-nav .nav-link {
    color: rgba(255, 255, 255, 0.9);
    padding: 0.75rem 1.5rem;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    text-decoration: none;
    transition: all 0.3s ease;
    border-left: 3px solid transparent;
}

.sidebar-nav .nav-link:hover {
    background: rgba(255, 255, 255, 0.1);
    color: white;
    border-left-color: white;
}

.sidebar-nav .nav-link.active {
    background: rgba(255, 255, 255, 0.2);
    color: white;
    border-left-color: white;
    font-weight: 600;
}

.sidebar-nav .nav-link i {
    font-size: 1.1rem;
    width: 20px;
    text-align: center;
}

.sidebar-divider {
    margin: 0.5rem 1rem;
    border-color: rgba(255, 255, 255, 0.2);
}

/* Ajuster le contenu principal pour la sidebar */
.admin-content {
    margin-left: 250px;
    padding: 1.5rem;
    min-height: 100vh;
}

/* Responsive */
@media (max-width: 768px) {
    .admin-sidebar {
        transform: translateX(-100%);
        transition: transform 0.3s ease;
    }
    
    .admin-sidebar.show {
        transform: translateX(0);
    }
    
    .admin-content {
        margin-left: 0;
    }
    
    /* Bouton toggle pour mobile */
    .sidebar-toggle {
        position: fixed;
        top: 1rem;
        left: 1rem;
        z-index: 1001;
        background: #00853E;
        color: white;
        border: none;
        padding: 0.5rem;
        border-radius: 5px;
        cursor: pointer;
    }
}
</style>

<script>
// Ajouter la classe admin-page au body
document.body.classList.add('admin-page');

// Toggle sidebar sur mobile
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.querySelector('.admin-sidebar');
    const content = document.querySelector('.admin-content');
    
    // Créer le bouton toggle si on est sur mobile
    if (window.innerWidth <= 768) {
        const toggleBtn = document.createElement('button');
        toggleBtn.className = 'sidebar-toggle';
        toggleBtn.innerHTML = '<i class="bi bi-list"></i>';
        toggleBtn.onclick = function() {
            sidebar.classList.toggle('show');
        };
        document.body.insertBefore(toggleBtn, document.body.firstChild);
        
        // Fermer la sidebar en cliquant à l'extérieur
        document.addEventListener('click', function(e) {
            if (!sidebar.contains(e.target) && !toggleBtn.contains(e.target)) {
                sidebar.classList.remove('show');
            }
        });
    }
});
</script>
