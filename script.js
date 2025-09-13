// Fonctions utilitaires
function showSection(sectionId) {
    document.querySelectorAll('.section').forEach(section => {
        section.classList.add('hidden');
    });
    document.getElementById(sectionId).classList.remove('hidden');
    
    // Mettre à jour le bouton actif
    updateActiveButton(sectionId);
}

// Ajouter cette fonction pour mettre à jour l'état actif des boutons
function updateActiveButton(sectionId) {
    // Retirer la classe active de tous les boutons
    document.querySelectorAll('nav button').forEach(button => {
        button.classList.remove('active');
    });

    // Ajouter la classe active au bouton correspondant à la section
    const buttonSelector = `nav button[onclick*="${sectionId}"]`;
    const activeButton = document.querySelector(buttonSelector);
    if (activeButton) {
        activeButton.classList.add('active');
    }
}

// Ajouter cette fonction pour gérer l'affichage du formulaire
function toggleProductForm() {
    const form = document.getElementById('productForm');
    if (form.classList.contains('form-hidden')) {
        form.classList.remove('form-hidden');
        form.classList.add('form-visible');
    } else {
        form.classList.remove('form-visible');
        form.classList.add('form-hidden');
        form.reset(); // Réinitialiser le formulaire quand on le cache
    }
}

// Gestion des produits
document.getElementById('productForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const productId = document.getElementById('productId').value;
    const formData = {
        id: productId,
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
            method: productId ? 'PUT' : 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(formData)
        });

        if (response.ok) {
            alert(productId ? 'Produit modifié avec succès!' : 'Produit ajouté avec succès!');
            document.getElementById('productForm').reset();
            document.getElementById('productForm').classList.remove('show');
            loadProducts(); // Recharger la liste des produits
        } else {
            alert('Erreur lors de l\'enregistrement');
        }
    } catch (error) {
        console.error('Erreur:', error);
        alert('Erreur lors de l\'enregistrement');
    }
});

// Fonction pour charger les produits
async function loadProducts() {
    try {
        // Afficher un message de chargement
        const tbody = document.querySelector('#productsTable tbody');
        tbody.innerHTML = '<tr><td colspan="9">Chargement des produits...</td></tr>';

        const response = await fetch('api/products.php');
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        const products = await response.json();
        
        console.log('Réponse du serveur:', products); // Débogage

        // Vérifier si nous avons une erreur
        if (products.error) {
            throw new Error(products.message || 'Erreur lors du chargement des produits');
        }

        // Vider le tableau
        tbody.innerHTML = '';

        // Si nous n'avons pas de produits
        if (!products.length) {
            tbody.innerHTML = '<tr><td colspan="9">Aucun produit trouvé</td></tr>';
            return;
        }

        // Afficher les produits
        products.forEach(product => {
            tbody.innerHTML += `
                <tr>
                    <td>${product.nom || ''}</td>
                    <td>${product.categorie_nom || '-'}</td>
                    <td>${product.brand_nom || '-'}</td>
                    <td>${product.size || '-'}</td>
                    <td>${product.couleur || '-'}</td>
                    <td>${product.prix_achat || '0'}</td>
                    <td>${product.prix_vente || '0'}</td>
                    <td>${product.quantite || '0'}</td>
                    <td>
                        <button onclick="editProduct(${product.id})" class="btn-edit">
                            <i class="fas fa-edit"></i> Modifier
                        </button>
                        <button onclick="deleteProduct(${product.id})" class="btn-delete">
                            <i class="fas fa-trash"></i> Supprimer
                        </button>
                    </td>
                </tr>
            `;
        });
    } catch (error) {
        console.error('Erreur lors du chargement des produits:', error);
        const tbody = document.querySelector('#productsTable tbody');
        tbody.innerHTML = `<tr><td colspan="9">Erreur: ${error.message}</td></tr>`;
    }
}

// Fonction pour basculer l'affichage du formulaire des catégories
function toggleCategoryForm() {
    const form = document.getElementById('categoryForm');
    if (form.classList.contains('form-hidden')) {
        form.classList.remove('form-hidden');
        form.classList.add('form-visible');
    } else {
        form.classList.remove('form-visible');
        form.classList.add('form-hidden');
        form.reset();
    }
}

