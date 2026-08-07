# Data Processing
import json
import pickle
import numpy as np
import pandas as pd
import requests

from const import *
from fastapi import FastAPI, File, Form, UploadFile
# Modelling
from sklearn.ensemble import RandomForestRegressor

from routes import page_router


# functions
@page_router.get("/predict")
async def predict():
    # -------------------------------------------------------------------------
    # 1. CHARGEMENT DES DONNÉES ENCODÉES ET DU MODÈLE
    # -------------------------------------------------------------------------
    df = pd.read_csv("services/tmp/fichier_encoded.csv")

    with open("services/models/Linear_Reg/linear_reg_v1.pkl", "rb") as fichier_modele:
        train_model = pickle.load(fichier_modele)

    with open("services/features/features_list.pkl", "rb") as fichier_features:
        features_model = pickle.load(fichier_features)

    with open("dict_mapping.json", "r") as map_file:
        headers = json.load(map_file)

        # Variables de correspondance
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
            if headers[key] == CLE_DATE_DEPART_RADE:
                Date_Depart_Rade = key
            if headers[key] == CLE_NUMERO_IMO:
                Numero_IMO = key
            if headers[key] == CLE_NOM_NAVIRE:
                Nom_Navire = key
            if headers[key] == CLE_TYPE_NAVIRE:
                Type_Navire = key
            if headers[key] == CLE_VOLUME_MARCHANDISE:
                Volume_Marchandise = key
            if headers[key] == CLE_NATIONALITE_PAVILLON:
                Nationalite_Pavillon = key
            if headers[key] == CLE_TYPE_CARGAISON:
                Type_Cargaison = key
            if headers[key] == CLE_AGENT_MARITIME:
                Agent_Maritime = key
            if headers[key] == CLE_POSTE_A_QUAI_PREVU:
                Poste_A_Quai_Prevu = key
            if headers[key] == CLE_POSTE_A_QUAI_REEL:
                Poste_A_Quai_Reel = key
            if headers[key] == CLE_TEMPS_ATTENTE:
                Temps_Attente = key
            if headers[key] == CLE_NUMERO_ESCALE:
                Numero_Escale = key

    try:
        with open("services/models/features_list2.pkl", "wb") as f_l:
            pickle.load(f_l)
            message = " De nouvelles colonnes sont constatées dans notre dataset. Veuillez réentrainer le modèle pour actualiser. Les nouvelles colonnes ne sont pas encore prises en compte par le modèle"
    except Exception:
        message = "Pas de nouvelles colonnes"

    # -------------------------------------------------------------------------
    # 2. PRÉDICTION SUR LE DATAFRAME ENCODÉ
    # -------------------------------------------------------------------------
    df_interm = df[features_model]

    # Utilisation de .values pour éviter l'avertissement de scikit-learn
    df["RESULTAT_DUREE_ATTENTE"] = train_model.predict(df_interm.values)
    df["DUREE_ATTENTE_ARRONDIE"] = df["RESULTAT_DUREE_ATTENTE"].round(2)

    # -------------------------------------------------------------------------
    # 3. FUSION AVEC LE FICHIER BRUT (QUI CONTIENT LES NOMS EN CLAIR)
    # -------------------------------------------------------------------------
    df_brut = pd.read_csv(f'services/tmp/{headers["filename_brut"]}')

    if "id_ligne_originale" not in df_brut.columns:
        df_brut["id_ligne_originale"] = df_brut.index

    # Fusion unique sur la valeur prédite (STATUT_ATTENTE sera calculé sur dataframe_final)
    dataframe_final = df_brut.merge(
        df[["id_ligne_originale", "RESULTAT_DUREE_ATTENTE", "DUREE_ATTENTE_ARRONDIE"]],
        on="id_ligne_originale",
        how="inner",
    )

    # -------------------------------------------------------------------------
    # 4. CALCUL DU STATUT Z-SCORE SUR DATAFRAME_FINAL
    # -------------------------------------------------------------------------
    try:
        with open("stats_reference.json", "r", encoding="utf-8") as f_stats:
            stats_ref = json.load(f_stats)

        def temps_habituel(row):
            type_n = row.get(Type_Navire, "")
            temps = row.get("RESULTAT_DUREE_ATTENTE", 0.0)
            
            stats = stats_ref.get(type_n, {})
            return stats.get("moyenne", np.nan)

        dataframe_final["TEMPS_HABITUEL"] = dataframe_final.apply(
            temps_habituel,
            axis=1
        )


        def calculer_statut(row):
            z_score = 0.0
            type_n = row.get(Type_Navire, "")
            temps = row.get("RESULTAT_DUREE_ATTENTE", 0.0)

            stats = stats_ref.get(type_n, {"moyenne": temps, "ecart_type": 1.0})
            moyenne = stats.get("moyenne", temps)
            ecart_type = stats.get("ecart_type", 1.0)

            if ecart_type > 0:
                z_score = (temps - moyenne) / ecart_type
            else:
                z_score = 0.0

            if z_score > 1.5:
                return "Anormalement Elevé"
            elif z_score < -1.5:
                return "Fluidifié"
            return "Normal"

        # Application du calcul sur DATAFRAME_FINAL
        dataframe_final["STATUT_ATTENTE"] = dataframe_final.apply(
            calculer_statut, axis=1
        )

        def recuperer_max_historique(row):
            type_n = row.get(Type_Navire, "")
            stats = stats_ref.get(type_n, {})
            return stats.get("maximum", np.nan)

        dataframe_final["TEMPS_MAX_HISTORIQUE"] = dataframe_final.apply(
            recuperer_max_historique,
            axis=1
        )

        dataframe_final["TAUX_UTILISATION_MAX"] = (
            dataframe_final["DUREE_ATTENTE_ARRONDIE"]
            / dataframe_final["TEMPS_MAX_HISTORIQUE"]
            * 100
        ).round(1)

        def niveau_risque(taux):
            if taux >=100 :
                return "Dépassement historique"
            elif taux >= 80 :
                return "Très élévé"
            elif taux >= 60:
                return "Modéré"
            else:
                return "Faible"

        dataframe_final["NIVEAU_RISQUE"] = dataframe_final["TAUX_UTILISATION_MAX"].apply(niveau_risque)

        def evaluation_risque(row):

            if row["STATUT_ATTENTE"] == "Anormalement Elevé" and row["NIVEAU_RISQUE"] in [
                "Très élévé",
                "Dépassement historique"
            ]:
                return "Alerte critique"

            elif row["STATUT_ATTENTE"] == "Anormalement Elevé":
                return "Surveillance"

            elif row["NIVEAU_RISQUE"] == "Dépassement historique":
                return "Dépassement exceptionnel"

            else:
                return "Sitution normale"

        dataframe_final["ALERTE_ATTENTE"] = dataframe_final.apply(
            evaluation_risque,
            axis=1
        )

    except Exception as e:
        print(f"Information : Impossible de calculer le statut Z-score ({e})")
        dataframe_final["STATUT_ATTENTE"] = "Non évalué"

    # -------------------------------------------------------------------------
    # 5. NETTOYAGE DES COLONNES TEMPORAIRES ET DATES
    # -------------------------------------------------------------------------
    cols_to_drop = [
        c
        for c in ["id_ligne_originale", Numero_IMO, "RESULTAT_DUREE_ATTENTE"]
        if c in dataframe_final.columns
    ]
    dataframe_final = dataframe_final.drop(columns=cols_to_drop)

    dataframe_final[Date_Arrivee_Rade] = pd.to_datetime(
        dataframe_final[Date_Arrivee_Rade], format="mixed"
    )

    # Fichier complet de sauvegarde local
    dataframe_final.to_csv(
        "services/file_to_send/finalfile_tosend.csv", index=False
    )

    # -------------------------------------------------------------------------
    # 6. DÉCOUPAGE MENSUEL ET ENVOI À LARAVEL
    # -------------------------------------------------------------------------
    url = "http://127.0.0.1:8000/api/csv"
    headers_req = {"Accept": "application/json"}
    envois_statuts = []

    for mois in range(1, 13):
        df_mois = dataframe_final[
            dataframe_final[Date_Arrivee_Rade].dt.month == mois
        ].copy()

        if not df_mois.empty:
            df_mois.index = range(1, len(df_mois) + 1)
            file_path = f"services/file_to_send/predictions_mois_{mois:02d}.csv"

            df_mois.to_csv(file_path, index_label="ID")

            # Envoi HTTP à Laravel (placé à l'intérieur du bloc conditionnel)
            with open(file_path, "rb") as f:
                files = {
                    "file": (f"predictions_mois_{mois:02d}.csv", f, "text/csv")
                }
                response = requests.post(url, files=files, headers=headers_req)

            envois_statuts.append(
                {
                    "mois": mois,
                    "lignes": len(df_mois),
                    "status_code": response.status_code,
                }
            )

    return {
        "status": "success",
        "message": "Prédictions effectuées et envoyées avec succès",
        "details": envois_statuts,
        "info": message,
    }