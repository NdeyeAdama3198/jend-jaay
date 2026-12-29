/**
 * JAVASCRIPT ULTRA-MODERNE 2026 - Dernière Génération
 * Animations avancées, Parallax, Intersection Observer, etc.
 */

document.addEventListener('DOMContentLoaded', function() {
    
    // === PARALLAX EFFECT SUR LES CARTES ===
    const cards = document.querySelectorAll('.parallax-card');
    
    cards.forEach(card => {
        card.addEventListener('mousemove', function(e) {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            
            const rotateX = (y - centerY) / 10;
            const rotateY = (centerX - x) / 10;
            
            card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale(1.05)`;
        });
        
        card.addEventListener('mouseleave', function() {
            card.style.transform = 'perspective(1000px) rotateX(0) rotateY(0) scale(1)';
        });
    });
    
    // === SCROLL ANIMATIONS ===
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -100px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, observerOptions);
    
    // Observer tous les éléments fade-in
    document.querySelectorAll('.fade-in').forEach(el => {
        el.classList.add('fade-in-scroll');
        observer.observe(el);
    });
    
    // === BOUTON HOLOGRAPHIQUE WAVE EFFECT ===
    const holographicButtons = document.querySelectorAll('.btn-holographic');
    
    holographicButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            const x = e.clientX - e.target.offsetLeft;
            const y = e.clientY - e.target.offsetTop;
            
            const ripple = document.createElement('span');
            ripple.style.left = `${x}px`;
            ripple.style.top = `${y}px`;
            ripple.className = 'ripple-effect';
            
            this.appendChild(ripple);
            
            setTimeout(() => {
                ripple.remove();
            }, 600);
        });
    });
    
    // === ANIMATED COUNTER POUR LES STATS ===
    const counters = document.querySelectorAll('.stat-number');
    
    counters.forEach(counter => {
        const target = parseInt(counter.getAttribute('data-target') || counter.innerText);
        const duration = 2000;
        const step = target / (duration / 16);
        let current = 0;
        
        const updateCounter = () => {
            current += step;
            if (current < target) {
                counter.innerText = Math.floor(current);
                requestAnimationFrame(updateCounter);
            } else {
                counter.innerText = target;
            }
        };
        
        // Démarrer l'animation quand l'élément est visible
        const counterObserver = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    updateCounter();
                    counterObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });
        
        counterObserver.observe(counter);
    });
    
    // === SMOOTH SCROLL ===
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // === PARALLAX SCROLL POUR LE HERO ===
    const heroSection = document.querySelector('.hero-section');
    
    if (heroSection) {
        window.addEventListener('scroll', function() {
            const scrolled = window.pageYOffset;
            const parallaxSpeed = 0.5;
            heroSection.style.transform = `translateY(${scrolled * parallaxSpeed}px)`;
        });
    }
    
    // === CARTE PRODUIT TILT EFFECT ===
    const productCards = document.querySelectorAll('.product-card');
    
    productCards.forEach(card => {
        const img = card.querySelector('.card-img-top');
        
        card.addEventListener('mouseenter', function() {
            if (img) {
                img.style.transition = 'transform 0.8s cubic-bezier(0.23, 1, 0.320, 1)';
            }
        });
        
        card.addEventListener('mousemove', function(e) {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            
            const percentX = (x - centerX) / centerX;
            const percentY = (y - centerY) / centerY;
            
            const rotateY = percentX * 10;
            const rotateX = -percentY * 10;
            
            card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateZ(20px)`;
            
            if (img) {
                img.style.transform = `scale(1.15) translateZ(40px) translateX(${percentX * 10}px) translateY(${percentY * 10}px)`;
            }
        });
        
        card.addEventListener('mouseleave', function() {
            card.style.transform = 'perspective(1000px) rotateX(0) rotateY(0) translateZ(0)';
            if (img) {
                img.style.transform = 'scale(1) translateZ(0) translateX(0) translateY(0)';
            }
        });
    });
    
    // === LOADING ANIMATION ===
    const pageLoader = document.createElement('div');
    pageLoader.className = 'page-loader';
    pageLoader.innerHTML = `
        <div class="loader-content">
            <div class="loader-spinner"></div>
            <p class="loader-text">Chargement de Jënd-Jaay...</p>
        </div>
    `;
    
    // Injecter le loader si la page n'est pas encore chargée
    if (document.readyState === 'loading') {
        document.body.prepend(pageLoader);
        
        window.addEventListener('load', function() {
            pageLoader.style.opacity = '0';
            setTimeout(() => {
                pageLoader.remove();
            }, 500);
        });
    }
    
    // === MORPHING SHAPES BACKGROUND ===
    const createMorphingShape = (container) => {
        if (!container) return;
        
        const shape = document.createElement('div');
        shape.className = 'morphing-shape';
        shape.style.cssText = `
            position: absolute;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(252, 209, 22, 0.1) 0%, transparent 70%);
            pointer-events: none;
            z-index: 0;
        `;
        
        container.style.position = 'relative';
        container.appendChild(shape);
        
        // Animation aléatoire
        const animateShape = () => {
            const x = Math.random() * (container.offsetWidth - 300);
            const y = Math.random() * (container.offsetHeight - 300);
            
            shape.style.transition = 'all 10s ease-in-out';
            shape.style.left = `${x}px`;
            shape.style.top = `${y}px`;
            
            setTimeout(animateShape, 10000);
        };
        
        animateShape();
    };
    
    // Ajouter des formes morphing aux sections principales
    const heroSections = document.querySelectorAll('.hero-section, .container');
    heroSections.forEach(section => {
        if (section.classList.contains('hero-section')) {
            createMorphingShape(section);
        }
    });
    
    // === PRICE ANIMATION ===
    const prices = document.querySelectorAll('.product-price');
    prices.forEach(price => {
        price.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.2)';
            this.style.transition = 'transform 0.3s ease';
        });
        
        price.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1)';
        });
    });
    
    console.log('✨ Jënd-Jaay Ultra-Modern 2026 - Chargé avec succès!');
});

// === CSS INJECTION POUR EFFETS ADDITIONNELS ===
const style = document.createElement('style');
style.textContent = `
    .ripple-effect {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.6);
        animation: ripple-animation 0.6s ease-out;
        pointer-events: none;
    }
    
    @keyframes ripple-animation {
        from {
            width: 0;
            height: 0;
            opacity: 1;
            transform: translate(-50%, -50%);
        }
        to {
            width: 300px;
            height: 300px;
            opacity: 0;
            transform: translate(-50%, -50%);
        }
    }
    
    .page-loader {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, #00853E 0%, #00A651 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        transition: opacity 0.5s ease;
    }
    
    .loader-content {
        text-align: center;
    }
    
    .loader-spinner {
        width: 60px;
        height: 60px;
        border: 5px solid rgba(252, 209, 22, 0.3);
        border-top: 5px solid #FCD116;
        border-radius: 50%;
        animation: spin 1s linear infinite;
        margin: 0 auto 20px;
    }
    
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    
    .loader-text {
        color: white;
        font-size: 1.2rem;
        font-weight: 600;
        margin: 0;
        animation: pulse 1.5s ease-in-out infinite;
    }
    
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.5; }
    }
`;

document.head.appendChild(style);






