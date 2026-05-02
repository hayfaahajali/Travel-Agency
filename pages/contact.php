<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - Love Holidays Tunisia</title>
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
                <a href="destinations.php" class="nav-link">Destinations</a>
                <a href="reservation.php" class="nav-link">Réservations</a>
                <a href="location.php" class="nav-link">Location</a>
                <a href="apropos.php" class="nav-link">À Propos</a>
                <a href="contact.php" class="nav-link active">Contact</a>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <section class="contact-section">
                <h1>Nous Contacter</h1>

                <div class="contact-content">
                    <!-- Contact Form -->
                    <div class="contact-form">
                        <h2>Formulaire de Contact</h2>
                        <form id="contactForm" onsubmit="submitContact(event)">
                            <div class="form-group">
                                <label>Nom:</label>
                                <input type="text" id="contactName" required>
                            </div>

                            <div class="form-group">
                                <label>Email:</label>
                                <input type="email" id="contactEmail" required>
                            </div>

                            <div class="form-group">
                                <label>Sujet:</label>
                                <select id="contactSubject" required>
                                    <option value="">-- Sélectionnez un sujet --</option>
                                    <option value="info">Demande d'information</option>
                                    <option value="quote">Demande de devis</option>
                                    <option value="complaint">Réclamation</option>
                                    <option value="other">Autre</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Message:</label>
                                <textarea id="contactMessage" rows="6" required></textarea>
                            </div>

                            <button type="submit" class="cta-btn">Envoyer le Message</button>
                        </form>
                    </div>

                    <!-- Contact Info -->
                    <div class="contact-info">
                        <h2>Coordonnées</h2>
                        
                        <div class="info-block">
                            <h3>📍 Adresse</h3>
                            <p>123 Rue de la Paix<br>75000 Paris, France</p>
                        </div>

                        <div class="info-block">
                            <h3>📞 Téléphone</h3>
                            <p>+33 1 23 45 67 89<br><small>(Lun-Ven: 9h-18h)</small></p>
                        </div>

                        <div class="info-block">
                            <h3>📧 Email</h3>
                            <p><a href="mailto:info@voyagesdumonde.fr">info@voyagesdumonde.fr</a><br>
                            <a href="mailto:support@voyagesdumonde.fr">support@voyagesdumonde.fr</a></p>
                        </div>

                        <div class="info-block">
                            <h3>🕐 Horaires</h3>
                            <p>Lundi - Vendredi: 9h - 18h<br>
                            Samedi: 10h - 14h<br>
                            Dimanche: Fermé</p>
                        </div>
                    </div>
                </div>

                <!-- Google Maps -->
                <div class="map-section">
                    <h2>Localisation</h2>
                    <iframe width="100%" height="400" style="border:0;" 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2624.9917937519504!2d2.2922926761897627!3d48.85837007128779!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47e66e1f06e2b70f%3A0x40b82c3688c9460!2s123%20Rue%20de%20la%20Paix%2C%2075000%20Paris!5e0!3m2!1sfr!2sfr!4v1234567890" 
                        allowfullscreen="" loading="lazy"></iframe>
                </div>
            </section>
        </div>
    </main>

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