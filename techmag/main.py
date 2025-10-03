import os
import sys
# DON'T CHANGE THIS !!!
sys.path.insert(0, os.path.dirname(os.path.dirname(__file__)))

from flask import Flask, send_from_directory
from src.models.user import db
from src.routes.user import user_bp

app = Flask(__name__, static_folder=os.path.join(os.path.dirname(__file__), 'static'))
app.config['SECRET_KEY'] = 'asdf#FGSgvasgf$5$WGT'

app.register_blueprint(user_bp, url_prefix='/api')

# uncomment if you need to use database
app.config['SQLALCHEMY_DATABASE_URI'] = f"sqlite:///{os.path.join(os.path.dirname(__file__), 'database', 'app.db')}"
app.config['SQLALCHEMY_TRACK_MODIFICATIONS'] = False
db.init_app(app)
with app.app_context():
    db.create_all()

@app.route('/', defaults={'path': ''})
@app.route('/<path:path>')
def serve(path):
    static_folder_path = app.static_folder
    if static_folder_path is None:
        return "Static folder not configured", 404

    # Serve static files (CSS, JS, images)
    if path != "" and os.path.exists(os.path.join(static_folder_path, path)):
        return send_from_directory(static_folder_path, path)
    else:
        # For the PHP-based TechStore, we'll serve a demo page
        demo_html = """
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechStore - Демо версия</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; }
        .demo-card { backdrop-filter: blur(10px); background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); }
        .feature-icon { font-size: 3rem; color: #ffc107; }
    </style>
</head>
<body class="d-flex align-items-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="demo-card card border-0 shadow-lg">
                    <div class="card-body p-5 text-center text-white">
                        <i class="fas fa-microchip feature-icon mb-4"></i>
                        <h1 class="display-4 fw-bold mb-4">TechStore</h1>
                        <p class="lead mb-4">Полнофункциональный интернет-магазин компьютерных девайсов</p>
                        
                        <div class="row g-4 my-5">
                            <div class="col-md-4">
                                <i class="fas fa-shopping-cart fa-2x mb-3 text-warning"></i>
                                <h5>Рабочая корзина</h5>
                                <p class="small">Добавление, удаление и управление товарами</p>
                            </div>
                            <div class="col-md-4">
                                <i class="fas fa-mobile-alt fa-2x mb-3 text-warning"></i>
                                <h5>Адаптивный дизайн</h5>
                                <p class="small">Корректное отображение на всех устройствах</p>
                            </div>
                            <div class="col-md-4">
                                <i class="fas fa-database fa-2x mb-3 text-warning"></i>
                                <h5>PHP + MySQL</h5>
                                <p class="small">Надежный бэкенд с базой данных</p>
                            </div>
                        </div>
                        
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Демо версия:</strong> Полная версия работает на PHP/Apache сервере
                        </div>
                        
                        <div class="mt-4">
                            <h6 class="mb-3">Технологии:</h6>
                            <span class="badge bg-primary me-2">PHP 8.1</span>
                            <span class="badge bg-primary me-2">MySQL</span>
                            <span class="badge bg-primary me-2">Bootstrap 5</span>
                            <span class="badge bg-primary me-2">JavaScript ES6+</span>
                            <span class="badge bg-primary me-2">Apache</span>
                        </div>
                        
                        <div class="mt-4">
                            <h6 class="mb-3">Функциональность:</h6>
                            <div class="row text-start">
                                <div class="col-md-6">
                                    <ul class="list-unstyled">
                                        <li><i class="fas fa-check text-success me-2"></i>Каталог товаров</li>
                                        <li><i class="fas fa-check text-success me-2"></i>Поиск и фильтрация</li>
                                        <li><i class="fas fa-check text-success me-2"></i>Карточки товаров</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <ul class="list-unstyled">
                                        <li><i class="fas fa-check text-success me-2"></i>Корзина покупок</li>
                                        <li><i class="fas fa-check text-success me-2"></i>REST API</li>
                                        <li><i class="fas fa-check text-success me-2"></i>Адаптивная верстка</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
        """
        return demo_html


if __name__ == '__main__':
    app.run(host='0.0.0.0', port=5000, debug=True)