// Fonction pour basculer l'affichage du formulaire des marques
function toggleBrandForm() {
    const form = document.getElementById('brandForm');
    if (form.classList.contains('form-hidden')) {
        form.classList.remove('form-hidden');
        form.classList.add('form-visible');
    } else {
        form.classList.remove('form-visible');
        form.classList.add('form-hidden');
        form.reset();
    }
}

// Modifier l'événement submit du formulaire des catégories
document.getElementById('categoryForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const formData = {
        nom: document.getElementById('categoryName').value.trim()
    };

    if (!formData.nom) {
        alert('Le nom de la catégorie est requis');
        return;
    }

    try {
        const response = await fetch('api/categories.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(formData)
        });
        const data = await response.json();
        
        if (data.error) {
            throw new Error(data.error);
        }
        
        if (response.ok) {
            await loadCategories();
            e.target.reset();
            toggleCategoryForm();
            alert('Catégorie ajoutée avec succès!');
        }
    } catch (error) {
        console.error('Erreur:', error);
        alert(error.message || 'Erreur lors de l\'ajout de la catégorie');
    }
});

// Modifier l'événement submit du formulaire des marques
document.getElementById('brandForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const formData = {
        nom: document.getElementById('brandName').value.trim()
    };

    if (!formData.nom) {
        alert('Le nom de la marque est requis');
        return;
    }

    try {
        const response = await fetch('api/brands.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(formData)
        });
        const data = await response.json();
        
        if (data.error) {
            throw new Error(data.error);
        }
        
        if (response.ok) {
            await loadBrands();
            e.target.reset();
            toggleBrandForm();
            alert('Marque ajoutée avec succès!');
        }
    } catch (error) {
        console.error('Erreur:', error);
        alert(error.message || 'Erreur lors de l\'ajout de la marque');
    }
});

async function loadCategories() {
    try {
        const response = await fetch('api/categories.php');
        const categories = await response.json();
        const tbody = document.querySelector('#categoriesTable tbody');
        tbody.innerHTML = '';
        
        categories.forEach(category => {
            tbody.innerHTML += `
                <tr>
                    <td>${category.nom}</td>
                    <td>
                        <button onclick="editCategory(${category.id})" class="btn-edit">
                            <i class="fas fa-edit"></i> Modifier
                        </button>
                        <button onclick="deleteCategory(${category.id})" class="btn-delete">
                            <i class="fas fa-trash"></i> Supprimer
                        </button>
                    </td>
                </tr>
            `;
        });

        // Mise à jour de la liste déroulante des catégories
        const select = document.getElementById('categorySelect');
        select.innerHTML = '<option value="">Sélectionner une catégorie</option>';
        categories.forEach(category => {
            select.innerHTML += `<option value="${category.id}">${category.nom}</option>`;
        });
    } catch (error) {
        console.error('Erreur:', error);
    }
}

// Fonction pour charger les marques dans la liste déroulante et dans le tableau
async function loadBrands() {
    try {
        const response = await fetch('api/brands.php');
        const brands = await response.json();
        const tbody = document.querySelector('#brandsTable tbody');
        tbody.innerHTML = '';
        
        brands.forEach(brand => {
            tbody.innerHTML += `
                <tr>
                    <td>${brand.nom}</td>
                    <td>
                        <button onclick="editBrand(${brand.id})" class="btn-edit">
                            <i class="fas fa-edit"></i> Modifier
                        </button>
                        <button onclick="deleteBrand(${brand.id})" class="btn-delete">
                            <i class="fas fa-trash"></i> Supprimer
                        </button>
                    </td>
                </tr>
            `;
        });

        // Mise à jour de la liste déroulante des marques
        const select = document.getElementById('brandSelect');
        select.innerHTML = '<option value="">Sélectionner une marque</option>';
        brands.forEach(brand => {
            select.innerHTML += `<option value="${brand.id}">${brand.nom}</option>`;
        });
    } catch (error) {
        console.error('Erreur:', error);
    }
}

// Fonction pour charger les marques dans la liste déroulante
async function loadBrandSelect() {
    try {
        const response = await fetch('api/brands.php');
        const brands = await response.json();
        const select = document.getElementById('brandSelect');
        select.innerHTML = '<option value="">Sélectionner une marque</option>';
        brands.forEach(brand => {
            select.innerHTML += `<option value="${brand.id}">${brand.nom}</option>`;
        });
    } catch (error) {
        console.error('Erreur:', error);
    }
}

