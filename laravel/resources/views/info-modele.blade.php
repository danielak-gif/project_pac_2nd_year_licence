<x-app-layout>
    <div style="display: flex; flex-direction: column; align-items: center; justify-content: center;">
        <div><h2>Informations sur le modele de prédiction</h2></div>
        <div style="display: flex; flex-direction: column; align-items: center; justify-content: center;">
            <p>Le modèle utilisé est un algorithme de marchine learning (apprentissage supervisé)</p>
            <p>L'algorithme utilisé est la Regression Linéaire</p>
            <br><br><br>
            <h3> Définition </h3>
            <p style=" width : 50vw; "><strong>La régression Linéaire</strong> est une méthode statistique utilisée pour la relation entre une variable dépendante (ou variable cible) et une ou plusieure valeurs indépendantes (ou variables explicatives). Elle est largement utilisée en apprentissage supervisé pour résoudre des problèmes de régression, où l'objectif est de prédire une valeur continue</p>

            <br><br><br>
            <h3> Les performances de notre modèle de prédiction</h3>
            <ul style="display: flex; flex-direction: column; gap : 8px;">
                <li>Le modèle explique <strong>74%</strong> de la variable cible(Temps d'attente en rade).</li>
                <li>En moyenne, les prédictions du modèle s'écartent de <strong>3.18</strong> unités de la valeur réelle.</li>
                <li>L'erreur moyenne du modèle  représente <strong>15%</strong> de la valeur réelle.</li>
                <li>Le modèle fait quelques erreurs plus importantes dans certains cas mais sans déviation extrême.</li>
            </ul>
        </div>
    </div>
</x-app-layout>
