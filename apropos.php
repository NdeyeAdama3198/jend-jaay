<?php
/**
 * Page À Propos - Jënd-Jaay
 */
require_once __DIR__ . '/config/config.php';

$page_title = "À Propos de Jënd-Jaay";
include __DIR__ . '/includes/header.php';
?>

<style>
/* === HERO SECTION À PROPOS === */
.about-hero {
    background: linear-gradient(135deg, #00853E 0%, #00A651 100%);
    padding: 0;
    position: relative;
    overflow: hidden;
}

.about-hero-title {
    background: linear-gradient(135deg, #FF8C00 0%, #FFA500 100%);
    padding: 40px 0;
    margin: 0;
    box-shadow: 0 5px 20px rgba(0,0,0,0.2);
}

.about-hero-title h1 {
    color: white;
    font-size: 3rem;
    font-weight: 900;
    margin: 0;
    text-shadow: 3px 3px 10px rgba(0,0,0,0.3);
}

.about-hero-subtitle {
    padding: 30px 0;
    color: white;
    font-size: 1.3rem;
    font-weight: 500;
}

/* === SECTION PRINCIPALE === */
.main-description {
    background: white;
    border-radius: 30px;
    padding: 50px;
    margin: -50px auto 50px;
    box-shadow: 0 15px 50px rgba(0,0,0,0.1);
    position: relative;
    z-index: 10;
}

.main-description h2 {
    color: #00853E;
    font-size: 2.5rem;
    font-weight: 800;
    margin-bottom: 30px;
}

.main-description p {
    font-size: 1.1rem;
    line-height: 1.8;
    color: #333;
}

/* === BADGES 100% === */
.badges-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 30px;
    margin: 50px 0;
}

.badge-100 {
    background: linear-gradient(135deg, #FF8C00 0%, #FFA500 100%);
    border-radius: 20px;
    padding: 40px 20px;
    text-align: center;
    box-shadow: 0 10px 30px rgba(255, 140, 0, 0.3);
    transition: all 0.3s ease;
}

.badge-100:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 40px rgba(255, 140, 0, 0.5);
}

.badge-100 h3 {
    color: white;
    font-size: 3rem;
    font-weight: 900;
    margin: 0 0 15px 0;
}

.badge-100 p {
    color: white;
    font-size: 1.3rem;
    font-weight: 600;
    margin: 0;
}

/* === VALEURS === */
.values-container {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 40px;
    margin: 60px 0;
    max-width: 1200px;
    margin-left: auto;
    margin-right: auto;
}

.value-card {
    background: white;
    border: 3px solid #00853E;
    border-radius: 25px;
    padding: 40px 30px;
    text-align: center;
    transition: all 0.3s ease;
}

.value-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 40px rgba(0, 133, 62, 0.2);
}

.value-icon {
    font-size: 4rem;
    margin-bottom: 20px;
    animation: bounce 2s ease-in-out infinite;
}

.value-card h3 {
    color: #00853E;
    font-size: 1.8rem;
    font-weight: 800;
    margin-bottom: 20px;
}

.value-card p {
    color: #555;
    font-size: 1rem;
    line-height: 1.6;
}

@keyframes bounce {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
}

