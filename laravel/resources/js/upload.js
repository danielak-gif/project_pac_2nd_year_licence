document.addEventListener('DOMContentLoaded', () =>{
const uploadForm = document.getElementById('uploadfile');

if (uploadForm) {
    uploadForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        console.log('Formulaire intercepté');

        const myBox = new FormData(uploadForm);

        try {
            const response = await fetch('api/sending_file', {
                method: 'POST',
                body: myBox
            });
            const tab = await response.json();
            console.log('La table est bien reçue :', tab);

            // 1. Définition des champs attendus
            const expectedFields = [
                { key: "numero_escale", label: "numero_escale" },
                { key: "numero_IMO", label: "Numero_IMO" },
                { key: "type_navire", label: "Type_Navire" },
                { key: "volume_marchandise", label: "Volume_Marchandise" },
                { key: "nationalite_pavillon", label: "Nationalite_Pavillon" },
                { key: "type_cargaison", label: "Type_Cargaison" },
                { key: "agent_maritime", label: "Agent_Maritime" },
                { key: "poste_a_quai_prevu", label: "Poste_A_Quai_Prevu" },
                { key: "date_arrivee_rade", label: "Date_Arrivee_Rade" },
            ];

            let lesChoixDeMapping = {};
            let currentIndex = 0;
            let selectedButtonValue = null;

            // Zones HTML principales
            const zoneMapping = document.getElementById('textmapping');
            const zoneCorrespondance = document.getElementById('cas1'); // On réutilise une seule zone
            const zoneSubmit = document.getElementById('cas1submit');

            // En-tête fixe
            zoneMapping.innerHTML = `
                <div class="flex toColumn gap20">
                    <p class="wh-cl text-center">Choisissez une seule valeur par champ</p>
                </div>
            `;

            // Fonction pour afficher l'étape actuelle
            function renderStep(index) {
                // Si on a fait tous les champs, on valide le tout
                if (index >= expectedFields.length) {
                    zoneCorrespondance.innerHTML = '<h3 class="wh-cl text-center">Mapping terminé avec succès !</h3>';
                    zoneSubmit.innerHTML = '';
                    console.log('Mapping final constitué :', lesChoixDeMapping);
                    
                    // Ici tu peux envoyer 'lesChoixDeMapping' à ton backend via un autre fetch
                  
                    fetch('http://127.0.0.1:8001/subject_correspondence', {
                        method : 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body : JSON.stringify(lesChoixDeMapping)
                    }) 
                    .then(response => response.json())
                    .then(message => {
                        console.log(message);
                        
                        console.log('le fichier est près à partir');

                        
                        fetch('http://127.0.0.1:8001/preprocessing', {
                            method : 'POST',
                            body : myBox
                        }) 
                        .then(response => response.json())
                        .then(message => {
                            console.log(message);

                            fetch('http://127.0.0.1:8001/predict') 
                            .then(response => response.json())
                            .then(data => {
                                console.log(data);

                                if (data.status === 'success') {
        
                                    // Sélectionne l'élément HTML et lui injecte le message retourné par Laravel
                                    document.getElementById('resultat').innerHTML = `
                                    <div style="color: green; padding: 10px; border: 1px solid green; margin-top: 10px;">
                                        <p><strong>${data.message}</strong></p>
                                        <p>${data.info}</p>
                                    </div>
                                    `;

                                    const bouton = document.getElementById("btn-afficher-prediction");
                                    bouton.style.display = "inline-block";

                                    bouton.onclick = function() {
                                        // On récupère l'URL préparée par Laravel dans le dataset
                                    const targetUrl = bouton.dataset.url;
                                    window.location.href = targetUrl;
                                    };
                                }
                            })
                            .catch (error => console.error('Erreur :', error))
                        

                        })
                        .catch (error => console.error('Erreur :', error))
                    })
                    .catch (error => console.error('Erreur :', error))
                    
                    
                }

                const currentField = expectedFields[index];
                selectedButtonValue = null;
                zoneSubmit.innerHTML = ''; // Cache le bouton confirmer

                // Génération des boutons pour la colonne du fichier CSV/Excel
                let buttonsHTML = `<div style="display:flex; gap: 20px; flex-wrap: wrap; padding: 20px 0; justify-content: center" id="buttonsGroup">`;
                tab.forEach(colName => {
                    buttonsHTML += `
                        <button class="mapping-btn" style="background: var(--blue-gray700); width: 200px; height: 40px; border-color: var(--platinum); border-radius: 15px; color: var(--off-white)" value="${colName}">
                            ${colName}
                        </button>`;
                });
                buttonsHTML += `</div>`;

                // Affichage de la question pour le champ courant
                zoneCorrespondance.innerHTML = `
                    <div style="display:flex; flex-direction: column; justify-content: center; align-items: center;">
                        <label class="wh-cl body-desktop">
                            La valeur <span class="body-highlighted-desktop bd-highlighted-cl">${currentField.label}</span> correspond à quel nom de colonne ?
                        </label>
                        ${buttonsHTML}
                    </div>
                `;

                // Écouteur d'évènement sur les boutons
                const group = document.getElementById('buttonsGroup');
                group.addEventListener('click', (event) => {
                    if (event.target.matches('button')) {
                        // Reinitialise le style des autres boutons
                        group.querySelectorAll('button').forEach(btn => btn.style.backgroundColor = '#334E68');
                        
                        // Applique la couleur active sur le bouton cliqué
                        event.target.style.backgroundColor = '#829AB1';
                        selectedButtonValue = event.target.value;

                        // Affiche le bouton de confirmation si pas encore présent
                        zoneSubmit.innerHTML = `
                            <button style="background: var(--emerald-green); color: var(--off-white); border: none; border-radius: 15px; padding: 15px 52px;" id="submitconfirm">
                                Confirmer
                            </button>
                        `;

                        document.getElementById('submitconfirm').onclick = () => {
                            if (selectedButtonValue) {
                                // Enregistre le choix
                                lesChoixDeMapping[selectedButtonValue] = currentField.key;
                                
                                // Passe à l'étape suivante
                                currentIndex++;
                                renderStep(currentIndex);
                            }
                        };
                    }
                });
            }

            // Démarrage de la première étape
            renderStep(currentIndex);

        } catch (error) {
            console.error('Erreur lors de la récupération des colonnes :', error);
        }
    });
}
})