<x-app-layout>
<div class="dashboard-container">
    <!-- 1. En-tête -->
    <div class="dashboard-header">
        <h1 class="dashboard-title">Historique des traitements</h1>
        <div>
            <select class="filter-select">
                <option>Toutes les actions</option>
            </select>
            <select class="filter-select">
                <option>Tous les utilisateurs</option>
            </select>
        </div>
    </div>

    <!-- 2. Grille de statistiques -->
    <div class="stats-grid">
        <div class="stat-card">
            <p class="stat-label">Actions ce mois</p>
            <p class="stat-value">142</p>
        </div>
        <div class="stat-card">
            <p class="stat-label">Fichiers uploadés</p>
            <p class="stat-value">38</p>
        </div>
        <div class="stat-card">
            <p class="stat-label">Exports réalisés</p>
            <p class="stat-value">21</p>
        </div>
        <div class="stat-card">
            <p class="stat-label">Erreurs signalées</p>
            <p class="stat-value">4</p>
        </div>
    </div>

    <!-- 3. Tableau des traitements -->
    <div class="table-container">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>Date et heure</th>
                    <th>Utilisateur</th>
                    <th>Action</th>
                    <th>Détail</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="color: #9ca3af;">01 juil. 2026, 09:12</td>
                    <td>Agent K. Dossou</td>
                    <td>Upload fichier</td>
                    <td style="color: #d1d5db;">escales_juin2026.xlsx</td>
                    <td><span class="badge badge-success">Réussi</span></td>
                </tr>
                <tr>
                    <td style="color: #9ca3af;">30 juin 2026, 17:45</td>
                    <td>Agent K. Dossou</td>
                    <td>Export xlsx</td>
                    <td style="color: #d1d5db;">Période : aout 2025</td>
                    <td><span class="badge badge-success">Réussi</span></td>
                </tr>
                <tr>
                    <td style="color: #9ca3af;">30 juin 2026, 14:02</td>
                    <td>Administrateur</td>
                    <td>Upload fichier</td>
                    <td style="color: #d1d5db;">escales_mai2026.csv</td>
                    <td><span class="badge badge-warning">Partiel</span></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

</x-app-layout>