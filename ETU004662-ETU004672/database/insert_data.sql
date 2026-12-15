-- Donnees de test (a lancer apres base.sql)
INSERT INTO livreurs (nom) VALUES 
  ('Rakoto'),
  ('Andria'),
  ('Soa'),
  ('Ndriana');

INSERT INTO motos (numero, versement_min) VALUES 
  ('1234 TBA', 30000),
  ('5678 TAB', 25000),
  ('9012 TBC', 20000),
  ('4589 TAA', 15000);

INSERT INTO depots (nom) VALUES 
  ('Depot Analakely'), 
  ('Depot Ivandry');

INSERT INTO zones (nom) VALUES
  ('Analakely'), 
  ('Ivandry'), 
  ('Ankorondrano'),
  ('Andoharanofotsy'),
  ('Antanimena'),
  ('Tanjombato'),
  ('Mahamasina'),
  ('Ivato'),
  ('Antaninarenina'),
  ('Anjomakely'),
  ('Andohatapenaka'),
  ('Ambohimanarina'),
  ('By-Pass'),
  ('Andohalo');

INSERT INTO trajets (id_depot, id_zone, distance_aller_km) VALUES
  (1, 1, 2.5), (1, 2, 7.0), (1, 3, 5.5),
  (2, 1, 7.0), (2, 2, 1.5), (2, 3, 4.0);

INSERT INTO tournees (id_moto, id_livreur, id_trajet, date_debut, 
  date_fin, mt_recette, mt_carburant) VALUES

  (1, 1, 1, '2026-09-12T12:00:00', '2026-09-12T12:30:07', 15000,5000),
  (1, 3, 4, '2026-09-12T13:00:00', '2026-09-12T13:30:00', 15800,4000),
  (2, 3, 1, '2026-09-12T14:00:00', '2026-09-12T14:30:45', 17000,5000),
  (2, 1, 3, '2026-09-13T15:00:00', '2026-09-12T15:45:45', 15000,3000),
  (3, 1, 2, '2026-10-02T12:00:00', '2026-10-02T12:40:00', 35000,5000),
  (1, 4, 5, '2026-10-12T16:00:00', '2026-10-12T16:50:00', 20000,5000),
  (3, 1, 1, '2026-11-02T13:30:00', '2026-11-02T18:30:00', 45000,10000),
  (1, 4, 3, '2026-12-02T13:30:00', '2026-12-02T13:50:50', 15000,5000),
  (1, 1, 2, '2026-12-10T13:30:00', '2026-12-10T13:30:07', 25000,4000),
  (4, 3, 6, '2026-12-15T14:00:00', '2026-12-15T16:15:10', 25000,5000);

INSERT INTO pannes(id_moto, date_debut, date_fin) VALUES
  (1, '2026-09-12T13:00:00', '2026-09-27T09:40:00'),
  (4, '2026-12-12T15:20:00', '2026-12-13T09:40:00'),
  (2, '2026-09-13T16:00:00', '2026-11-09T07:20:00');

INSERT INTO taux_salaire (date_debut_effet, taux_inf, taux_sup_egal) VALUES 
  ('2026-01-01', 0.08, 0.25);
