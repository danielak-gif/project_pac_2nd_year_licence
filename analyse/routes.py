# AKONDE Daniel
#import
import json
from fastapi import APIRouter, Request

page_router = APIRouter()



@page_router.get('/')
async def home():
    return { "message" :  "We are in home page"}