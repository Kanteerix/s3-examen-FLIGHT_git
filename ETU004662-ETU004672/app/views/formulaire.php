{% extends 'layout.twig' %}

{% block title %}Nouvelle tournée{% endblock %}

{% block head %}
<style nonce="{{ csp_nonce }}">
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
{% endblock %}

{% block body %}
<div class="card">
    <h1>Nouvelle tournée</h1>

    <form method="post" action="">
        <label for="moto_id">Moto</label>
        <select name="moto_id" id="moto_id" required>
            <option value="">-- Choisir --</option>
            {% for m in motos %}
                <option value="{{ m.id }}">{{ m.numero }}</option>
            {% endfor %}
        </select>

        <label for="livreur_id">Livreur</label>
        <select name="livreur_id" id="livreur_id" required>
            <option value="">-- Choisir --</option>
            {% for l in livreurs %}
                <option value="{{ l.id }}">{{ l.nom }}</option>
            {% endfor %}
        </select>

        <label for="depot_id">Dépôt de départ (A)</label>
        <select name="depot_id" id="depot_id" required>
            <option value="">-- Choisir --</option>
            {% for d in depots %}
                <option value="{{ d.id }}">{{ d.nom }}</option>
            {% endfor %}
        </select>

        <label for="zone_id">Zone de livraison (B)</label>
        <select name="zone_id" id="zone_id" required>
            <option value="">-- Choisir --</option>
            {% for z in zones %}
                <option value="{{ z.id }}">{{ z.nom }}</option>
            {% endfor %}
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
{% endblock %}
