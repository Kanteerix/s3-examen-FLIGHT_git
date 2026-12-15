<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle tournée</title>
    <style>
        :root {
            --bg: #0f1419;
            --panel: #1a2332;
            --text: #e7ecf3;
            --muted: #8b9bb4;
            --accent: #3d8bfd;
            --border: #2a3548;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.5;
            min-height: 100vh;
        }
        header {
            border-bottom: 1px solid var(--border);
            padding: 1rem 1.5rem;
            background: var(--panel);
        }
        header .brand { font-weight: 700; letter-spacing: 0.02em; }
        main { max-width: 720px; margin: 2rem auto; padding: 0 1.5rem; }
        .card {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 1rem;
        }
        h1 { margin-top: 0; font-size: 1.75rem; }
 
        form label { display: block; margin-top: 1rem; font-weight: 600; }
        form select, form input {
            width: 100%; padding: .55rem; margin-top: .3rem;
            background: #0b1018; color: var(--text);
            border: 1px solid var(--border); border-radius: 6px;
        }
        form button {
            margin-top: 1.5rem; width: 100%; padding: .7rem;
            background: var(--accent); color: #fff; border: 0;
            border-radius: 6px; cursor: pointer; font-size: 1rem;
        }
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
 