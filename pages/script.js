// ==================== CAROUSEL ==================== 
let slideIndex = 0;
showSlide(slideIndex);

function changeSlide(n) {
    showSlide(slideIndex += n);
}

function showSlide(n) {
    const slides = document.querySelectorAll('.slide');
    if (slides.length === 0) return;
    
    if (n >= slides.length) {
        slideIndex = 0;
    }
    if (n < 0) {
        slideIndex = slides.length - 1;
    }
    slides.forEach(slide => slide.style.display = 'none');
    if (slides[slideIndex]) {
        slides[slideIndex].style.display = 'flex';
    }
}

// Auto slide every 5 seconds
setInterval(() => changeSlide(1), 5000);

// ==================== DESTINATIONS DATA ==================== 
const destinations = [
    {
        id: 1,
        name: "Paris, France",
        type: "culture",
        image: "images/paris.jpg",
        description: "Découvrez la Ville Lumière avec la Tour Eiffel et les musées prestigieux.",
        price: 4100,
        duration: "5 jours",
        activities: "Musées, Restaurants, Monuments"
    },
    {
        id: 2,
        name: "Bali, Indonésie",
        type: "beach",
        image: "images/bali.jpg",
        description: "Plages paradisiaques et temples mystiques dans un cadre tropical.",
        price: 5000,
        duration: "7 jours",
        activities: "Plages, Temples, Spa"
    },
    {
        id: 3,
        name: "Maldives",
        type: "luxury",
        image: "images/maldives.jpg",
        description: "Luxe ultime avec bungalows sur l'eau et récifs coralliens spectaculaires.",
        price: 8000,
        duration: "10 jours",
        activities: "Plongée, Spa, Repos"
    },
    {
        id: 4,
        name: "Tokyo, Japon",
        type: "culture",
        image: "images/tokyo.jpg",
        description: "Mélange fascinant de tradition et de modernité au cœur du Japon.",
        price: 10000,
        duration: "6 jours",
        activities: "Temples, Restaurants, Shopping"
    },
   {
        id: 5,
        name: "Istanbul, Turquie",
        type: "culture",
        image: "images/istanbul.jpg",
        description: "Explorez la rencontre entre l'Orient et l'Occident, mosquées historiques et marchés animés.",
        price: 500,
        duration: "6 jours",
        activities: "Mosquées, Bazar, Croisière sur le Bosphore"
    },
      {
        id: 6,
        name: "Rome, Italie",
        type: "culture",
        image: "images/rome.jpg",
        description: "Voyagez au cœur de l'histoire avec le Colisée, le Vatican et les places emblématiques.",
        price: 3800,
        duration: "5 jours",
        activities: "Monuments, Musées, Gastronomie"
    },
      {
        id: 7,
        name: "Égypte",
        type: "adventure",
        image: "images/egypt.jpg",
        description: "Découvrez les pyramides, le Nil et les trésors antiques du pays des pharaons.",
        price: 1500,
        duration: "7 jours",
        activities: "Pyramides, Croisière sur le Nil, Musées"
    }
];

// ==================== RENDER DESTINATIONS ==================== 
function renderDestinations(filtered = destinations) {
    const grid = document.getElementById('destinationsGrid');
    if (!grid) return;

    grid.innerHTML = filtered.map(dest => `
        <div class="destination-card" onclick="openModal(${dest.id})">
            <img src="${dest.image}" alt="${dest.name}">
            <div class="destination-info">
                <h3>${dest.name}</h3>
                <p>${dest.description}</p>
                <div class="destination-type">${dest.type}</div>
                <div class="destination-price">À partir de ${dest.price}€</div>
            </div>
        </div>
    `).join('');
}

// Initialize destinations on page load
if (document.getElementById('destinationsGrid')) {
    renderDestinations();
}

// ==================== FILTER DESTINATIONS ==================== 
function filterDestinations() {
    const typeFilter = document.getElementById('typeFilter')?.value || '';
    const budgetFilter = parseInt(document.getElementById('budgetFilter')?.value || 5000);

    if (document.getElementById('budgetValue')) {
        document.getElementById('budgetValue').textContent = budgetFilter + '€';
    }

    const filtered = destinations.filter(dest => {
        const typeMatch = !typeFilter || dest.type === typeFilter;
        const budgetMatch = dest.price <= budgetFilter;
        return typeMatch && budgetMatch;
    });

    renderDestinations(filtered);
}

