// js/main.js



document.addEventListener('DOMContentLoaded', () => {
    
    // 1. Menu Mobile Toggle
    const menuToggle = document.querySelector('.menu-toggle');
    const navbar = document.getElementById('navbar');

    menuToggle.addEventListener('click', () => {
        navbar.classList.toggle('open');
        menuToggle.textContent = navbar.classList.contains('open') ? '✕' : '☰';
    });

    // 2. Fade-in au chargement du Body (pour l'image de fond)
    document.body.classList.add('loaded'); // Active l'opacité 1 dans le CSS

    // 3. Observer pour l'animation au défilement (.js-fade-on-scroll)
    const fadeElements = document.querySelectorAll('.js-fade-on-scroll');

    const observerOptions = {
        root: null, // viewport
        rootMargin: '0px',
        threshold: 0.1 // Déclenchement à 10% de visibilité
    };

    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target); // Optionnel : ne l'anime qu'une fois
            }
        });
    }, observerOptions);

    fadeElements.forEach(el => observer.observe(el));
    
    // 4. Déclenchement des animations en cascade dans la Hero Section (si pas déjà fait)
    const heroContent = document.querySelector('.js-hero-content');
    if (heroContent) {
        heroContent.querySelectorAll(':scope > *').forEach(el => {
            el.style.opacity = '1'; // Le CSS gère déjà l'animation via :nth-child
        });
    }
});

// Mise à jour automatique de l'année dans le footer
const currentYearElement = document.getElementById('current-year');
if (currentYearElement) {
    currentYearElement.textContent = new Date().getFullYear();
}









document.addEventListener('DOMContentLoaded', function() {
    
    // ===============================================
    // 1. ANIMATION DES ÉLÉMENTS AU DÉFILEMENT (Rappel)
    // (Laissez ce bloc tel quel, il gère les .js-fade-on-scroll)
    // ===============================================

    const fadeScrollElements = document.querySelectorAll('.js-fade-on-scroll');

    if (fadeScrollElements.length > 0) {
        const observerOptions = {
            root: null,
            rootMargin: '0px',
            threshold: 0.1
        };

        const observer = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        fadeScrollElements.forEach(element => {
            observer.observe(element);
        });
    }

    // ===============================================
    // 2. GESTION DU FOND EN FONDU AU CHARGEMENT (Rappel)
    // (Laissez ce bloc tel quel)
    // ===============================================

    const body = document.body;
    // Remplacez par votre URL réelle si nécessaire
    const backgroundImageURL = ''; 

    function applyFadedBackground() {
        if (backgroundImageURL) {
            setTimeout(() => {
                body.style.backgroundImage = `url('${backgroundImageURL}')`;
            }, 100); 
        }
    }
    applyFadedBackground();


    // ===============================================
    // 3. NAVIGATION MOBILE (Toggle Menu)
    // ===============================================

    const menuToggle = document.querySelector('.menu-toggle');
    const navbar = document.getElementById('navbar');
    
    // Vérifie si les deux éléments existent avant d'ajouter l'écouteur
    if (menuToggle && navbar) {
        menuToggle.addEventListener('click', function() {
            // Bascule la classe 'is-open' sur la navbar
            // Nous allons définir le style de cette classe dans le CSS ci-dessous
            navbar.classList.toggle('is-open');

            // Mise à jour de l'accessibilité
            const isExpanded = navbar.classList.contains('is-open');
            menuToggle.setAttribute('aria-expanded', isExpanded);

            // Optionnel: Changer l'icône du menu (☰ devient X)
            menuToggle.textContent = isExpanded ? '✕' : '☰'; 
        });

        // Fermer le menu si un lien est cliqué (pour les Single Page Apps ou pour UX)
        const navLinks = navbar.querySelectorAll('.nav-link');
        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                if (navbar.classList.contains('is-open')) {
                    navbar.classList.remove('is-open');
                    menuToggle.textContent = '☰';
                    menuToggle.setAttribute('aria-expanded', false);
                }
            });
        });
    }
});




