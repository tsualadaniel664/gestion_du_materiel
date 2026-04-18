DROP DATABASE IF EXISTS gestion_du_materiel;
CREATE DATABASE  gestion_du_materiel;

-- **************************CREATION DEs TABLES****************************************

DROP TABLE IF EXISTS `inscription`;
CREATE TABLE inscription
(
    id INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
    matricule VARCHAR(255) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    nom VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    statut VARCHAR(255) NOT NULL UNIQUE,
    prenom VARCHAR(255) NOT NULL,
    telephone INT NOT NULL,
    photo varchar(255)
);

INSERT INTO `inscription` (`id`, `matricule`, `mot_de_passe`, `nom`, `email`, `statut`, `prenom`, `telephone`, `photo`) VALUES
(1, '25IS-HINTEL-GSI1849', '$2y$10$sVmqh4xykT5r8BUmP8ZP5u/BLAw36oG3l889q65iSPQs9nPYeIE7C', 'Alves', 'alves@gmail.com', 'administrateur', 'Daniel', 693778850, 'photo_67af1a0107ce28.35410548.jpg'),
(2, '25IS-HINTEL-GSI18495', '$2y$10$TU6V0Lo3U/itjJtqXND.rOcoD9eJQrx6swEH1seUjP0Ex0vGMfS3q', 'Danilo', 'daniloperira664.0@gmail.com', 'gerant_de_stock', ' Pereira', 691776146, 'photo_67af1a0107ce28.35410548.jpg');



DROP TABLE IF EXISTS `enregistrer_le_stock`;
CREATE TABLE enregistrer_le_stock
(
id INT(255) PRIMARY KEY NOT NULL AUTO_INCREMENT,
    nom_materiel VARCHAR(255) NOT NULL,
    date_entre DATE NOT NULL,
    quantite INT NOT NULL,
    categorie VARCHAR(255) NOT NULL,
    description VARCHAR(255) NOT NULL,
    statut ENUM('En stock', 'Stock Ecoulé', 'En maintenance') DEFAULT 'En stock'

); 

INSERT INTO `enregistrer_le_stock` (`id`, `nom_materiel`, `date_entre`, `quantite`, `categorie`, `description`, `statut`) VALUES
(1, 'Laptop', '2025-03-18', 28, 'Ordinateur Slime', 'HP 500Go/16Go', 'En stock'),
(2, 'Souris', '2025-03-18', 10, 'Souris Wifi', 'DELL', 'En stock');



DROP TABLE IF EXISTS `service`;
CREATE TABLE service
(
    id_service INT primary key AUTO_INCREMENT,
    nom_service VARCHAR(255) NOT NULL,
    description VARCHAR(255) NOT NULL
);


DROP TABLE IF EXISTS `fonction`;
CREATE TABLE fonction
(
    id_fonction INT primary key AUTO_INCREMENT,
    id_service INT NOT NULL,
    nom_fonction VARCHAR(255) NOT NULL,
    description VARCHAR(255) NOT NULL,
    FOREIGN KEY(id_service) REFERENCES service (id_service)
);





DROP TABLE IF EXISTS `personne`;
CREATE table personne
(
id_personne INT PRIMARY KEY AUTO_INCREMENT,
id_fonction INT NOT NULL ,
id_service INT NOT NULL,
id INT,
matricule VARCHAR(255) NOT NULL UNIQUE,
nom VARCHAR(255) NOT NULL,
telephone INT(255) NOT NULL,
email VARCHAR(255) NOT NULL UNIQUE,
photo VARCHAR(255),
FOREIGN KEY(id_fonction) REFERENCES fonction(id_fonction),
FOREIGN KEY(id_service) REFERENCES service(id_service),
FOREIGN key (id) REFERENCES enregistrer_le_stock (id)
);

-- INSERT INTO `personne` (`id_personne`, `id_fonction`, `id_service`, `matricule`, `nom`, `telephone`, `email`, `photo`) VALUES
-- (1, 2, 2, '25IS-HINTEL-GSI1849', 'Alves Daniel', 693778850, 'danielalves664.0@gmail.com', 'photo_67d9affd85ad65.03072826.jpg'),
-- (2, 3, 2, '20IS-HINTEL-GSI1849', 'Ornella', 691776146, 'ornella@gmail.com', 'photo_67d9b0748bce63.16807751.jpg'),
-- (3, 1, 1, '25IS-HINTEL-GSI18495', 'Arka', 67838383, 'arka@gmail.com', 'photo_67d9b0a205f9d4.16204771.jpg'),
-- (4, 4, 3, '29IS-HINTEL-GSI18495', 'Hagito', 654879065, 'hagito@gmail.com', 'photo_67d9b0e2417ac3.32104608.jpg');



DROP TABLE IF EXISTS `affecter`;
CREATE TABLE affecter (
id_materiel_affecte INT AUTO_INCREMENT PRIMARY key,
    id INT NOT NULL,
    id_personne INT NOT NULL,
    date_affectation date NOT NULL,
    duree INT NOT NULL,
    quantite INT NOT NULL,
    FOREIGN KEY(id) REFERENCES enregistrer_le_stock(id),
    FOREIGN KEY(id_personne) REFERENCES personne(id_personne)
);


-- SELECT p.nom
-- FROM personne p
-- WHERE p.id_personne NOT IN (SELECT id_personne FROM affecter);