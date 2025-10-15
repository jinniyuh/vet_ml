# 🤖 ML Insights - Machine Learning System

## 📁 Folder Structure

This folder contains all machine learning components for the Bago City Veterinary Office Information Management System.

```
ml_insights/
├── admin_ml_insights.php              # Main ML dashboard (Admin)
├── staff_ml_insights.php             # Staff ML dashboard
│
├── api/                              # ML API Endpoints (10 files)
│   ├── get_ml_insights_flask.php     # ML insights → Flask API
│   ├── get_ml_insights_enhanced.php  # Enhanced ML insights (PHP fallback)
│   ├── get_ml_insights.php           # Basic ML insights
│   ├── get_ml_demand_forecast.php    # Demand forecast endpoint
│   ├── get_pharmaceutical_forecast.php # Pharma forecast
│   ├── get_livestock_forecast.php    # Livestock forecast
│   ├── get_poultry_forecast.php      # Poultry forecast
│   ├── get_health_risk_ml.php        # Health risk ML endpoint
│   ├── test_ml_api_simple.php        # ML API tester
│   └── debug_ml_insights_live.php    # Live debugging tool
│
├── includes/                         # ML PHP Classes (2 files)
│   ├── ml_health_risk_assessor.php   # ML health risk assessment
│   └── ml_demand_forecaster.php      # ML demand forecasting
│
├── python/                           # Python ML Scripts (4 files)
│   ├── ml_flask_api.py               # Flask REST API server (950+ lines)
│   ├── ml_demand_forecast.py         # Demand forecasting (ensemble ML)
│   ├── ml_predict_advanced.py        # Health risk prediction
│   └── requirements.txt              # Python dependencies
│
├── startup/                          # Startup Scripts (3 files)
│   ├── start_flask.bat               # Windows: Start Flask server
│   ├── start_flask.sh                # Linux/Mac: Start Flask server
│   └── ml_demand_status.bat          # Windows: Check ML status
│
├── docs/                             # Documentation (3 files)
│   ├── ML_README.md                  # General ML documentation
│   ├── FLASK_API_README.md           # Flask API documentation
│   └── ML_DEMAND_FORECASTING_README.md # Demand forecasting docs
│
└── README.md                         # This file
```

---

## 🚀 Quick Start

### **1. Install Python Dependencies**
```bash
cd python
pip install -r requirements.txt
```

### **2. Start Flask Server**
```bash
# Windows
startup/start_flask.bat

# Linux/Mac
chmod +x startup/start_flask.sh
./startup/start_flask.sh
```

### **3. Access ML Features**
- **Admin Dashboard**: `admin_ml_insights.php`
- **Staff Dashboard**: `staff_ml_insights.php`

---

## 🛠️ Technologies Used

### **Backend Frameworks:**
- **PHP** - Main web application
- **Flask** - Python REST API framework
- **MySQL** - Database storage

### **Machine Learning:**
- **scikit-learn** - ML models (RandomForest, GradientBoosting)
- **NumPy** - Numerical computing
- **pandas** - Data manipulation
- **statsmodels** - Time series analysis

### **Frontend:**
- **Bootstrap 5** - UI framework
- **Chart.js** - Data visualization
- **JavaScript** - Interactivity

---

## 📊 ML Features

### **1. Health Risk Assessment**
- **ML Models**: Random Forest, Gradient Boosting
- **Features**: 40+ health indicators
- **Output**: Risk levels (Low, Medium, High, Critical)
- **Confidence**: Probability scores

### **2. Demand Forecasting**
- **Pharmaceuticals**: Medicine demand prediction
- **Livestock**: Population growth trends
- **Poultry**: Population growth trends
- **Algorithms**: Ensemble models, ARIMA, Exponential Smoothing

### **3. Real-time Predictions**
- **Flask API**: RESTful endpoints
- **Fallback System**: PHP ARIMA if Flask unavailable
- **Auto-retraining**: Models update with new data

---

## 🔗 API Endpoints

| Endpoint | Method | Purpose |
|----------|--------|---------|
| `/api/insights` | GET | Full ML insights |
| `/api/forecast/pharmaceutical` | POST | Pharma forecast |
| `/api/forecast/livestock` | POST | Livestock forecast |
| `/api/forecast/poultry` | POST | Poultry forecast |
| `/api/health/predict` | POST | Health risk prediction |
| `/api/health/assess/<id>` | GET | Assess specific animal |

---

## 📈 File Statistics

| Category | Count | Purpose |
|----------|-------|---------|
| **Main Pages** | 2 | Admin & Staff dashboards |
| **API Endpoints** | 10 | ML API connectors |
| **PHP Classes** | 2 | ML processing classes |
| **Python Scripts** | 3 | ML algorithms & Flask server |
| **Startup Scripts** | 3 | Server startup utilities |
| **Documentation** | 3 | Comprehensive guides |
| **TOTAL** | **23** | **Complete ML System** |

---

## 🎯 Integration Flow

```
admin_ml_insights.php
    ↓
get_ml_insights_flask.php
    ↓
Flask API (http://localhost:5000/api/insights)
    ↓
MySQL Database
    ↓
Returns: ML predictions & forecasts
```

**Fallback:** If Flask unavailable → uses `get_ml_insights_enhanced.php` (PHP ARIMA)

---

## 📖 Documentation

- **`docs/ML_README.md`** - Complete ML system overview
- **`docs/FLASK_API_README.md`** - Flask API documentation
- **`docs/ML_DEMAND_FORECASTING_README.md`** - Demand forecasting guide

---

## 🔧 Maintenance

### **Regular Tasks:**
1. **Model Retraining**: Run Python scripts with new data
2. **Flask Server**: Keep running for real-time predictions
3. **Database**: Ensure MySQL connection is stable
4. **Dependencies**: Update Python packages as needed

### **Monitoring:**
- Check Flask server status: `startup/ml_demand_status.bat`
- Test API endpoints: `api/test_ml_api_simple.php`
- Debug issues: `api/debug_ml_insights_live.php`

---

## ✅ Status: **COMPLETE**

All ML components organized and ready for GitHub deployment! 🚀
