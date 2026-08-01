
# Data Processing
from const import *
import pandas as pd
import numpy as np
import pickle

#Others import
import io
import json
from routes import page_router
from fastapi import FastAPI, Form , UploadFile, File

# Modelling
from sklearn.ensemble import RandomForestRegressor
from sklearn.linear_model import LinearRegression
from sklearn.model_selection import GridSearchCV , train_test_split
from sklearn.model_selection import cross_val_score
from sklearn.metrics import mean_absolute_error, mean_absolute_percentage_error, mean_squared_error, r2_score

@page_router.get("/train")
async def train_model() :
    lastfiledf = pd.read_csv(f'services/tmp/fichier_encoded.csv')

    with open('services/features/features_list.pkl', 'rb')   as fichier_features :        
        features_model = pickle.load(fichier_features)

    Temps_Attente = "temps_attente_rade"

    with open("dict_mapping.json", "r") as map :    
        headers = json.load(map)

    for key in headers: 
        if headers[key] == CLE_TEMPS_ATTENTE : 
            Temps_Attente = key

    X = lastfiledf[features_model]
    y = lastfiledf[Temps_Attente]

    X_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.2, random_state=19)

    X = X.values
    y = y.values
    X_test = X_test.values
    X_train = X_train.values
    y_train = y_train.values
    y_test = y_test.values

    reg = RandomForestRegressor(random_state=19)
    lin_reg = LinearRegression()

    models = {
        'LinearRegression' : lin_reg,
        'Random Forest' : reg,
    }

    for name, themodel in models.items() :
        themodel.fit(X_train, y_train)
        y_pred = themodel.predict(X_test)
        mse = mean_squared_error(y_test, y_pred)
        r2 = r2_score(y_test, y_pred)
        mae = mean_absolute_error(y_test, y_pred)
        mape = mean_absolute_percentage_error(y_test, y_pred)

        print(f'{name} - MSE : {mse:.2f}, R2 Score : {r2:.2f} , MAE : {mae:.2f} , MAPE : {mape:.2f} , ')


    for  name, model in models.items() :
        cvscore = cross_val_score(model, X, y , cv=10)
        average = np.average(cvscore)
        ecart = np.std(cvscore)
        print(f'{name} - {average:.2f} - ecart :  {ecart}')

    param_grid = {
        'n_estimators' : [100, 200,300],
        'max_depth' : [10,20,30],
        'min_samples_split' : [2,5,10],
        'min_samples_leaf' : [1,2,4]
    }

    # reg_cv = GridSearchCV(estimator=reg, param_grid=param_grid,  cv=3, scoring='neg_mean_squared_error', n_jobs=-1)
    # reg_cv.fit(X_train, y_train)
    # y_pred = reg_cv.predict(X_test)
    # print(reg_cv)
    # print("MAE =",mean_absolute_error(y_test, y_pred))
    # print("RMSE = ", mean_squared_error(y_test, y_pred))
    # print("MAPE = ", mean_absolute_percentage_error(y_test, y_pred))
    # print("Score = ", r2_score(y_test, y_pred))



    with open('services/models/Random_Forest/random_forest_reg_v1.pkl', 'wb') as fichier_modele :
        pickle.dump(reg, fichier_modele)


    return {"status" : "success", "message" : "Apprentissage effectué avec succès "}
