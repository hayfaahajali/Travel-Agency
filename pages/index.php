<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voyages du Monde - Love Holidays Tunisia</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="logo">
                <img src="mylogo.png" alt="logoagency" width="75px" padding="1px">
            </div>
            <nav class="nav">
                <a href="index.php" class="nav-link active">Accueil</a>
                <a href="destinations.php" class="nav-link">Destinations</a>
                <a href="reservation.php" class="nav-link">Réservations</a>
                <a href="location.php" class="nav-link">Location</a>
                <a href="apropos.php" class="nav-link">À Propos</a>
                <a href="contact.php" class="nav-link">Contact</a>
            </nav>
        </div>
    </header>

    <!-- Hero Banner with Carousel -->
    <section class="hero">
        <div class="carousel">
            <div class="slide fade" style="background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=1200') center/cover;">
                <div class="slide-content">
                    <h1>Découvrez vos destinations de rêve</h1>
                    <p>À prix compétitifs et services premium</p>
                    <a href="reservation.php" class="cta-btn">Réservez Maintenant</a>
                </div>
            </div>
            <div class="slide fade" style="background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=1200') center/cover;">
                <div class="slide-content">
                    <h1>Explorez des plages paradisiaques</h1>
                    <p>Détente et aventure vous attendent</p>
                    <a href="destinations.php" class="cta-btn">Voir les Destinations</a>
                </div>
            </div>
            <div class="slide fade" style="background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?w=1200') center/cover;">
                <div class="slide-content">
                    <h1>Aventures inoubliables vous attendent</h1>
                    <p>Créez des souvenirs pour la vie</p>
                    <a href="reservation.php" class="cta-btn">Planifier votre voyage</a>
                </div>
            </div>
            <button class="prev" onclick="changeSlide(-1)">❮</button>
            <button class="next" onclick="changeSlide(1)">❯</button>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services">
        <div class="container">
            <h2>Nos Services</h2>
            <div class="services-grid">
                <div class="service-card">
                    <div class="service-icon">👨‍👩‍👧‍👦</div>
                    <h3>Voyages en Famille</h3>
                    <p>Des packages parfaits pour toute la famille avec activités adaptées à chaque âge.</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">💑</div>
                    <h3>Escapades Romantiques</h3>
                    <p>Séjours enchanteurs pour couples à la recherche de moments magiques.</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">🏔️</div>
                    <h3>Circuits Aventure</h3>
                    <p>Explorez les merveilles du monde avec nos circuits d'aventure palpitants.</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">🏖️</div>
                    <h3>Séjours Détente</h3>
                    <p>Relaxation totale dans les plus beaux resorts du monde.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Promotions Section -->
    <section class="promotions">
        <div class="container">
            <h2>Nos Promotions Spéciales</h2>
            <div class="promo-grid">
                <div class="promo-card">
                    <h3>-30%</h3>
                    <p>Destinations Méditerranéennes</p>
                    <small>Jusqu'au 31 décembre 2025</small>
                </div>
                <div class="promo-card">
                    <h3>-25%</h3>
                    <p>Circuits Asie du Sud-Est</p>
                    <small>Jusqu'au 15 janvier 2026</small>
                </div>
                <div class="promo-card">
                    <h3>-20%</h3>
                    <p>Voyages en Groupe</p>
                    <small>Offre permanente</small>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h4>Love Holidays Tunisia</h4>
                    <p>Votre partenaire de confiance pour des voyages inoubliables depuis 2023.</p>
                </div>
                <div class="footer-section">
                    <h4>Coordonnées</h4>
                    <p>📍 Rue Anatole beb bhar, sousse 4000</p>
                    <p>📞 +216 22 892 814 </p>
                    <p>📧 contact@loveholidays.tn</p>
                </div>
                <div class="footer-section">
                    <h4>Suivez-nous</h4>
                    <div class="social-links">
                        <a href="#" target="_blank">Facebook</a>
                        <a href="#" target="_blank">Instagram</a>
                        <a href="#" target="_blank">Twitter</a>
                        <a href="#" target="_blank">YouTube</a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 Love Holidays Tunisia. Tous droits réservés.</p>
                <div class="footer-links">
                    <a href="#">Mentions Légales</a>
                    <a href="#">Politique de Confidentialité</a>
                    <a href="#">Conditions d'Utilisation</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>