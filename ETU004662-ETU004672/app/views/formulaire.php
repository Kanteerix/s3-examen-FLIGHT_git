<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <header>

    </header>
    <main>
        <form action="" method="post">
            <!-- moto -->
            <label for="moto_id">Moto</label>
            <select name="moto_id" id="moto_id" required>
                <option value="">-- Choisir --</option>
                <?php foreach ($motos as $m): ?>
                    <option value="<?= $e($m['id']) ?>"><?= $e($m['immatriculation']) ?></option>
                <?php endforeach; ?>
            </select>

            <!-- Livreur -->
            <label for="livreur_id">Livreur</label>
            <select name="livreur_id" id="livreur_id" required>
                <option value="">-- Choisir --</option>
                <?php foreach ($livreurs as $l): ?>
                    <option value="<?= $e($l['id']) ?>"><?= $e(trim($l['nom'] . ' ' . ($l['prenom'] ?? ''))) ?></option>
                <?php endforeach; ?>
            </select>

            <!-- Depot de depart -->
            <label for="depot_id">Depot de depart (A)</label>
            <select name="depot_id" id="depot_id" required>
                <option value="">-- Choisir --</option>
                <?php foreach ($depots as $d): ?>
                    <option value="<?= $e($d['id']) ?>"><?= $e($d['nom']) ?></option>
                <?php endforeach; ?>
            </select>

            <!-- Zone -->
            <label for="zone_id">Zone de livraison (B)</label>
            <select name="zone_id" id="zone_id" required>
                <option value="">-- Choisir --</option>
                <?php foreach ($zones as $z): ?>
                    <option value="<?= $e($z['id']) ?>"><?= $e($z['nom']) ?></option>
                <?php endforeach; ?>
            </select>

            <!-- Date debut et fin -->
            <label for="date_debut">Date et heure de debut</label>
            <input type="datetime-local" name="date_debut" id="date_debut" required>
                    
            <label for="date_fin">Date et heure de fin</label>
            <input type="datetime-local" name="date_fin" id="date_fin" required>

            <!-- Recette -->
            <label for="recette">Montant de la recette (Ar)</label>
            <input type="number" name="recette" id="recette" min="0" step="1" required>
                   
            <!-- Carburant -->
            <label for="carburant">Montant du carburant (Ar)</label>
            <input type="number" name="carburant" id="carburant" min="0" step="1" required>

            <button type="submit">Enregistrer la tournee</button>
        </form>
    </main>
    <footer>

    </footer>
</body>
</html>