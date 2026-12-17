PRAGMA foreign_keys = ON;
CREATE TABLE IF NOT EXISTS categorie (
 id INTEGER PRIMARY KEY AUTOINCREMENT,
 nom TEXT NOT NULL,
 description TEXT,
 image TEXT
);
CREATE TABLE IF NOT EXISTS produit (
 id INTEGER PRIMARY KEY AUTOINCREMENT,
 nom TEXT NOT NULL,
 prix REAL NOT NULL,
 description TEXT,
 photo TEXT NOT NULL,
 categorie_id INTEGER NOT NULL,
 FOREIGN KEY (categorie_id) REFERENCES categorie(id)
);
INSERT INTO categorie (nom, description, image)
SELECT 'Femmes', 'Des détails soignés, du jour au soir.', 'women-01.jpg'
WHERE NOT EXISTS (SELECT 1 FROM categorie WHERE nom = 'Femmes');
INSERT INTO categorie (nom, description, image)
SELECT 'Hommes', 'Des basiques solides et quelques audaces.', 'men-02.jpg'
WHERE NOT EXISTS (SELECT 1 FROM categorie WHERE nom = 'Hommes');
INSERT INTO categorie (nom, description, image)
SELECT 'Enfants', 'Confortable, résistant, prêt pour la récré.', 'kid-01.jpg'
WHERE NOT EXISTS (SELECT 1 FROM categorie WHERE nom = 'Enfants');
INSERT INTO produit (nom, prix, description, photo, categorie_id)
SELECT 'New Green Jacket',75.00,'Veste verte, coupe droite.','assets/images/women-01.jpg',id FROM categorie WHERE nom='Femmes'
AND NOT EXISTS (SELECT 1 FROM produit WHERE nom='New Green Jacket');
INSERT INTO produit (nom, prix, description, photo, categorie_id)
SELECT 'Classic Dress',45.00,'Robe simple, du jour au soir.','assets/images/women-02.jpg',id FROM categorie WHERE nom='Femmes'
AND NOT EXISTS (SELECT 1 FROM produit WHERE nom='Classic Dress');
INSERT INTO produit (nom, prix, description, photo, categorie_id)
SELECT 'Spring Collection',130.00,'Ensemble de printemps.','assets/images/women-03.jpg',id FROM categorie WHERE nom='Femmes'
AND NOT EXISTS (SELECT 1 FROM produit WHERE nom='Spring Collection');
INSERT INTO produit (nom, prix, description, photo, categorie_id)
SELECT 'Classic Spring',120.00,'Tenue de printemps.','assets/images/men-01.jpg',id FROM categorie WHERE nom='Hommes'
AND NOT EXISTS (SELECT 1 FROM produit WHERE nom='Classic Spring');
INSERT INTO produit (nom, prix, description, photo, categorie_id)
SELECT 'Air Force 1 X',90.00,'Une basket basse blanche, un contrepoint noir au talon et à la semelle. Simple à porter, facile à associer.','assets/images/men-02.jpg',id FROM categorie WHERE nom='Hommes'
AND NOT EXISTS (SELECT 1 FROM produit WHERE nom='Air Force 1 X');
INSERT INTO produit (nom, prix, description, photo, categorie_id)
SELECT 'Love Nana ''20',150.00,'Sweat à capuche.','assets/images/men-03.jpg',id FROM categorie WHERE nom='Hommes'
AND NOT EXISTS (SELECT 1 FROM produit WHERE nom='Love Nana ''20');
INSERT INTO produit (nom, prix, description, photo, categorie_id)
SELECT 'School Collection',80.00,'Tenue d’école.','assets/images/kid-01.jpg',id FROM categorie WHERE nom='Enfants'
AND NOT EXISTS (SELECT 1 FROM produit WHERE nom='School Collection');
INSERT INTO produit (nom, prix, description, photo, categorie_id)
SELECT 'Summer Cap',12.00,'Casquette d’été.','assets/images/kid-02.jpg',id FROM categorie WHERE nom='Enfants'
AND NOT EXISTS (SELECT 1 FROM produit WHERE nom='Summer Cap');
INSERT INTO produit (nom, prix, description, photo, categorie_id)
SELECT 'Classic Kid',30.00,'Tenue enfant, résistante.','assets/images/kid-03.jpg',id FROM categorie WHERE nom='Enfants'
AND NOT EXISTS (SELECT 1 FROM produit WHERE nom='Classic Kid');