// Chargement initial
document.addEventListener('DOMContentLoaded', () => {
    // Vérifier si un hash existe dans l'URL
    const hash = window.location.hash.substring(1);
    if (hash) {
        showSection(hash);
    } else {
        // Par défaut, montrer la section produits
        showSection('products');
    }
    
    loadProducts();
    loadCategories();
    loadBrands();
    loadOrders();
    loadBrandSelect();
    initializeTableScroll();
});

// Fonctions pour éditer une catégorie
async function editCategory(id) {
    try {
        const response = await fetch(`api/categories.php?id=${id}`);

        const category = await response.json();
        
        // Créer un formulaire de modification
        const newName = prompt('Modifier le nom de la catégorie:', category.nom);
        
        if (newName && newName !== category.nom) {
            const updateResponse = await fetch('api/categories.php', {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    id: id,
                    nom: newName
                })
            });
            
            if (updateResponse.ok) {
                loadCategories();
                alert('Catégorie modifiée avec succès!');
            }
        }
    } catch (error) {
        console.error('Erreur:', error);
        alert('Erreur lors de la modification de la catégorie');
    }
}

// Fonctions pour éditer une marque
async function editBrand(id) {
    try {
        const response = await fetch(`api/brands.php?id=${id}`);
        const brand = await response.json();
        
        // Créer un formulaire de modification
        const newName = prompt('Modifier le nom de la marque:', brand.nom);
        
        if (newName && newName !== brand.nom) {
            const updateResponse = await fetch('api/brands.php', {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    id: id,
                    nom: newName
                })
            });
            
            if (updateResponse.ok) {
                loadBrands();
                alert('Marque modifiée avec succès!');
            }
        }
    } catch (error) {
        console.error('Erreur:', error);
        alert('Erreur lors de la modification de la marque');
    }
}

// Fonction pour supprimer une catégorie
async function deleteCategory(id) {
    if (confirm('Êtes-vous sûr de vouloir supprimer cette catégorie?')) {
        try {
            const response = await fetch(`api/categories.php?id=${id}`, {
                method: 'DELETE'
            });
            const result = await response.json();
            
            if (response.ok) {
                loadCategories();
                alert('Catégorie supprimée avec succès!');
            } else {
                alert(result.error || 'Erreur lors de la suppression');
            }
        } catch (error) {
            console.error('Erreur:', error);
            alert('Erreur lors de la suppression de la catégorie');
        }
    }
}

// Fonction pour supprimer une marque
async function deleteBrand(id) {
    if (confirm('Êtes-vous sûr de vouloir supprimer cette marque?')) {
        try {
            const response = await fetch(`api/brands.php?id=${id}`, {
                method: 'DELETE'
            });
            const result = await response.json();
            
            if (response.ok) {
                loadBrands();
                alert('Marque supprimée avec succès!');
            } else {
                alert(result.error || 'Erreur lors de la suppression');
            }
        } catch (error) {
            console.error('Erreur:', error);
            alert('Erreur lors de la suppression de la marque');
        }
    }
}

// Ajouter la fonction de suppression
async function deleteProduct(id) {
    if (confirm('Êtes-vous sûr de vouloir supprimer ce produit?')) {
        try {
            const response = await fetch(`api/products.php?id=${id}`, {
                method: 'DELETE'
            });
            const result = await response.json();
            
            if (response.ok) {
                loadProducts();
                alert('Produit supprimé avec succès!');
            } else {
                alert(result.error || 'Erreur lors de la suppression');
            }
        } catch (error) {
            console.error('Erreur:', error);
            alert('Erreur lors de la suppression du produit');
        }
    }
}

// Ajouter cette fonction pour gérer le scroll horizontal des tableaux sur mobile
function initializeTableScroll() {
    const tables = document.querySelectorAll('table');
    tables.forEach(table => {
        const wrapper = document.createElement('div');
        wrapper.className = 'table-wrapper';
        table.parentNode.insertBefore(wrapper, table);
        wrapper.appendChild(table);
    });
}

// Fonction pour basculer l'affichage du formulaire des ordres
function toggleOrderForm() {
    const form = document.getElementById('orderForm');
    if (form.classList.contains('form-hidden')) {
        form.classList.remove('form-hidden');
        form.classList.add('form-visible');
        // Initialiser la date à aujourd'hui
        document.getElementById('orderDate').valueAsDate = new Date();
        // Charger les produits disponibles
        loadAvailableProducts();
    } else {
        form.classList.remove('form-visible');
        form.classList.add('form-hidden');
        form.reset();
    }
}

