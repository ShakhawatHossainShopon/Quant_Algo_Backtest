# Quant_Algo_Backtest

Standalone **Backtest-Only** Quant Lab (No Live Trading, No VPS Sync, No Sleep Mode).

## Structure
- `backend/` — Python FastAPI 4-Pillar Backtest Engine (`127.0.0.1:8001`) + MT5 Historical Data Retrieval
- `frontend/public/` — XAMPP PHP Backtest UI (`http://localhost/Algo_Trading/frontend/public/`)

## Quick Start (Localhost)
1. Start Python Backtest Backend:
   ```cmd
   cd C:\xampp\htdocs\Algo_Trading\backend
   python main.py
   ```
2. Start Apache in XAMPP Control Panel and open:
   `http://localhost/Algo_Trading/frontend/public/`