/* === SECTION SOLUTION === */
.solution-section {
    background: linear-gradient(135deg, #1B5E20 0%, #2E7D32 100%);
    color: white;
    padding: 60px 40px;
    border-radius: 30px;
    margin: 0;
    box-shadow: 0 15px 50px rgba(0,0,0,0.2);
    text-align: left;
}

.solution-section h2 {
    color: white;
    font-size: 2rem;
    font-weight: 800;
    margin-bottom: 30px;
    text-align: left;
}

.solution-section p {
    font-size: 1.1rem;
    line-height: 1.8;
    margin-bottom: 20px;
    color: white;
}

.solution-section ul {
    list-style: none;
    padding: 0;
    margin: 30px 0;
}

.solution-section ul li {
    font-size: 1.1rem;
    padding: 15px 0;
    padding-left: 40px;
    position: relative;
    color: white;
}

.solution-section ul li:before {
    content: "✓";
    position: absolute;
    left: 0;
    top: 15px;
    width: 30px;
    height: 30px;
    background: #FCD116;
    color: #1B5E20;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 900;
}

/* === SECTION REJOIGNEZ-NOUS === */
.join-section {
    background: transparent;
    padding: 60px 0;
    margin: 60px 0;
    text-align: center;
}

.join-section h2 {
    color: #1B5E20;
    font-size: 2.5rem;
    font-weight: 800;
    margin-bottom: 0;
    border-bottom: 5px solid #FF8C00;
    display: inline-block;
    padding-bottom: 10px;
}

.join-section p {
    font-size: 1.1rem;
    line-height: 1.8;
    color: #2E7D32;
    max-width: 800px;
    margin-left: auto;
    margin-right: auto;
}

.join-section .row {
    justify-content: center;
    align-items: center;
}

.phone-mockup {
    text-align: center;
    position: relative;
}

.phone-mockup svg {
    max-width: 100%;
    height: auto;
    filter: drop-shadow(0 20px 40px rgba(0,0,0,0.3));
    animation: float 3s ease-in-out infinite;
}

.phone-mockup img {
    max-width: 100%;
    height: auto;
    filter: drop-shadow(0 20px 40px rgba(0,0,0,0.3));
    animation: float 3s ease-in-out infinite;
}

@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-20px); }
}

/* === RESPONSIVE === */
@media (max-width: 768px) {
    .about-hero-title h1 {
        font-size: 2rem;
    }
    
    .main-description {
        padding: 30px 20px;
        margin: -30px 15px 30px;
    }
    
    .main-description h2 {
        font-size: 1.8rem;
    }
    
    .badges-container {
        grid-template-columns: 1fr;
    }
    
    .values-container {
        grid-template-columns: 1fr;
    }
    
    .solution-section {
        padding: 40px 20px;
    }
    
    .join-section h2 {
        text-align: center !important;
        font-size: 2rem;
    }
}
</style>

<!-- Hero Section -->
<div class="about-hero">
    <div class="about-hero-title">
        <div class="container text-center">
            <h1>🇸🇳 À Propos De Jënd-Jaay</h1>
        </div>
    </div>
    <div class="about-hero-subtitle">
        <div class="container text-center">
            <p class="mb-0">Votre partenaire pour une agriculture locale et durable</p>
        </div>
    </div>
</div>