// ==================== MODAL FUNCTIONS ==================== 
function openModal(id) {
    const dest = destinations.find(d => d.id === id);
    if (!dest) return;

    document.getElementById('modalTitle').textContent = dest.name;
    document.getElementById('modalImage').src = dest.image;
    document.getElementById('modalDescription').textContent = dest.description;
    document.getElementById('modalPrice').textContent = dest.price + '€';
    document.getElementById('modalDuration').textContent = dest.duration;
    document.getElementById('modalActivities').textContent = dest.activities;

    document.getElementById('modal').style.display = 'block';
}

function closeModal() {
    document.getElementById('modal').style.display = 'none';
}

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById('modal');
    if (modal && event.target === modal) {
        modal.style.display = 'none';
    }
}

// ==================== RESERVATION FORM ==================== 
async function submitReservation(event) {
    event.preventDefault();

    // Récupérer les valeurs du formulaire
    const formData = new FormData();
    formData.append('destination', document.getElementById('destination').value);
    formData.append('departDate', document.getElementById('departDate').value);
    formData.append('returnDate', document.getElementById('returnDate').value);
    formData.append('passengers', document.getElementById('passengers').value);
    formData.append('travelType', document.getElementById('travelType').value);
    formData.append('firstName', document.getElementById('firstName').value);
    formData.append('lastName', document.getElementById('lastName').value);
    formData.append('email', document.getElementById('email').value);
    formData.append('phone', document.getElementById('phone').value);
    formData.append('address', document.getElementById('address').value);
    formData.append('remarks', document.getElementById('remarks').value);

    try {
        // Envoyer les données au fichier PHP via une requête POST
        const reponse = await fetch('http://localhost:8080/Travel_Agency/pages/traitement_reservation.php', {
            method: 'POST',
            body: formData
        });

        // Lire la réponse JSON retournée par PHP
        const resultat = await reponse.json();

        if (resultat.succes) {
            // Afficher le résumé de succès
            document.getElementById('reservationForm').style.display = 'none';
            document.getElementById('summary').style.display = 'block';
            document.getElementById('summaryContent').innerHTML = `
                <p style="color: green; font-size: 18px;">✅ ${resultat.message}</p>
                <p><strong>Destination :</strong> ${document.getElementById('destination').value}</p>
                <p><strong>Passagers :</strong> ${document.getElementById('passengers').value}</p>
                <p><strong>Départ :</strong> ${document.getElementById('departDate').value}</p>
                <p><strong>Retour :</strong> ${document.getElementById('returnDate').value}</p>
            `;
        } else {
            // Afficher les erreurs retournées par PHP
            alert("Erreurs :\n" + resultat.erreurs.join("\n"));
        }
    } catch (erreur) {
        alert("Erreur de connexion au serveur. Vérifiez que XAMPP est démarré.");
        console.error(erreur);
    }
}

function editReservation() {
    document.getElementById('reservationForm').style.display = 'block';
    document.getElementById('summary').style.display = 'none';
}

function confirmPayment() {
    alert('Redirection vers la plateforme de paiement sécurisée...\n\nVotre réservation a été confirmée!');
    // In a real application, redirect to payment gateway
}

// ==================== CONTACT FORM ==================== 
async function submitContact(event) {
    event.preventDefault();

    const formData = new FormData();
    formData.append('contactName', document.getElementById('contactName').value);
    formData.append('contactEmail', document.getElementById('contactEmail').value);
    formData.append('contactSubject', document.getElementById('contactSubject').value);
    formData.append('contactMessage', document.getElementById('contactMessage').value);

    try {
        const reponse = await fetch('http://localhost:8080/Travel_Agency/pages/traitement_contact.php', {
            method: 'POST',
            body: formData
        });

        const resultat = await reponse.json();

        if (resultat.succes) {
            alert(resultat.message);
            document.getElementById('contactForm').reset();
        } else {
            alert("Erreurs :\n" + resultat.erreurs.join("\n"));
        }
    } catch (erreur) {
        console.error("Erreur :", erreur);
    }
}

// ==================== SMOOTH SCROLL FOR LINKS ==================== 
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({ behavior: 'smooth' });
        }
    });
});

