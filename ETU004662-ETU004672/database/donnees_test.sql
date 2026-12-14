-- Donnees de test (a lancer apres base.sql)
INSERT INTO livreurs (nom) VALUES ('Rakoto'), ('Andria'), ('Soa');
INSERT INTO motos (numero, versement_min) VALUES ('1234 TBA', 30000), ('5678 TAB', 25000), ('9012 TBC', 20000);
INSERT INTO depots (nom) VALUES ('Depot Analakely'), ('Depot Ivandry');
INSERT INTO zones (nom) VALUES ('Analakely'), ('Ivandry'), ('Ankorondrano');
INSERT INTO trajets (id_depot, id_zone, distance_aller_km) VALUES
  (1, 1, 2.5), (1, 2, 7.0), (1, 3, 5.5),
  (2, 1, 7.0), (2, 2, 1.5), (2, 3, 4.0);
INSERT INTO taux_salaire (date_debut_effet, taux_inf, taux_sup_egal) VALUES ('2026-01-01', 0.08, 0.25);