<div class="container my-5">
    
    
    <!-- Badges 100% -->
    <div class="badges-container">
        <div class="badge-100">
            <h3>100%</h3>
            <p>Local</p>
        </div>
        <div class="badge-100">
            <h3>100%</h3>
            <p>Frais</p>
        </div>
        <div class="badge-100">
            <h3>100%</h3>
            <p>Transparent</p>
        </div>
        <div class="badge-100">
            <h3>100%</h3>
            <p>Durable</p>
        </div>
    </div>
    
    <!-- Valeurs -->
    <div class="values-container">
        <div class="value-card">
            <div class="value-icon">🌾</div>
            <h3>Agriculture Durable</h3>
            <p>
                Nous soutenons les producteurs locaux sénégalais en leur offrant une plateforme 
                moderne pour commercialiser leurs produits frais directement aux consommateurs.
            </p>
        </div>
        
        <div class="value-card">
            <div class="value-icon">🥜</div>
            <h3>Produits Authentiques</h3>
            <p>
                Mil, arachides, maïs, choux, carottes, piment... Tous nos produits sont 
                100% sénégalais et reflètent la richesse de notre terroir.
            </p>
        </div>
        
        <div class="value-card">
            <div class="value-icon">❤️</div>
            <h3>Communauté</h3>
            <p>
                Nous créons un réseau solide entre producteurs et consommateurs, 
                favorisant les échanges directs et les relations de confiance.
            </p>
        </div>
        
        <div class="value-card">
            <div class="value-icon">🌍</div>
            <h3>Impact Durable</h3>
            <p>
                Notre mission est de créer un écosystème agricole durable qui profite 
                aux producteurs, aux consommateurs et à l'environnement.
            </p>
        </div>
    </div>
    
    <!-- Section Solution + Mockup -->
    <div class="join-section">
        <div class="container">
            <div class="row justify-content-center align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <div class="solution-section" style="margin: 0;">
                        <h2 style="color: white; text-align: center; border-bottom: none;">Notre Solution</h2>
                        <p style="color: white;">
                            Chez Jënd-Jaay, nous avons développé une chaîne logistique complète pour les produits frais au Sénégal :
                        </p>
                        
                        <ul>
                            <li style="color: white;">Collecte directe chez les agriculteurs de Thiès, Kaolack et régions</li>
                            <li style="color: white;">Stockage dans notre centre moderne à Dakar avec contrôle qualité</li>
                            <li style="color: white;">Distribution rapide vers les marchés (Castor, Tilène), revendeurs et particuliers</li>
                            <li style="color: white;">Livraison en 24h pour garantir la fraîcheur</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="phone-mockup">
                    <svg width="300" height="600" viewBox="0 0 300 600" xmlns="http://www.w3.org/2000/svg">
                        <!-- Phone Frame -->
                        <rect x="10" y="10" width="280" height="580" rx="30" fill="#1a1a1a"/>
                        <rect x="20" y="20" width="260" height="560" rx="25" fill="#fff"/>
                        
                        <!-- Screen Content -->
                        <rect x="25" y="70" width="250" height="40" rx="10" fill="#00853E"/>
                        <text x="150" y="95" font-family="Arial" font-size="16" font-weight="bold" fill="white" text-anchor="middle">Jënd-Jaay 🇸🇳</text>
                        
                        <!-- Product Cards -->
                        <rect x="35" y="130" width="110" height="150" rx="15" fill="#f0f0f0"/>
                        <circle cx="90" cy="180" r="30" fill="#FFD700"/>
                        <text x="90" y="230" font-family="Arial" font-size="12" font-weight="bold" text-anchor="middle">Mil</text>
                        <text x="90" y="250" font-family="Arial" font-size="10" fill="#00853E" text-anchor="middle">1500 FCFA</text>
                        
                        <rect x="155" y="130" width="110" height="150" rx="15" fill="#f0f0f0"/>
                        <circle cx="210" cy="180" r="30" fill="#D2691E"/>
                        <text x="210" y="230" font-family="Arial" font-size="12" font-weight="bold" text-anchor="middle">Arachides</text>
                        <text x="210" y="250" font-family="Arial" font-size="10" fill="#00853E" text-anchor="middle">1000 FCFA</text>
                        
                        <rect x="35" y="300" width="110" height="150" rx="15" fill="#f0f0f0"/>
                        <circle cx="90" cy="350" r="30" fill="#FFE135"/>
                        <text x="90" y="400" font-family="Arial" font-size="12" font-weight="bold" text-anchor="middle">Maïs</text>
                        <text x="90" y="420" font-family="Arial" font-size="10" fill="#00853E" text-anchor="middle">800 FCFA</text>
                        
                        <rect x="155" y="300" width="110" height="150" rx="15" fill="#f0f0f0"/>
                        <circle cx="210" cy="350" r="30" fill="#228B22"/>
                        <text x="210" y="400" font-family="Arial" font-size="12" font-weight="bold" text-anchor="middle">Choux</text>
                        <text x="210" y="420" font-family="Arial" font-size="10" fill="#00853E" text-anchor="middle">1200 FCFA</text>
                        
                        <!-- Bottom Navigation -->
                        <rect x="35" y="520" width="230" height="40" rx="20" fill="#00853E"/>
                        <text x="150" y="545" font-family="Arial" font-size="14" font-weight="bold" fill="white" text-anchor="middle">🛒 Commander</text>
                    </svg>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>



