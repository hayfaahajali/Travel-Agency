<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Location de Véhicules - Love Holidays Tunisia</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
     <header class="header">
        <div class="container">
            <div class="logo">
                <img src="mylogo.png" alt="logoagency" width="75px" padding="1px">
            </div>
            <nav class="nav">
                <a href="index.php" class="nav-link">Accueil</a>
                <a href="destinations.php" class="nav-link">Destinations</a>
                <a href="reservation.php" class="nav-link">Réservations</a>
                <a href="location.php" class="nav-link active">Location</a>
                <a href="apropos.php" class="nav-link">À Propos</a>
                <a href="contact.php" class="nav-link">Contact</a>
            </nav>
        </div>
    </header>

    <!-- Hero Section Location -->
    <section class="location-hero">
        <div class="location-hero-content">
            <h1>Location de Véhicules Premium</h1>
            <p>Voitures de luxe, bus pour excursions et transferts aéroport</p>
        </div>
    </section>

    <!-- Contact Rapide (Gérant) -->
    <section class="quick-contact">
        <div class="container">
            <div class="contact-box">
                <h3>📞 Besoin de rapidité ?</h3>
                <p>Appelez directement le gérant</p>
                <a href="tel:+21622952529" class="phone-btn">+216 22 952 529 </a>
                <p class="contact-info">Réponse immédiate garantie</p>
            </div>
        </div>
    </section>

    <!-- Services de Location -->
    <section class="services-location">
        <div class="container">
            <h2>Nos Services</h2>
            <div class="services-grid">
                <!-- Voitures de Luxe -->
                <div class="service-card">
                    <div class="service-icon">🚗</div>
                    <h3>Voitures de Luxe</h3>
                    <ul>
                        <li>Ford, Hyundai</li>
                        <li>Chauffeur professionnel</li>
                        <li>Climatisation Premium</li>
                        <li>WiFi à bord</li>
                    </ul>
                    <p class="tarif">À partir de 250dt/jour</p>
                </div>

                <!-- Bus pour Excursions -->
                <div class="service-card">
                    <div class="service-icon">🚌</div>
                    <h3>Bus pour Excursions</h3>
                    <ul>
                        <li>20 à 50 places</li>
                        <li>Climatisation</li>
                        <li>Audio guide inclus</li>
                        <li>Assurance complète</li>
                    </ul>
                    <p class="tarif">À partir de 1000dt/jour</p>
                </div>

                <!-- Transfert Aéroport -->
                <div class="service-card">
                    <div class="service-icon">✈️</div>
                    <h3>Transfert Aéroport</h3>
                    <ul>
                        <li>Aéroport ↔ Hôtel</li>
                        <li>Accueil personnalisé</li>
                        <li>Bagage inclus</li>
                        <li>Ponctualité garantie</li>
                    </ul>
                    <p class="tarif">À partir de 120dt</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Calculateur de Budget -->
    <section class="budget-calculator">
        <div class="container">
            <h2>Calculez votre Budget</h2>
            <div class="calculator-box">
                <div class="calc-form">
                    <div class="form-group">
                        <label for="vehicleType">Type de véhicule :</label>
                        <select id="vehicleType">
                            <option value="0">-- Sélectionnez --</option>
                            <option value="voiture-luxe">Voiture de Luxe (250dt/jour)</option>
                            <option value="bus">Bus Excursion (1000dt/jour)</option>
                            <option value="transfert">Transfert Aéroport (120dt forfait)</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="distance">Distance (km) :</label>
                        <input type="number" id="distance" placeholder="Ex: 50" min="10">
                    </div>

                    <div class="form-group">
                        <label for="jours">Nombre de jours :</label>
                        <input type="number" id="jours" placeholder="Ex: 3" min="1" value="1">
                    </div>

                    <div class="form-group">
                        <label for="passagers">Nombre de passagers :</label>
                        <input type="number" id="passagers" placeholder="Ex: 4" min="1" value="1">
                    </div>

                    <button class="btn-calculate" onclick="calculerBudget()">Calculer le Budget</button>
                </div>

                <div class="calc-result">
                    <div id="resultBox" style="display: none;">
                        <h3>Récapitulatif</h3>
                        <div class="result-item">
                            <span>Véhicule sélectionné :</span>
                            <strong id="vehicleResult">-</strong>
                        </div>
                        <div class="result-item">
                            <span>Tarif de base :</span>
                            <strong id="baseRate">-</strong>
                        </div>
                        <div class="result-item">
                            <span>Distance :</span>
                            <strong id="distResult">-</strong>
                        </div>
                        <div class="result-item">
                            <span>Nombre de jours :</span>
                            <strong id="joursResult">-</strong>
                        </div>
                        <div class="result-item">
                            <span>Nombre de passagers :</span>
                            <strong id="passagersResult">-</strong>
                        </div>
                        <div class="result-separator"></div>
                        <div class="result-item total">
                            <span>Total estimé :</span>
                            <strong id="totalResult">-</strong>
                        </div>
                        <p class="result-note">*Prix TTC, assurance et carburant inclus</p>
                    </div>
                    <div id="emptyResult" class="empty-result">
                        Saisissez vos paramètres pour voir le devis
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Formulaire Excursion -->
    <section class="excursion-form-section">
        <div class="container">
            <h2>Organiser une Excursion</h2>
            <p class="section-subtitle">Remplissez ce formulaire avec les détails de votre séjour</p>

            <form id="excursionForm" class="excursion-form" onsubmit="submitExcursion(event)">
                <div class="form-row">
                    <div class="form-group">
                        <label for="nomClient">Nom complet *</label>
                        <input type="text" id="nomClient" required>
                    </div>
                    <div class="form-group">
                        <label for="emailClient">Email *</label>
                        <input type="email" id="emailClient" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="telephoneClient">Téléphone *</label>
                        <input type="tel" id="telephoneClient" required>
                    </div>
                    <div class="form-group">
                        <label for="hotel">Nom de l'hôtel *</label>
                        <input type="text" id="hotel" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="dateArrivee">Date d'arrivée *</label>
                        <input type="date" id="dateArrivee" required>
                    </div>
                    <div class="form-group">
                        <label for="dateDepart">Date de départ *</label>
                        <input type="date" id="dateDepart" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="nombrePersonnes">Nombre de personnes *</label>
                        <input type="number" id="nombrePersonnes" min="1" required>
                    </div>
                    <div class="form-group">
                        <label for="typeVehicule">Type de véhicule souhaité *</label>
                        <select id="typeVehicule" required>
                            <option value="">-- Sélectionnez --</option>
                            <option value="voiture-luxe">Voiture de Luxe</option>
                            <option value="bus">Bus pour groupe</option>
                            <option value="mixte">Mixte (voitures + bus)</option>
                        </select>
                    </div>
                </div>

                <div class="form-group full-width">
                    <label for="detailsExcursion">Détails de votre excursion / séjour *</label>
                    <textarea id="detailsExcursion" rows="6" placeholder="Décrivez vos activités, les lieux à visiter, les arrêts souhaités..." required></textarea>
                </div>

                <div class="form-group full-width">
                    <label for="demandes">Demandes spéciales</label>
                    <textarea id="demandes" rows="4" placeholder="Allergies, préférences, nécessités spéciales..."></textarea>
                </div>

                <div class="form-info">
                    <p><strong>⏱️ Délai de réponse :</strong> Nous vous répondrons par email/téléphone dans les <strong>2 heures maximum</strong></p>
                    <p><strong>📞 Ou appelez directement :</strong> <a href="tel:+21622952529">+216 22 952 529</a></p>
                </div>

                <button type="submit" class="btn-submit">Envoyer la demande</button>
            </form>

            <div id="successMessage" style="display: none;" class="success-message">
                <h3>✓ Demande envoyée avec succès !</h3>
                <p>Notre responsable vous contactera dans les <strong>2 heures</strong>.</p>
                <p>Vous pouvez aussi appeler directement : <strong>+216 22 952 529</strong></p>
            </div>
        </div>
    </section>

    <!-- Footer -->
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
