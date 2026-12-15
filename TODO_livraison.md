- structure : 
    - (ok-Princia) Structure MVC
    - (ok-Princia) Depot git
    - (ok-Princia) Projet Flight installe

- database : 
    - les tables (create_tables.sql):   
        - (ok-Fifaliana) livreurs, motos, depots, zones,
            trajets, tournee, panne, taux_salaire
    - les donnees de test (insert_data.sql)
        - au moins : 
            - (ok-Princia) 4 motos, 4 livreurs
            - (ok-Princia) 2 depots et 4 zones avec distance
            - (ok-Fifaliana) tournees
            - (ok-Fifaliana) cas particuliers
            - (ok-Fifaliana) pannes inserer
    - requetes (requetes.sql): 
        - liste par jour des motos et livreur + km effectues + mt_recette + mt_carburant
        - total mt_benefice par moto (recette - carburant)
        - total mt_benefice par jour
        - tournees les plus rentables

- affichage : 
    - tourneeForm.php :
        - (ok-Princia) formulaire de tournee (date et heure de debut,
        date et heure de fin, m_recette, mt_carburant)
        - controle des donnees inseres
    
- fonctions :


### A suivre : questions 5