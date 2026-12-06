from contextlib import asynccontextmanager
import uvicorn
from fastapi import FastAPI
from fastapi.middleware.cors import CORSMiddleware
from core.config import settings
from core.logger import get_logger
from core.router_registry import register_all_routes
from services.mt5_service import mt5_service

logger = get_logger("main")


@asynccontextmanager
async def lifespan(app: FastAPI):
    logger.info("Quant Backtest Engine starting (Local Backtest-Only Mode, No Live / No Sleep / No Sync)")
    try:
        yield
    finally:
        mt5_service.shutdown()


app = FastAPI(title="Quant Backtest Engine (Local Lab)", version="1.0.0", lifespan=lifespan)

app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

REGISTERED_ROUTES = register_all_routes(app)


@app.get("/")
def root():
    return {
        "status": "ok",
        "mode": "BACKTEST_ONLY",
        "routes": REGISTERED_ROUTES,
    }


if __name__ == "__main__":
    uvicorn.run("main:app", host="127.0.0.1", port=int(getattr(settings, "PORT", 8001) or 8001), reload=True)
