from routes import page_router
from fastapi import Request
import json


# sending the json for the object correspondence

@page_router.post('/subject_correspondence')
async def receive_data(request: Request):
    try:
        # 1. Récupération sûre du JSON
        donnes_mapping = await request.json()
        print("Données de correspondance enfin reçues :", donnes_mapping)
        with open("dict_mapping.json", "w") as f:
            json.dump(donnes_mapping, f)
    
        # 2. Vérification rigoureuse du modèle stocké
        if not hasattr(request.app.state, 'model'):
            return  {"status": "error", "message": "Le modèle n'existe pas encore  dans l'application (state.model manquant)."}
        
        model = request.app.state.model
        
        # Correction de la faute de frappe : 'model' au lieu de 'mùodel'
        if isinstance(model, str):
            return {
                "status": "error",
                "message": f"Le modèle chargé est invalide. C'est une chaîne de texte contenant : '{model}'"
            }

    except Exception as e:
        # Affiche l'erreur exacte dans ton terminal Python pour le debug
        print(f"❌ CRASH INTERNE détecté : {e}")

        # Correction ici : str(e) pour envoyer le vrai texte de l'erreur au JavaScript
        return  {
            "status": "error",
            "message": f"Le serveur a rencontré une erreur interne : {str(e)}"
        }
