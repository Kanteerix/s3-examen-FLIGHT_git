<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle tournée</title>
    <style>
    </style>
</head>
<body>
    <header>
        <div class="brand">Livraison moto</div>
    </header>
 
    <main>
        <div class="card">
            <h1>Nouvelle tournée</h1>
 
            <form method="post" action="">
                <label for="moto_id">Moto</label>
                <select name="moto_id" id="moto_id" required>
                    <option value="">-- Choisir --</option>
                    <?php foreach ($motos as $m) { ?>
                        <option value="<?= $m['id'] ?>"><?= $m['numero'] ?></option>
                    <?php } ?>
                </select>
 
                <label for="livreur_id">Livreur</label>
                <select name="livreur_id" id="livreur_id" required>
                    <option value="">-- Choisir --</option>
                    <?php foreach ($livreurs as $l) { ?>
                        <option value="<?= $l['id'] ?>"><?= $l['nom'] ?></option>
                    <?php } ?>
                </select>
 
                <label for="depot_id">Dépôt de départ (A)</label>
                <select name="depot_id" id="depot_id" required>
                    <option value="">-- Choisir --</option>
                    <?php foreach ($depots as $d) { ?>
                        <option value="<?= $d['id'] ?>"><?= $d['nom'] ?></option>
                    <?php } ?>
                </select>
 
                <label for="zone_id">Zone de livraison (B)</label>
                <select name="zone_id" id="zone_id" required>
                    <option value="">-- Choisir --</option>
                    <?php foreach ($zones as $z) { ?>
                        <option value="<?= $z['id'] ?>"><?= $z['nom'] ?></option>
                    <?php } ?>
                </select>
 
                <label for="date_debut">Date et heure de début</label>
                <input type="datetime-local" name="date_debut" id="date_debut" required>
 
                <label for="date_fin">Date et heure de fin</label>
                <input type="datetime-local" name="date_fin" id="date_fin" required>
 
                <label for="recette">Montant de la recette (Ar)</label>
                <input type="number" name="recette" id="recette" min="0" step="any" required>
 
                <label for="carburant">Montant du carburant (Ar)</label>
                <input type="number" name="carburant" id="carburant" min="0" step="any" required>
 
                <button type="submit">Enregistrer la tournée</button>
            </form>
        </div>
    </main>
</body>
</html>
 