// Charger les produits disponibles
async function loadAvailableProducts() {
    try {
        const response = await fetch('api/products.php');
        const products = await response.json();
        const select = document.getElementById('productSelect');
        select.innerHTML = '<option value="">Sélectionner un produit</option>';
        
        // Filtrer les produits avec stock > 0
        products.filter(product => product.quantite > 0).forEach(product => {
            select.innerHTML += `<option value="${product.id}" 
                data-price="${product.prix_vente}"
                data-stock="${product.quantite}">
                ${product.nom} (Stock: ${product.quantite})
            </option>`;
        });
    } catch (error) {
        console.error('Erreur:', error);
    }
}

// Mettre à jour les détails du produit avec AJAX
function updateProductDetails(select) {
    const option = select.options[select.selectedIndex];
    if (option.value) {
        const productId = option.value;
        const price = option.dataset.price;
        const stock = option.dataset.stock;
        
        document.getElementById('rate').value = price;
        document.getElementById('quantity').max = stock;
        document.getElementById('stockAvailable').textContent = `Stock disponible: ${stock}`;
        
        // Réinitialiser la quantité à 1 et calculer le total via AJAX
        document.getElementById('quantity').value = 1;
        calculateTotal(productId, 1);
    } else {
        resetOrderForm();
    }
}

// Fonction pour réinitialiser le formulaire
function resetOrderForm() {
    document.getElementById('rate').value = '';
    document.getElementById('quantity').value = '';
    document.getElementById('total').value = '';
    document.getElementById('dueAmount').value = '';
    document.getElementById('stockAvailable').textContent = '';
}

// Calculer le total via AJAX
async function calculateTotal(productId, quantity) {
    try {
        const response = await fetch('api/calculate_total.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                product_id: productId,
                quantity: quantity
            })
        });

        if (response.ok) {
            const data = await response.json();
            document.getElementById('total').value = data.total.toFixed(2);
            updateDueAmount();
        }
    } catch (error) {
        console.error('Erreur:', error);
    }
}

// Mettre à jour le total en temps réel
async function updateTotal() {
    const productSelect = document.getElementById('productSelect');
    const quantity = document.getElementById('quantity').value;
    
    if (productSelect.value && quantity > 0) {
        try {
            const response = await fetch('api/calculate_total.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    product_id: productSelect.value,
                    quantity: quantity
                })
            });

            if (response.ok) {
                const data = await response.json();
                if (data.success) {
                    document.getElementById('total').value = data.total.toFixed(2);
                    updateDueAmount();
                }
            }
        } catch (error) {
            console.error('Erreur lors du calcul du total:', error);
        }
    } else {
        document.getElementById('total').value = '';
        document.getElementById('dueAmount').value = '';
    }
}

// Mettre à jour le montant dû
function updateDueAmount() {
    const total = parseFloat(document.getElementById('total').value) || 0;
    const paidAmount = parseFloat(document.getElementById('paidAmount').value) || 0;
    const dueAmount = total - paidAmount;
    
    document.getElementById('dueAmount').value = dueAmount.toFixed(2);
}

// Modifier la soumission du formulaire
document.getElementById('orderForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const formData = {
        date: document.getElementById('orderDate').value,
        client_nom: document.getElementById('clientName').value,
        client_contact: document.getElementById('clientContact').value,
        produit_id: document.getElementById('productSelect').value,
        quantite: document.getElementById('quantity').value,
        prix_unitaire: document.getElementById('rate').value,
        total: document.getElementById('total').value,
        montant_paye: document.getElementById('paidAmount').value,
        montant_du: document.getElementById('dueAmount').value
    };

    try {
        const response = await fetch('api/orders.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(formData)
        });

        if (response.ok) {
            loadProducts(); // Recharger les produits pour mettre à jour les quantités
            loadOrders();
            toggleOrderForm();
            alert('Ordre créé avec succès!');
        }
    } catch (error) {
        console.error('Erreur:', error);
        alert('Erreur lors de la création de l\'ordre');
    }
});

// Fonction pour éditer un produit
function editProduct(id) {
    // Rediriger vers la page d'édition avec l'ID du produit
    window.location.href = `edit-product.html?id=${id}`;
} 