document.addEventListener('DOMContentLoaded', function() {
    
    // ===============================================
    // 1. GESTION DES ANIMATIONS AU DÉFILEMENT (FADE-UP)
    // ===============================================

    // Cible tous les éléments à animer
    const fadeScrollElements = document.querySelectorAll('.js-fade-on-scroll');

    if (fadeScrollElements.length > 0) {
        
        const observerOptions = {
            root: null,
            rootMargin: '0px',
            threshold: 0.1
        };

        const observer = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const target = entry.target;
                    
                    // Vérification spécifique pour les cartes de packs
                    if (target.classList.contains('pack-card')) {
                        
                        // Récupère toutes les cartes dans le conteneur parent
                        const packCards = Array.from(target.closest('.pack-grid').querySelectorAll('.pack-card'));
                        
                        // Trouve l'index de la carte actuelle
                        const index = packCards.indexOf(target);
                        
                        // Applique un délai basé sur l'index (0s, 0.2s, 0.4s, etc.)
                        target.style.transitionDelay = `${index * 0.15}s`;
                    } 
                    // Si ce n'est pas une carte de pack, le délai est 0 (ou celui défini par CSS)
                    
                    // Déclenche l'animation
                    target.classList.add('is-visible');
                    
                    // Arrête d'observer cet élément
                    observer.unobserve(target);
                }
            });
        }, observerOptions);

        fadeScrollElements.forEach(element => {
            // Initialise le CSS de transition pour permettre le transitionDelay
            element.style.transition = "all 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94)";
            
            observer.observe(element);
        });
    }

    // ===============================================
    // 2. NAVIGATION MOBILE (Toggle Menu)
    // ===============================================

    const menuToggle = document.querySelector('.menu-toggle');
    const navbar = document.getElementById('navbar');
    
    if (menuToggle && navbar) {
        menuToggle.addEventListener('click', function() {
            navbar.classList.toggle('is-open');
            const isExpanded = navbar.classList.contains('is-open');
            menuToggle.setAttribute('aria-expanded', isExpanded);
            menuToggle.textContent = isExpanded ? '✕' : '☰'; 
        });

        // Fermer le menu si un lien est cliqué
        const navLinks = navbar.querySelectorAll('.nav-link');
        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                if (navbar.classList.contains('is-open')) {
                    navbar.classList.remove('is-open');
                    menuToggle.textContent = '☰';
                    menuToggle.setAttribute('aria-expanded', false);
                }
            });
        });
    }
    
    // ===============================================
    // 3. GESTION DU FOND EN FONDU AU CHARGEMENT 
    // ===============================================

    const body = document.body;
    const backgroundImageURL = ''; 

    function applyFadedBackground() {
        if (backgroundImageURL) {
            setTimeout(() => {
                body.style.backgroundImage = `url('${backgroundImageURL}')`;
            }, 100); 
        }
    }
    applyFadedBackground();
});













document.addEventListener('DOMContentLoaded', () => {
    
    // ... (1. MENU MOBILE TOGGLE) ...

    // ===========================================
    // 2. ANIMATIONS AU DÉFILEMENT (FADE-IN-UP)
    // C'est cette partie qui fait apparaître le formulaire
    // et les infos de contact lorsque l'utilisateur scroll.
    // ===========================================
    
    const fadeElements = document.querySelectorAll('.js-fade-on-scroll');
    
    if (fadeElements.length > 0 && 'IntersectionObserver' in window) {
        // ... (Logique IntersectionObserver pour détecter l'apparition) ...
        
        const observer = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible'); // Ajoute la classe qui déclenche l'animation
                    observer.unobserve(entry.target);
                }
            });
        }, /* options */);

        fadeElements.forEach(el => observer.observe(el));
    }
    
    // ... (3. FONDUE DU BODY/PAGE ENTRÉE) ...

    // ... (4. MISE À JOUR DE L'ANNÉE DU COPYRIGHT) ...
    
    // ... (5. EFFET HEADER AU DÉFILEMENT) ...

});