// Récupérer l'ID du produit depuis l'URL
const urlParams = new URLSearchParams(window.location.search);
const productId = urlParams.get('id');
console.log('ID du produit:', productId);

// Charger les données du produit
async function loadProductData() {
    if (!productId) {
        alert('ID du produit non spécifié');
        window.location.href = 'index.html#products';
        return;
    }

    try {
        const response = await fetch(`api/products.php?id=${productId}`);
        const product = await response.json();
        
        // Remplir le formulaire avec les données du produit
        document.getElementById('productId').value = product.id;
        document.getElementById('productName').value = product.nom;
        document.getElementById('size').value = product.size;
        document.getElementById('color').value = product.couleur;
        document.getElementById('buyPrice').value = product.prix_achat;
        document.getElementById('sellPrice').value = product.prix_vente;
        document.getElementById('quantity').value = product.quantite;

        // Charger les catégories et marques et sélectionner les bonnes valeurs
        await loadCategories(product.categorie_id);
        await loadBrands(product.brand_id);
    } catch (error) {
        console.error('Erreur:', error);
        alert('Erreur lors du chargement du produit');
    }
}

// Charger les catégories
async function loadCategories(selectedId) {
    try {
        const response = await fetch('api/categories.php');
        const categories = await response.json();
        const select = document.getElementById('categorySelect');
        select.innerHTML = '<option value="">Sélectionner une catégorie</option>';
        categories.forEach(category => {
            select.innerHTML += `<option value="${category.id}" ${category.id == selectedId ? 'selected' : ''}>${category.nom}</option>`;
        });
    } catch (error) {
        console.error('Erreur:', error);
        alert('Erreur lors du chargement des catégories');
    }
}

// Charger les marques
async function loadBrands(selectedId) {
    try {
        const response = await fetch('api/brands.php');
        const brands = await response.json();
        const select = document.getElementById('brandSelect');
        select.innerHTML = '<option value="">Sélectionner une marque</option>';
        brands.forEach(brand => {
            select.innerHTML += `<option value="${brand.id}" ${brand.id == selectedId ? 'selected' : ''}>${brand.nom}</option>`;
        });
    } catch (error) {
        console.error('Erreur:', error);
        alert('Erreur lors du chargement des marques');
    }
}

// Gérer la soumission du formulaire
document.getElementById('editProductForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const formData = {
        id: document.getElementById('productId').value,
        nom: document.getElementById('productName').value,
        categorie_id: document.getElementById('categorySelect').value,
        brand_id: document.getElementById('brandSelect').value,
        size: document.getElementById('size').value,
        couleur: document.getElementById('color').value,
        prix_achat: document.getElementById('buyPrice').value,
        prix_vente: document.getElementById('sellPrice').value,
        quantite: document.getElementById('quantity').value
    };

    try {
        const response = await fetch('api/products.php', {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(formData)
        });

        if (response.ok) {
            alert('Produit modifié avec succès!');
            window.location.href = 'index.html#products';
        } else {
            const data = await response.json();
            alert(data.error || 'Erreur lors de la modification du produit');
        }
    } catch (error) {
        console.error('Erreur:', error);
        alert('Erreur lors de la modification du produit');
    }
});

// Charger les données au chargement de la page
document.addEventListener('DOMContentLoaded', loadProductData); 