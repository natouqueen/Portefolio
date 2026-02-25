<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio - Sindy Natacha | Étudiante en Génie Logiciel</title>
    <meta name="description" content="Portfolio professionnel de Sindy Natacha, estudiante en Génie Logiciel passionnée par le développement web et les applications modernes.">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Header -->
    <header>
        <nav>
            <h1>Natacha<span>.</span></h1>
            <ul>
                <li><a href="#about">À propos</a></li>
                <li><a href="#skills">Compétences</a></li>
                <li><a href="#projects">Projets</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </nav>
    </header>

    <!-- Section Accueil / Hero -->
    <section id="home" class="hero">
        <h1>Bonjour, je suis <span>Sindy Natacha</span></h1>
        <p>Étudiante en Génie Logiciel passionnée par le développement web et la création d'applications mobiles modernes et innovantes.</p>
        <div class="hero-buttons">
            <a href="#projects" class="btn btn-primary">Voir mes projets</a>
            <a href="#contact" class="btn btn-outline">Me contacter</a>
        </div>
    </section>

    <!-- Section À propos -->
    <section id="about">
        <p class="section-subtitle">À propos de moi</p>
        <h2 class="section-title">Une développeuse <span>passionnée</span></h2>
        
        <div class="about-container">
            <div class="profile-wrapper">
                <img src="moi.jpeg" alt="Photo de profil - Sindy Natacha" class="profile-img">
                <div class="profile-frame"></div>
            </div>
            
            <div class="about-content">
                <h2>Salut ! <span>👋</span></h2>
                <p class="tagline">Étudiante en Génie Logiciel | Prometteuse développeuse</p>
                
                <p>Passionnée par le développement web et la création d'applications mobiles modernes, j'aime concevoir des interfaces interactives et intuitives, tout en m'assurant que le code soit propre, optimisé et évolutif.</p>
                
                <p>Au fil de mes études, j'ai acquis des solides compétences en HTML, CSS, JavaScript, PHP, Java et gestion de bases de données, ce qui me permet de réaliser des projets complets, du design jusqu'à la mise en ligne. Curieuse et motivée, j'aime également explorer de nouvelles technologies et frameworks pour améliorer constamment mes réalisations.</p>
                
                <p>Mon objectif est de contribuer à des projets innovants qui apportent une réelle valeur aux utilisateurs tout en continuant à apprendre et à me perfectionner dans le domaine du développement logiciel.</p>

                <!-- Bouton CV -->
                <a href="download-cv.php" class="btn btn-primary" download>
                    <i class="fas fa-download"></i> Télécharger mon CV
                </a>

                <!-- Parcours académique -->
                <div class="education-section">
                    <h3><i class="fas fa-graduation-cap"></i> Parcours académique</h3>
                    
                    <div class="education-item">
                        <h4>BTS en Génie Logiciel</h4>
                        <p>Institut Supérieur Des Science Et Tecnologie La Sapience | 2024 - 2025</p>
                    </div>
                    
                    <div class="education-item">
                        <h4>Baccalauréat Scientifique</h4>
                        <p>Lycée Bilingue De Penka Michel | 2023 - 2024</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Compétences -->
    <section id="skills">
        <p class="section-subtitle">Mes compétences</p>
        <h2 class="section-title">Ce que je <span>maîtrise</span></h2>
        
        <div class="skills-grid">
            <span class="skill-tag"><i class="fab fa-html5"></i> HTML</span>
            <span class="skill-tag"><i class="fab fa-css3-alt"></i> CSS</span>
            <span class="skill-tag"><i class="fab fa-js"></i> JavaScript</span>
            <span class="skill-tag"><i class="fab fa-php"></i> PHP</span>
            <span class="skill-tag"><i class="fas fa-database"></i> MySQL</span>
            <span class="skill-tag"><i class="fab fa-bootstrap"></i> Bootstrap</span>
            <span class="skill-tag"><i class="fab fa-git-alt"></i> Git</span>
            <span class="skill-tag"><i class="fab fa-github"></i> GitHub</span>
            <span class="skill-tag"><i class="fas fa-mobile-alt"></i> Responsive Design</span>
            <span class="skill-tag"><i class="fas fa-code"></i> Programmation</span>
            <span class="skill-tag"><i class="fas fa-laptop-code"></i> Développement Web</span>
            <span class="skill-tag"><i class="fas fa-puzzle-piece"></i> Résolution de problèmes</span>
             <span class="skill-tag"><i class="fab fa-java"></i> Java</span>
              <span class="skill-tag"><i class="fas fa-laptop-code"></i>Développement mobile </span>
        </div>
    </section>

    <!-- Section Projets -->
    <section id="projects">
        <p class="section-subtitle">Mes réalisations</p>
        <h2 class="section-title">Projets <span>récents</span></h2>
        
        <div class="projects-grid">
            <!-- Projet 1: Application de vente de hamburgers -->
            <div class="project-card">
                <div class="project-image">
                    <img src="nourriture.png" alt="Application de vente de hamburgers">
                    <div class="project-overlay"></div>
                </div>
                <div class="project-content">
                    <h3>🍔 Application de Vente de Hamburger</h3>
                    <p>Plateforme de commande en ligne pour restaurant de hamburgers. Les clients peuvent facilement sélectionner leurs ingrédients préférés, passer commande et se faire livrer rapidement à domicile.</p>
                    <div class="project-tech">
                        <span class="tech-tag">HTML</span>
                        <span class="tech-tag">CSS</span>
                        <span class="tech-tag">JavaScript</span>
                        <span class="tech-tag">PHP</span>
                        <span class="tech-tag">Java</span>
                    </div>
                </div>
            </div>

            <!-- Projet 2: Site vitrine association et vente de voitures -->
            <div class="project-card">
                <div class="project-image">
                    <img src="voiture.png" alt="Site web vitrine et vente de voiture">
                    <div class="project-overlay"></div>
                </div>
                <div class="project-content">
                    <h3>🚗 Site Vitrine Association & Vente de Voitures</h3>
                    <p>Site vitrine complet dédié à une association étudiante, présentant ses activités, projets et événements. Inclut également une plateforme de vente de véhicules avec gestion des annonces.</p>
                    <div class="project-tech">
                        <span class="tech-tag">HTML</span>
                        <span class="tech-tag">CSS</span>
                        <span class="tech-tag">JavaScript</span>
                        <span class="tech-tag">PHP</span>
                        <span class="tech-tag">MySQL</span>
                    </div>
                </div>
            </div>

            <!-- Projet 3: Application de suivi de production -->
            <div class="project-card">
                <div class="project-image">
                    <img src="conn.png" alt="Application de suivi de production">
                    <div class="project-overlay"></div>
                </div>
                <div class="project-content">
                    <h3>📊 Application de Suivi de Production</h3>
                    <p>Solution complète pour la gestion de production industrielle : enregistrement des entrées et sorties, contrôle des stocks, génération de rapports précis et visualisation en temps réel.</p>
                    <div class="project-tech">
                        <span class="tech-tag">HTML</span>
                        <span class="tech-tag">CSS</span>
                        <span class="tech-tag">JavaScript</span>
                        <span class="tech-tag">PHP</span>
                        <span class="tech-tag">MySQL</span>
                    </div>
                </div>
            </div>

            <!-- Projet 4: Plateforme éducative -->
            <div class="project-card">
                <div class="project-image">
                    <img src="etude.png" alt="Plateforme éducative">
                    <div class="project-overlay"></div>
                </div>
                <div class="project-content">
                    <h3>📚 Plateforme Éducative</h3>
                    <p>Plateforme d'apprentissage en ligne pour étudiants, offrant des ressources pédagogiques, des cours interactifs et un suivi personnalisé du parcours académique.</p>
                    <div class="project-tech">
                        <span class="tech-tag">HTML</span>
                        <span class="tech-tag">CSS</span>
                        <span class="tech-tag">JavaScript</span>
                        <span class="tech-tag">PHP</span>
                    </div>
                </div>
            </div>

            <!-- Projet 5: Système de gestion de vente -->
            <div class="project-card">
                <div class="project-image">
                    <img src="vente.png" alt="Système de gestion de vente">
                    <div class="project-overlay"></div>
                </div>
                <div class="project-content">
                    <h3>🛒 Système de gestion de l'infirmerie d'une institut</h3>
                    <p>Système de gestion de l'infirmerie, permettant le suivi des malades, des transactions et la génération de rapports de consulation.</p>
                    <div class="project-tech">
                        <span class="tech-tag">HTML</span>
                        <span class="tech-tag">CSS</span>
                        <span class="tech-tag">JavaScript</span>
                        <span class="tech-tag">PHP</span>
                        <span class="tech-tag">MySQL</span>
                    </div>
                </div>
            </div>

            <!-- Projet 6: Application diverse -->
            <div class="project-card">
                <div class="project-image">
                    <img src="da.png" alt="Projet supplémentaire">
                    <div class="project-overlay"></div>
                </div>
                <div class="project-content">
                    <h3>💡 Projets Divers</h3>
                    <p>Divers projets personnels et académiques explorant différentes technologies et fonctionnalités du développement web moderne.</p>
                    <div class="project-tech">
                        <span class="tech-tag">HTML</span>
                        <span class="tech-tag">CSS</span>
                        <span class="tech-tag">JavaScript</span>
                        <span class="tech-tag">PHP</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Contact -->
    <section id="contact">
        <p class="section-subtitle">Me contacter</p>
        <h2 class="section-title">Restons en <span>contact</span></h2>
        
        <div class="contact-container">
            <!-- Informations de contact -->
            <div class="contact-info">
                <h3>Parlons de votre projet</h3>
                <p>Je suis disponible pour discuter de vos projets, répondre à vos questions ou simplement échanger sur le développement web. N'hésitez pas à me contacter !</p>
                
                <div class="contact-details">
                    <div class="contact-item">
                        <div class="icon"><i class="fas fa-envelope"></i></div>
                        <div class="text">
                            <span>Email</span>
                            <a href="mailto:n14208666@gmail.com">n14208666@gmail.com</a>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <div class="icon"><i class="fas fa-phone"></i></div>
                        <div class="text">
                            <span>Téléphone</span>
                            <a href="tel:+237675773387">+237 683 34 54 84</a>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <div class="icon"><i class="fas fa-map-marker-alt"></i></div>
                        <div class="text">
                            <span>Localisation</span>
                            <span>Yaoundé, Cameroun</span>
                        </div>
                    </div>
                </div>
                
                <!-- Réseaux sociaux -->
                <div class="social-links">
                    <a href="#" class="social-link" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#" class="social-link" title="GitHub"><i class="fab fa-github"></i></a>
                    <a href="#" class="social-link" title="Twitter"><i class="fab fa-twitter"></i></a>
                    <a href="mailto:n14208666@gmail.com" class="social-link" title="Email"><i class="fas fa-envelope"></i></a>
                </div>
            </div>
            
            <!-- Formulaire de contact -->
            <div class="contact-form">
                <h3>Envoyez-moi un message</h3>
                <form action="contact.php" method="POST">
                    <div class="form-group">
                        <label for="nom">Nom complet</label>
                        <input type="text" id="nom" name="nom" placeholder="Votre nom" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" placeholder="votre@email.com" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea id="message" name="message" placeholder="Votre message..." required></textarea>
                    </div>
                    
                    <button type="submit">
                        <i class="fas fa-paper-plane"></i> Envoyer le message
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <p>© 2025 <span>Sindy Natacha</span> - Tous droits réservés | Créé avec ❤️</p>
    </footer>

    <script src="script.js"></script>
</body>
</html>
