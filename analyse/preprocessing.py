# features engineering

# Data Processing
from const import *
from typing import Annotated
import pandas as pd
import numpy as np
import os, tempfile
import csv
import pickle

#Others import
import io
from io import BytesIO
import json
from  time import *
from sklearn.preprocessing import OneHotEncoder
from routes import page_router
from fastapi import FastAPI, Form , UploadFile, File, Request , HTTPException
from tempfile import NamedTemporaryFile


@page_router.post('/preprocessing')
async def preprocessing(
    req : Request,
) :

    # -----------------------------------------------------------------------------
    # 
    # RECUPERATION DU FICHIER TELEVERSE DANS LE FORMDATA et CREATION D'UN DATAFRAME 
    #
    # -----------------------------------------------------------------------------
        
    form_data = await req.form()
    if (form_data):
        payload = {key: form_data[key] for key in form_data }
        
        nbre_items = 0
        for header, content in payload.items():
            nbre_items += 1 


        contents_file =  content.file.read()

        buffer = BytesIO(contents_file)
        
        try:
            df = pd.read_csv(buffer)
        except:
            df = pd.read_excel(contents_file)

        # -----------------------------------------------------------
        # 
        # DECLARATION DES VARIABLES A EXPLOITER ET CHARGEMENT DU JSON
        #
        #------------------------------------------------------------
              
         
        with open("dict_mapping.json", "r") as map :    
            headers = json.load(map)
  

        # variables changeables ou intermédiares
        Numero_Escale = "numero_escale"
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
    
        verification = 0


        # -------------------------------------------------------------------------
        # 
        # CORRESPONDRE LES NOMS DES COLONNES DU DATAFRAME AVEC LES ELEMENTS DU JSON
        #
        #--------------------------------------------------------------------------
    
        for key in headers:    
            if headers[key] == CLE_DATE_ARRIVEE_RADE:
                verification += 1
                Date_Arrivee_Rade = key
                df[Date_Arrivee_Rade] = pd.to_datetime(df[Date_Arrivee_Rade], format='mixed')
                df[HEURE_arr_rade] = df[Date_Arrivee_Rade].dt.hour
                df[MOIS_arr_rade] = df[Date_Arrivee_Rade].dt.month
                df[ANNEE_arr_rade] = df[Date_Arrivee_Rade].dt.year
                df[SEMAINE_arr_rade] = df[Date_Arrivee_Rade].dt.isocalendar().week
        
            if headers[key] == CLE_DATE_DEPART_RADE :
                verification += 1
                Date_Depart_Rade = key
                df[Date_Depart_Rade] = pd.to_datetime(df[Date_Depart_Rade], format='mixed')
                df[HEURE_dep_rade] = df[Date_Depart_Rade].dt.hour
                df[MOIS_dep_rade] = df[Date_Depart_Rade].dt.month
                df[ANNEE_dep_rade] = df[Date_Depart_Rade].dt.year
                df[SEMAINE_dep_rade] = df[Date_Depart_Rade].dt.isocalendar().week
            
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
            if headers[key] == CLE_NUMERO_ESCALE : 
                Numero_Escale = key 
        
        
                                                      

        df['id_ligne_originale'] = df.index
        # -------------------------------------------------------------------------
        # 
        #   NETTOYAGE DES VALEURS ABERRANTES et EXPORTATION DU FICHIER CORRIGE
        #
        #--------------------------------------------------------------------------

        df.dropna(inplace=True, axis=0, subset=[Numero_IMO, Type_Navire, Volume_Marchandise, Nationalite_Pavillon, Type_Cargaison, Agent_Maritime, Poste_A_Quai_Prevu, HEURE_arr_rade, MOIS_arr_rade, SEMAINE_arr_rade])
        df = df.reset_index(drop=True)
        # Trier les dates
        df = df.sort_values("date_arrivee_rade"). reset_index(drop=True)


        # densite_48h = "densite_48h"
        # df[densite_48h] = (
        # df.rolling("48h", on=Date_Arrivee_Rade, closed="left")[Numero_Escale]
        #     .count()
        #     .fillna(0)
        # )

        

        # Verifier si le temps d'attente  existe dans le fichier
        # Sinon on créer cette colonne
        if verification == 2 and CLE_TEMPS_ATTENTE in  headers[key] :
            for index, row in df.iterrows():
                if not (row[Temps_Attente]):
                    ddr = df[Date_Depart_Rade][index]
                    dar = df[Date_Arrivee_Rade][index]
                    df[Temps_Attente][index] = ( mktime(ddr.timetuple()) - mktime(dar.timetuple()) )/3600
                    print("n_modifie")

        df.to_csv(f'services/tmp/{content.filename}') 

        headers["filename_brut"] = f'{content.filename}'
        # headers[densite_48h] = "densite_48h"

        with open("dict_mapping.json", "w") as map1 :

            json.dump(headers, map1)


        # -------------------------------------------------------------------------------
        # 
        #   ENCODAGE DU FICHIER ET EXPORTATION DU FICHIER ENCODE ET DES NOMS DES COLONNES
        #
        #--------------------------------------------------------------------------------




        df_to_encode = df[[Type_Navire,Nationalite_Pavillon,  Type_Cargaison, Agent_Maritime, Poste_A_Quai_Prevu, HEURE_arr_rade, MOIS_arr_rade, SEMAINE_arr_rade,Volume_Marchandise]]

        encoder = OneHotEncoder(sparse_output=False)

        categorical_columns = df_to_encode.select_dtypes(include=['object']).columns

        encoded_data = encoder.fit_transform(df_to_encode[categorical_columns])

        encoded_df = pd.DataFrame(encoded_data, columns=encoder.get_feature_names_out(categorical_columns))

        final_df = pd.concat([df_to_encode.drop(columns=categorical_columns), encoded_df], axis=1)

        

        final_df_without_time = final_df
        features_list = list(final_df_without_time.columns)

        final_df["id_ligne_originale"] = df["id_ligne_originale"]

        list_final_df = list(final_df)

        final_df = final_df[list_final_df] 

        try:
            with open('services/features/features_list.pkl', 'rb') as file1 :
                features_model = pickle.load(file1)

            colonnes_a_garder = features_model + ['id_ligne_originale']
            final_df = final_df.reindex(columns=colonnes_a_garder, fill_value = 0)

        except :
            print("error")
            

        final_df.to_csv('services/tmp/fichier_encoded.csv')

        buffer.close()
        content.file.close()


    return {"statuts": "success", "message": "Le fichier a été sauvegardé et nettoyé avec succès"}
