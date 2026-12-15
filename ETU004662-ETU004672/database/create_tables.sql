create database livraison;
use livraison;

CREATE TABLE motos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    numero VARCHAR(15) NOT NULL,
    versement_min DECIMAL(10, 2) NOT NULL DEFAULT 0
);

CREATE TABLE livreurs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(50) NOT NULL
);

CREATE TABLE depots (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(50) NOT NULL
);

CREATE TABLE zones (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(50) NOT NULL
);

-- Distance connue à l'avance
CREATE TABLE trajets (
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_depot INT NOT NULL, /*Depart */
    id_zone INT NOT NULL, /*Arrivee */
    distance_aller_km DECIMAL(10, 2) NOT NULL, /* = distance RETOUR */
    CONSTRAINT fk_trajet_depot FOREIGN KEY (id_depot) REFERENCES depots(id),
    CONSTRAINT fk_trajet_zone FOREIGN KEY (id_zone) REFERENCES zones(id)
);

CREATE TABLE tournees (
    id INT PRIMARY KEY AUTO_INCREMENT,
    
    id_moto INT NOT NULL, /* FK */
    id_livreur INT NOT NULL, /* FK */
    id_trajet INT NOT NULL, /* FK */

    date_debut DATETIME NOT NULL,
    date_fin DATETIME NOT NULL,
    
    mt_recette DECIMAL(10, 2) NOT NULL DEFAULT 0,
    mt_carburant DECIMAL(10, 2) NOT NULL DEFAULT 0,
    
    CONSTRAINT fk_tournee_moto FOREIGN KEY (id_moto) REFERENCES motos(id),
    CONSTRAINT fk_tournee_livreur FOREIGN KEY (id_livreur) REFERENCES livreurs(id),
    CONSTRAINT fk_tournee_trajet FOREIGN KEY (id_trajet) REFERENCES trajets(id)
); 

CREATE TABLE pannes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_moto INT NOT NULL,
    date_debut DATETIME NOT NULL,
    date_fin DATETIME NOT NULL,
    description VARCHAR(50),
    CONSTRAINT fk_panne_moto FOREIGN KEY (id_moto) REFERENCES motos(id)
);

CREATE TABLE taux_salaire (
    id INT PRIMARY KEY AUTO_INCREMENT,
    date_debut_effet DATE NOT NULL, 
    taux_inf DECIMAL(5, 2) NOT NULL, -- 0.08 pour 8%
    taux_sup_egal DECIMAL(5, 2) NOT NULL -- 0.25 pour 25%
);
