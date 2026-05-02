<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Destinations - Love Holidays Tunisia</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="logo">
                <img src="mylogo.png" alt="logoagency" width="75px">
            </div>
            <nav class="nav">
                <a href="index.php" class="nav-link">Accueil</a>
                <a href="destinations.php" class="nav-link active">Destinations</a>
                <a href="reservation.php" class="nav-link">Réservations</a>
                <a href="location.php" class="nav-link">Location</a>
                <a href="apropos.php" class="nav-link">À Propos</a>
                <a href="contact.php" class="nav-link">Contact</a>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <section class="destinations-section">
                <h1>Nos Destinations</h1>
                
                <!-- Filters -->
                <div class="filters">
                    <div class="filter-group">
                        <label>Type de Voyage:</label>
                        <select id="typeFilter" onchange="filterDestinations()">
                            <option value="">Tous</option>
                            <option value="adventure">Aventure</option>
                            <option value="beach">Plage</option>
                            <option value="culture">Culture</option>
                            <option value="luxury">Luxe</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label>Budget Max (dt):</label>
                        <input type="range" id="budgetFilter" min="500" max="10000" value="10000 dt" onchange="filterDestinations()">
                        <span id="budgetValue">10000dt</span>
                    </div>
                </div>

                <!-- Destinations Grid -->
                <div class="destinations-grid" id="destinationsGrid">
                    <!-- grille vide remplie par JavaScript -->
                </div>
            </section>
        </div>
    </main>

    <!-- Destination Modal -->
    <div id="modal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h2 id="modalTitle"></h2>
            <img id="modalImage" src="/placeholder.svg" alt="">
            <p id="modalDescription"></p>
            <p><strong>Prix:</strong> <span id="modalPrice"></span></p>
            <p><strong>Durée:</strong> <span id="modalDuration"></span></p>
            <p><strong>Activités:</strong> <span id="modalActivities"></span></p>
            <a href="reservation.html" class="cta-btn">Réserver cette destination</a>
        </div>
    </div>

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