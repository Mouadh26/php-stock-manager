// Récupérer l'ID de la commande depuis l'URL
const urlParams = new URLSearchParams(window.location.search);
const orderId = urlParams.get('id');

// Charger les données de la commande
async function loadOrderData() {
    if (!orderId) {
        alert('ID de la commande non spécifié');
        window.location.href = 'liste_commande.php';
        return;
    }

    try {
        const response = await fetch(`api/get_order.php?id=${orderId}`);
        const order = await response.json();
        
        // Remplir le formulaire avec les données de la commande
        document.getElementById('orderId').value = order.id;
        document.getElementById('orderDate').value = order.date;
        document.getElementById('clientName').value = order.client_nom;
        document.getElementById('clientContact').value = order.client_contact;
        document.getElementById('grandTotal').value = order.grand_total;
        document.getElementById('paidAmount').value = order.montant_paye;
        document.getElementById('dueAmount').value = order.montant_du;

    } catch (error) {
        console.error('Erreur:', error);
        alert('Erreur lors du chargement de la commande');
    }
}

// Calculer le montant dû
function calculateDueAmount() {
    const grandTotal = parseFloat(document.getElementById('grandTotal').value) || 0;
    const paidAmount = parseFloat(document.getElementById('paidAmount').value) || 0;
    const dueAmount = Math.max(0, grandTotal - paidAmount);
    document.getElementById('dueAmount').value = dueAmount.toFixed(2);
}

// Gérer la modification du montant payé
document.getElementById('paidAmount').addEventListener('input', calculateDueAmount);

// Gérer la soumission du formulaire
document.getElementById('editOrderForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const formData = {
        id: document.getElementById('orderId').value,
        date: document.getElementById('orderDate').value,
        client_nom: document.getElementById('clientName').value,
        client_contact: document.getElementById('clientContact').value,
        montant_paye: document.getElementById('paidAmount').value,
        montant_du: document.getElementById('dueAmount').value
    };

    try {
        const response = await fetch('api/update_order.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(formData)
        });

        if (response.ok) {
            alert('Commande modifiée avec succès!');
            window.location.href = 'liste_commande.php';
        } else {
            const data = await response.json();
            alert(data.error || 'Erreur lors de la modification de la commande');
        }
    } catch (error) {
        console.error('Erreur:', error);
        alert('Erreur lors de la modification de la commande');
    }
});

// Charger les données au chargement de la page
document.addEventListener('DOMContentLoaded', loadOrderData); 