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



DROP TABLE IF EXISTS `service`;
CREATE TABLE service
(
    id_service INT primary key AUTO_INCREMENT,
    nom_service VARCHAR(255) NOT NULL,
    description VARCHAR(255) NOT NULL
);

-- INSERT INTO `service` (`id_service`, `nom_service`, `description`) VALUES
-- (1, 'dicipline', 'charger de l\'ordre'),
-- (2, 'Scolarité ', 'gérer  du campus'),
-- (3, 'Hygiène ', 'Gérer la salubrité ');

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



corrige cette requete "
$equipement = "SELECT P.nom, E.nom_materiel, A.date_affectation, A.quantite
FROM personne P, enregistrer_le_stock E, affecter A
WHERE A.id = E.id
AND A.id_personne = p.id_personne
AND p.id_personne = $cpt
AND (SELECT COUNT(*) quantite FROM affecter WHERE nom_materiel = nom_materiel)";
$reult_equipement = $connexion->query($equipement);" de telle sorte que:
affiche dans la colone materiel l'ensemble de materiel affecte a une personne ainsi que les quantites
NB: tu prendra en compte les details suivant:
- ne pas afficher un meme materiel( latop 12, laptop 1) deux fois ( si il y a dans chez une personne par exemple laptop plusiers affecte plusiers fois, tu affichera laptop une seul fois et tu sommera les quantites totale).






j'ai deux tables, une table personne, et une table materiel
je veux que tu selectionne et affiche  par personne  la quantite de materiel par materiel\





SELECT p.nom AS nom_personne,
e.nom_materiel AS materiel,
e.quantite AS quntite
FROM personne p
JOIN enregistrer_le_stock e 
ON p.id = e.id
ORDER BY p.nom;



SELECT p.nom, e.nom_materiel, e.quantite
FROM personne p
JOIN enregistrer_le_stock e 
ON p.id = e.id
ORDER BY p.nom;


SELECT p.nom AS nom_personne,
e.nom_materiel AS materiel,
SUM(e.quantite) AS quantite_totale
FROM personne p 
JOIN enregistrer_le_stock e ON p.id = e.id 
GROUP BY p.nom, e.nom_materiel;



SELECT
    p.nom AS Nom_Personne,
    e.nom_materiel AS Nom_Materiel,
    SUM(a.quantite) AS Quantite_Totale_Affectee
FROM
    affecter a
JOIN
    personne p ON a.id_personne = p.id_personne
JOIN
    enregistrer_le_stock e ON a.id = e.id
GROUP BY
    p.nom,
    e.nom_materiel
ORDER BY
    p.nom,
    e.nom_materiel;