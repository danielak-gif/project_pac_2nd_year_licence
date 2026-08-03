# Data Processing
import pandas as pd
import numpy as np
import pickle

#Others import
import json
import requests
from const import *
from routes import page_router
from fastapi import FastAPI, Form , UploadFile, File

# Modelling
from sklearn.ensemble import RandomForestRegressor


# functions
@page_router.get("/predict")
async def predict():
    df = pd.read_csv('services/tmp/fichier_encoded.csv')

    with open('services/models/Random_Forest/random_forest_reg_v1.pkl', 'rb')   as fichier_modele:  
        train_model = pickle.load(fichier_modele)
    
    with open('services/features/features_list.pkl', 'rb')   as fichier_features :        
        features_model = pickle.load(fichier_features)
     

    with open("dict_mapping.json", "r") as map :    
        headers = json.load(map)

        # -------------------------------------------------------------------------
        # 
        # CORRESPONDRE LES NOMS DES COLONNES DU DATAFRAME AVEC LES ELEMENTS DU JSON
        #
        #--------------------------------------------------------------------------
            
        # variables changeables ou intermédiares
        Numero_IMO = "numero_IMO"
        Nom_Navire = "nom_navire"
        Type_Navire = "type_navire"
        Volume_Marchandise = "volume_marchandise"
        Nationalite_Pavillon = "nationalite_pavillon"
        Type_Cargaison = "type_cargaison"
        Agent_Maritime = "agent_maritime"
        Poste_A_Quai_Prevu = "poste_a_quai_prevu"
        Poste_A_Quai_Reel = "poste_a_quai_reel"
        Date_Arrivee_Rade = "date_arrivee_rade"
        Date_Depart_Rade = "date_depart_rade"
        Temps_Attente = "temps_attente_rade"

        HEURE_arr_rade = "heure_arrivee_rade"
        MOIS_arr_rade = "mois_arr_rade"
        ANNEE_arr_rade = "annee_arr_rade"
        SEMAINE_arr_rade = "semaine_arr_rade"
        
        HEURE_dep_rade = "heure_dep_rade"
        MOIS_dep_rade = "mois_dep_rade"
        ANNEE_dep_rade = "annee_dep_rade"
        SEMAINE_dep_rade = "semaine_dep_rade"


        for key in headers:    
            if headers[key] == CLE_DATE_ARRIVEE_RADE:
                Date_Arrivee_Rade = key
                    
            if headers[key] == CLE_DATE_DEPART_RADE :
                Date_Depart_Rade = key
        
                    
            if headers[key] == CLE_NUMERO_IMO :
                Numero_IMO = key
        
            if headers[key] == CLE_NOM_NAVIRE :
                Nom_Navire = key
        
            if headers[key] == CLE_TYPE_NAVIRE :
                Type_Navire = key
        
            if headers[key] == CLE_VOLUME_MARCHANDISE :
                Volume_Marchandise = key
        
            if headers[key] == CLE_NATIONALITE_PAVILLON :
                Nationalite_Pavillon = key
                    
            if headers[key] == CLE_TYPE_CARGAISON :
                Type_Cargaison = key
        
            if headers[key] == CLE_AGENT_MARITIME :
                Agent_Maritime = key
        
            if headers[key] == CLE_POSTE_A_QUAI_PREVU :
                Poste_A_Quai_Prevu = key
        
            if headers[key] == CLE_POSTE_A_QUAI_REEL :
                Poste_A_Quai_Reel = key
            
            if headers[key] == CLE_TEMPS_ATTENTE : 
                Temps_Attente = key

    try:
        with open('services/models/features_list2.pkl', 'wb') as f_l :        
            pickle.load(f_l)
            message = " De nouvelles colonnes sont constatées dans notre dataset. Veuillez réentrainer le modèle pour actualiser. Les nouvelles colonnes ne sont pas encore prises en compte par le modèle"
    except :
        message= "Pas de nouvelles colonnes"


    df_interm = df[features_model]
    def predictligne(ligne):        
        caracteristiques = df_interm.loc[ligne.name].values 
     
        prediction_duree = train_model.predict(np.array([caracteristiques])) 
        
        return prediction_duree[0]
    
             
    df["RESULTAT_DUREE_ATTENTE"] = df.apply(predictligne, axis=1)  



    #---------------------------------------
    # FUSION AVEC LE FICHIER BRUT LISIBLE
    #---------------------------------------
    df_brut = pd.read_csv(f'services/tmp/{headers["filename_brut"]}')


    if 'id_ligne_originale' not in df_brut.columns:
        df_brut['id_ligne_originale'] = df_brut.index

    dataframe_final = df_brut.merge(
        df[["id_ligne_originale", "RESULTAT_DUREE_ATTENTE"]],
        on='id_ligne_originale',
        how='inner'
    )

    

    dataframe_final = dataframe_final.drop(columns=['id_ligne_originale', Numero_IMO, ])



    dataframe_final.to_csv('services/file_to_send/finalfile_tosend.csv', index=False)

    features = features_model + ['id_ligne_originale'] 
    dataframe_final 

    url = "http://127.0.0.1:8000/api/csv"
    file_path = "services/file_to_send/finalfile_tosend.csv"

    headers = {
        "Accept" :  "application/json"
    }

    with open(file_path, "rb") as f:
        files = {"file": (file_path, f , "text/csv")}
        response = requests.post(url, files=files, headers=headers)
  
    print("Status code:", response.status_code)
    print("Réponse JSON/Text:", response.text)

    import re
    match = re.search(r'<title>(.*?)</title>', response.text)
    print("Titre:", match.group(1) if match else "non trouvé")
    
    return {"status" : "success", "message" : "Prédiction effectuée avec succès ", "info" : message}