import os
from pathlib import Path
from dotenv import load_dotenv

BASE_DIR = Path(__file__).resolve().parent.parent
load_dotenv(BASE_DIR / ".env")


class Settings:
    BASE_DIR: Path = BASE_DIR
    DATA_DIR: Path = BASE_DIR / "data"
    LOG_DIR: Path = BASE_DIR / "logs"

    MT5_PATH: str = (
        os.getenv("MT5_TERMINAL_PATH")
        or os.getenv("MT5_PATH")
        or r"C:\Program Files\MetaTrader 5\terminal64.exe"
    )
    HOST: str = os.getenv("HOST", "127.0.0.1")
    PORT: int = int(os.getenv("PORT", "8001"))


settings = Settings()
