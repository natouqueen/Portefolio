// Défilement fluide pour les liens de navigation
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener("click", function(e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute("href"));
        if (target) {
            target.scrollIntoView({
                behavior: "smooth",
                block: "start"
            });
        }
    });
});

// Animation d'apparition au défilement (Intersection Observer)
const observerOptions = {
    threshold: 0.1,
    rootMargin: "0px 0px -50px 0px"
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            observer.unobserve(entry.target);
        }
    });
}, observerOptions);

// Observer les éléments à animer
document.querySelectorAll('.project-card, .education-item, .skill-tag, .contact-item').forEach(el => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(30px)';
    el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
    observer.observe(el);
});

// Ajouter la classe visible pour les animations
document.addEventListener('DOMContentLoaded', () => {
    setTimeout(() => {
        document.querySelectorAll('.project-card, .education-item, .skill-tag, .contact-item').forEach((el, index) => {
            setTimeout(() => {
                el.style.opacity = '1';
                el.style.transform = 'translateY(0)';
            }, index * 100);
        });
    }, 300);
});

// Validation du formulaire de contact
const contactForm = document.querySelector('.contact-form form');
if (contactForm) {
    contactForm.addEventListener('submit', function(e) {
        const nom = document.getElementById('nom').value.trim();
        const email = document.getElementById('email').value.trim();
        const message = document.getElementById('message').value.trim();
        
        if (!nom || !email || !message) {
            e.preventDefault();
            alert('Veuillez remplir tous les champs!');
            return false;
        }
        
        if (!isValidEmail(email)) {
            e.preventDefault();
            alert('Veuillez entrer un email valide!');
            return false;
        }
        
        // Le formulaire sera soumis normalement vers contact.php
    });
}

function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

// Effet de parallaxe subtil sur le hero
window.addEventListener('scroll', () => {
    const scrolled = window.pageYOffset;
    const hero = document.querySelector('.hero');
    if (hero) {
        hero.style.backgroundPositionY = -(scrolled * 0.5) + 'px';
    }
});

// Changement du header au défilement
const header = document.querySelector('header');
window.addEventListener('scroll', () => {
    if (window.scrollY > 100) {
        header.style.background = 'rgba(26, 54, 93, 0.98)';
        header.style.boxShadow = '0 4px 30px rgba(0,0,0,0.3)';
    } else {
        header.style.background = 'rgba(26, 54, 93, 0.95)';
        header.style.boxShadow = '0 2px 20px rgba(0,0,0,0.3)';
    }
});

// Animation des boutons
document.querySelectorAll('.btn').forEach(btn => {
    btn.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-3px)';
    });
    
    btn.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0)';
    });
});

// Effet de survol sur les cartes de projets
document.querySelectorAll('.project-card').forEach(card => {
    card.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-10px)';
    });
    
    card.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0)';
    });
});

// Effet sur les liens sociaux
document.querySelectorAll('.social-link').forEach(link => {
    link.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-5px) rotate(360deg)';
    });
    
    link.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0) rotate(0deg)';
    });
});

// Smooth scroll pour le bouton CV
document.querySelectorAll('.btn-cv').forEach(btn => {
    btn.addEventListener('click', function(e) {
        // Le lien href fonctionne déjà, mais on ajoute un effet
        this.style.opacity = '0.8';
        setTimeout(() => {
            this.style.opacity = '1';
        }, 200);
    });
});

// Gestion du menu mobile (si nécessaire)
const mobileMenuBtn = document.createElement('div');
mobileMenuBtn.innerHTML = '<i class="fas fa-bars"></i>';
mobileMenuBtn.style.cssText = 'display: none; cursor: pointer; font-size: 24px; color: white;';

if (window.innerWidth <= 768) {
    mobileMenuBtn.style.display = 'block';
    document.querySelector('header nav').appendChild(mobileMenuBtn);
    
    mobileMenuBtn.addEventListener('click', () => {
        const ul = document.querySelector('header ul');
        ul.style.display = ul.style.display === 'none' ? 'flex' : 'none';
        ul.style.flexDirection = 'column';
        ul.style.position = 'absolute';
        ul.style.top = '60px';
        ul.style.left = '0';
        ul.style.width = '100%';
        ul.style.background = 'rgba(26, 54, 93, 0.98)';
        ul.style.padding = '20px';
    });
}

// Précharger les images pour une meilleure performance
window.addEventListener('load', () => {
    const images = document.querySelectorAll('img');
    images.forEach(img => {
        img.addEventListener('load', () => {
            img.style.opacity = '1';
        });
        if (img.complete) {
            img.style.opacity = '1';
        }
    });
});

// Animation du texte dans le hero
const heroTitle = document.querySelector('.hero h1');
if (heroTitle) {
    heroTitle.style.opacity = '0';
    heroTitle.style.transform = 'translateY(20px)';
    
    setTimeout(() => {
        heroTitle.style.transition = 'opacity 1s ease, transform 1s ease';
        heroTitle.style.opacity = '1';
        heroTitle.style.transform = 'translateY(0)';
    }, 200);
}

// Gestion des erreurs d'images
document.querySelectorAll('img').forEach(img => {
    img.addEventListener('error', function() {
        this.src = 'data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" width="300" height="200" viewBox="0 0 300 200"><rect fill="%231b2838" width="300" height="200"/><text fill="%23a0aec0" font-family="Arial" font-size="14" x="50%" y="50%" text-anchor="middle">Image non disponible</text></svg>';
    });
});
