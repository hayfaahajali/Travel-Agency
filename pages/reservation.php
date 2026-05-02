<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réservation - Love Holidays Tunisia</title>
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
                <a href="reservation.php" class="nav-link active">Réservations</a>
                <a href="location.php" class="nav-link">Location</a>
                <a href="apropos.php" class="nav-link">À Propos</a>
                <a href="contact.php" class="nav-link">Contact</a>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <section class="reservation-section">
                <h1>Formulaire de Réservation</h1>
                
                <div class="form-container">
                    <form id="reservationForm" onsubmit="submitReservation(event)">
                        <div class="form-group">
                            <label>Destination:</label>
                            <select id="destination" required>
                                <option value="">-- Sélectionnez une destination --</option>
                                <option value="Paris">Paris, France</option>
                                <option value="Bali">Bali, Indonésie</option>
                                <option value="Maldives">Maldives</option>
                                <option value="Tokyo">Tokyo, Japon</option>
                                <option value="Turquie">Istanbul, Turquie</option>
                                <option value="Rome">Rome, Italie</option>
                                <option value="Égypte">Égypte</option>
                            </select>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Date de Départ:</label>
                                <input type="date" id="departDate" required>
                            </div>
                            <div class="form-group">
                                <label>Date de Retour:</label>
                                <input type="date" id="returnDate" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Nombre de Passagers:</label>
                                <input type="number" id="passengers" min="1" max="10" value="1" required>
                            </div>
                            <div class="form-group">
                                <label>Type de Voyage:</label>
                                <select id="travelType" required>
                                    <option value="">-- Sélectionnez --</option>
                                    <option value="family">Famille</option>
                                    <option value="couple">Couple</option>
                                    <option value="adventure">Aventure</option>
                                    <option value="luxury">Luxe</option>
                                </select>
                            </div>
                        </div>

                        <h3>Informations Personnelles</h3>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Prénom:</label>
                                <input type="text" id="firstName" required>
                            </div>
                            <div class="form-group">
                                <label>Nom:</label>
                                <input type="text" id="lastName" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Email:</label>
                                <input type="email" id="email" required>
                            </div>
                            <div class="form-group">
                                <label>Téléphone:</label>
                                <input type="tel" id="phone" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Adresse:</label>
                            <input type="text" id="address" required>
                        </div>

                        <div class="form-group">
                            <label>Remarques spéciales:</label>
                            <textarea id="remarks" rows="4"></textarea>
                        </div>

                        <button type="submit" class="cta-btn full-width">Vérifier et Continuer</button>
                    </form>
                </div>

                <!-- Summary Section -->
                <div id="summary" class="summary-section" style="display: none;">
                    <h2>Résumé de votre Réservation</h2>
                    <div class="summary-content" id="summaryContent"></div>
                    <div class="summary-actions">
                        <button onclick="editReservation()" class="btn-secondary">Modifier</button>
                        <button onclick="confirmPayment()" class="cta-btn">Procéder au Paiement</button>
                    </div>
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