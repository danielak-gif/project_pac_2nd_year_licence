# AKONDE Daniel

# import libraries
import uvicorn
import joblib
import os
import sending_json
import preprocessing
import train_model
import predict
from preprocessing import *
from routes import page_router
from fastapi import FastAPI
from fastapi.middleware.cors import CORSMiddleware


def include_router (app):
    app.include_router(page_router)

app = FastAPI()        

    # chargement d'un modèle par défaut
model_path = "services/models/Random_Forest/random_forest_reg_v1.pkl"
if os.path.exists(model_path):
    print("Fichier du modèle chargé avec succès")
    try:
        app.state.model = joblib.load(model_path)
        print("Fichier chargé avec succès")
    except EOFError:
        print(" Erreur de chargement du fichier du modèle. Le fichier est vide ou corrompu")
else :
    print("Le fichier n'existe pas. Veuillez créer le fichier du modèle avant l'exécution de l'application. ")

origins = [
    "http://0.0.0.0:8001",
    "http://127.0.0.1:8000"
]

app.add_middleware(
    CORSMiddleware,
    allow_origins=origins,
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)
include_router(app)


uvicorn.run(app, host="0.0.0.0", port=8001)


