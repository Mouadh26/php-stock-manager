document.addEventListener('DOMContentLoaded', function() {
    loadStats();
    initializeCalendar();
    const currentPage = window.location.pathname.split('/').pop();
    const dropdownLinks = document.querySelectorAll('.dropdown-content a');
    
    dropdownLinks.forEach(link => {
        if (link.getAttribute('href') === currentPage) {
            link.classList.add('active');
            link.closest('.dropdown').querySelector('.dropbtn').classList.add('active');
        }
    });
});

async function loadStats() {
    try {
        const response = await fetch('api/stats.php');
        const stats = await response.json();
        
        // Mettre à jour les compteurs existants
        document.getElementById('totalProducts').textContent = stats.totalProducts;
        document.getElementById('totalOrders').textContent = stats.totalOrders;
        document.getElementById('lowStock').textContent = stats.outOfStock;
        
        // Formater et afficher le crédit
        const creditAmount = parseFloat(stats.totalCredit).toLocaleString('fr-FR', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
        document.getElementById('credit').textContent = creditAmount + ' DA';
        
        // Formater et afficher le chiffre d'affaires
        const revenueAmount = parseFloat(stats.totalRevenue).toLocaleString('fr-FR', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
        document.getElementById('revenue').textContent = revenueAmount + ' DA';
        
        // Formater et afficher le profit
        const profitAmount = parseFloat(stats.totalProfit).toLocaleString('fr-FR', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
        document.getElementById('profit').textContent = profitAmount + ' DA';
        
    } catch (error) {
        console.error('Erreur lors du chargement des statistiques:', error);
    }
}

function initializeCalendar() {
    const calendar = document.querySelector('.calendar-grid');
    const currentMonthDisplay = document.querySelector('.current-month');
    const today = new Date();
    let currentMonth = today.getMonth();
    let currentYear = today.getFullYear();

    function renderCalendar() {
        calendar.innerHTML = '';
        
        // Ajouter les en-têtes des jours
        const days = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
        days.forEach(day => {
            const dayHeader = document.createElement('div');
            dayHeader.className = 'header';
            dayHeader.textContent = day;
            calendar.appendChild(dayHeader);
        });

        // Obtenir le premier jour du mois
        const firstDay = new Date(currentYear, currentMonth, 1);
        const lastDay = new Date(currentYear, currentMonth + 1, 0);
        
        // Ajouter les jours du mois précédent
        const firstDayIndex = firstDay.getDay();
        for (let i = firstDayIndex; i > 0; i--) {
            const dayElement = document.createElement('div');
            dayElement.className = 'day other-month';
            const day = new Date(currentYear, currentMonth, 1 - i);
            dayElement.textContent = day.getDate();
            calendar.appendChild(dayElement);
        }

        // Ajouter les jours du mois actuel
        for (let i = 1; i <= lastDay.getDate(); i++) {
            const dayElement = document.createElement('div');
            dayElement.className = 'day';
            if (i === today.getDate() && currentMonth === today.getMonth() && currentYear === today.getFullYear()) {
                dayElement.classList.add('today');
            }
            dayElement.textContent = i;
            calendar.appendChild(dayElement);
        }

        // Mettre à jour l'affichage du mois
        const months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
        currentMonthDisplay.textContent = `${months[currentMonth]} ${currentYear}`;
    }

    // Gestionnaires d'événements pour la navigation
    document.querySelector('.prev-month').addEventListener('click', () => {
        currentMonth--;
        if (currentMonth < 0) {
            currentMonth = 11;
            currentYear--;
        }
        renderCalendar();
    });

    document.querySelector('.next-month').addEventListener('click', () => {
        currentMonth++;
        if (currentMonth > 11) {
            currentMonth = 0;
            currentYear++;
        }
        renderCalendar();
    });

    document.querySelector('.today').addEventListener('click', () => {
        currentMonth = today.getMonth();
        currentYear = today.getFullYear();
        renderCalendar();
    });

    // Rendu initial du calendrier
    renderCalendar();
}

// Fonction pour le menu déroulant
function toggleDropdown() {
    document.getElementById("ordreDropdown").classList.toggle("show");
}

// Fermer le menu déroulant si l'utilisateur clique en dehors
window.onclick = function(event) {
    if (!event.target.matches('.dropbtn') && !event.target.closest('.dropbtn')) {
        var dropdowns = document.getElementsByClassName("dropdown-content");
        for (var i = 0; i < dropdowns.length; i++) {
            var openDropdown = dropdowns[i];
            if (openDropdown.classList.contains('show')) {
                openDropdown.classList.remove('show');
            }
        }
    }
} 