// ==================== FORM VALIDATION ==================== 
function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

// ==================== PAGE LOAD INITIALIZATION ==================== 
document.addEventListener('DOMContentLoaded', () => {
    console.log('Site Voyages du Monde chargé avec succès');
});
/* ==================== LOCATION PAGE - CALCULATOR ==================== */

function calculerBudget() {
  const vehicleType = document.getElementById("vehicleType").value
  const distance = Number.parseFloat(document.getElementById("distance").value) || 0
  const jours = Number.parseInt(document.getElementById("jours").value) || 1
  const passagers = Number.parseInt(document.getElementById("passagers").value) || 1

  if (vehicleType === "0") {
    alert("Veuillez sélectionner un type de véhicule")
    return
  }

  if (distance === 0 && vehicleType !== "transfert") {
    alert("Veuillez entrer une distance")
    return
  }

  let baseRate = 0
  let vehicleLabel = ""
  let calculation = 0

  switch (vehicleType) {
    case "voiture-luxe":
      vehicleLabel = "Voiture de Luxe"
      baseRate = 80
      // 80€/jour + 0.50€/km
      calculation = baseRate * jours + distance * 0.5
      break
    case "bus":
      vehicleLabel = "Bus pour Excursion"
      baseRate = 200
      // 200€/jour + 1€/km
      calculation = baseRate * jours + distance * 1
      break
    case "transfert":
      vehicleLabel = "Transfert Aéroport"
      baseRate = 45
      // Prix forfaitaire
      calculation = baseRate
      break
  }

  // Appliquer une réduction si plus de passagers
  if (passagers > 2) {
    calculation = calculation * 0.95 // 5% de réduction pour plus de 2 passagers
  }

  // Afficher les résultats
  document.getElementById("vehicleResult").textContent = vehicleLabel
  document.getElementById("baseRate").textContent = baseRate.toFixed(2) + "€"
  document.getElementById("distResult").textContent = distance + " km"
  document.getElementById("joursResult").textContent = jours + " jour(s)"
  document.getElementById("passagersResult").textContent = passagers + " personne(s)"
  document.getElementById("totalResult").textContent = calculation.toFixed(2) + "€"

  document.getElementById("resultBox").style.display = "block"
  document.getElementById("emptyResult").style.display = "none"

  console.log("[v0] Budget calculé:", { vehicleType, distance, jours, passagers, calculation })
}

/* ==================== LOCATION PAGE - FORM SUBMISSION ==================== */

async function submitExcursion(event) {
    event.preventDefault();

    const formData = new FormData();
    formData.append('nomClient', document.getElementById('nomClient').value);
    formData.append('emailClient', document.getElementById('emailClient').value);
    formData.append('telephoneClient', document.getElementById('telephoneClient').value);
    formData.append('hotel', document.getElementById('hotel').value);
    formData.append('dateArrivee', document.getElementById('dateArrivee').value);
    formData.append('dateDepart', document.getElementById('dateDepart').value);
    formData.append('nombrePersonnes', document.getElementById('nombrePersonnes').value);
    formData.append('typeVehicule', document.getElementById('typeVehicule').value);
    formData.append('detailsExcursion', document.getElementById('detailsExcursion').value);
    formData.append('demandes', document.getElementById('demandes').value);

    try {
        const reponse = await fetch('http://localhost:8080/Travel_Agency/pages/traitement_excursion.php', {
            method: 'POST',
            body: formData
        });
        const resultat = await reponse.json();

        if (resultat.succes) {
            document.getElementById('excursionForm').style.display = 'none';
            document.getElementById('successMessage').style.display = 'block';
        } else {
            alert("Erreurs :\n" + resultat.erreurs.join("\n"));
        }
    } catch (erreur) {
        console.error("Erreur :", erreur);
    }
}

// Permettre les calculs en temps réel lors de la modification des champs
document.addEventListener("DOMContentLoaded", () => {
  const inputs = document.querySelectorAll("#vehicleType, #distance, #jours, #passagers")
  inputs.forEach((input) => {
    input.addEventListener("change", () => {
      if (document.getElementById("vehicleType").value !== "0") {
        calculerBudget()
      }
    })
    input.addEventListener("input", () => {
      if (document.getElementById("vehicleType").value !== "0") {
        calculerBudget()
      }
    })
  })
})
