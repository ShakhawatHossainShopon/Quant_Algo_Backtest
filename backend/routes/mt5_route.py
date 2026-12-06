from fastapi import APIRouter, Query
from controllers import mt5_controller

router = APIRouter(prefix="/mt5", tags=["MT5 Historical Data"])


@router.get("/account")
def account():
    return mt5_controller.get_account()


@router.get("/symbols")
def symbols(limit: int = Query(default=120, ge=1, le=500)):
    return mt5_controller.get_symbols(limit=limit)
