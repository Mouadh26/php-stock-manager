
CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL
);

CREATE TABLE brands (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL
);

CREATE TABLE produits (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    categorie_id INT,
    brand_id INT,
    size VARCHAR(50),
    couleur VARCHAR(50),
    prix_achat DECIMAL(10,2),
    prix_vente DECIMAL(10,2),
    quantite INT,
    FOREIGN KEY (categorie_id) REFERENCES categories(id),
    FOREIGN KEY (brand_id) REFERENCES brands(id)
);



CREATE TABLE ordres (
    id INT PRIMARY KEY AUTO_INCREMENT,
    date DATE NOT NULL,
    client_nom VARCHAR(100) NOT NULL,
    client_contact VARCHAR(50),
    remise DECIMAL(10,2) DEFAULT 0,
    grand_total DECIMAL(10,2) NOT NULL,
    montant_paye DECIMAL(10,2) NOT NULL,
    montant_du DECIMAL(10,2) NOT NULL
);

CREATE TABLE ordre_prod (
    order_prod_id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    rate DECIMAL(10,2) NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES ordres(id),
    FOREIGN KEY (product_id) REFERENCES produits(id)
);

CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(50) NOT NULL
);

INSERT INTO users (username, password) VALUES ('admin', '$2y$10$7aINQNtSKVI4NxjEYX2bNe1ml1W3D7lrWTmw3HmWvhDabf8QxA5He');
UPDATE users SET password = '$2y$10$EgABgxo1HHsUnL6P2NTX7u91zxqaxpJp2IIKuXIDOuA0qRWrY7XJ2' WHERE id = 2;
