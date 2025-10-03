<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? htmlspecialchars($title) . ' - ' : '' ?>TechStore - Магазин компьютерных девайсов</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Навигационная панель -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">
                <i class="fas fa-microchip me-2"></i>TechStore
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/">Главная</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            Категории
                        </a>
                        <ul class="dropdown-menu">
                            <?php if (isset($categories) && is_array($categories)): ?>
                                <?php foreach ($categories as $category): ?>
                                    <li>
                                        <a class="dropdown-item" href="/?category=<?= $category['id'] ?>">
                                            <?= htmlspecialchars($category['name']) ?>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </ul>
                    </li>
                </ul>
                
                <!-- Поиск -->
                <form class="d-flex me-3" method="GET" action="/">
                    <div class="input-group">
                        <input class="form-control" type="search" name="search" placeholder="Поиск товаров..." 
                               value="<?= isset($searchQuery) ? htmlspecialchars($searchQuery) : '' ?>">
                        <button class="btn btn-outline-light" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>
                
                <!-- Корзина -->
                <div class="navbar-nav">
                    <a class="nav-link position-relative" href="#" id="cartButton">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="cartCount">
                            0
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Основной контент -->
    <main class="flex-grow-1">
        <?= $content ?>
    </main>

    <!-- Футер -->
    <footer class="bg-dark text-light py-4 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5><i class="fas fa-microchip me-2"></i>TechStore</h5>
                    <p class="text-muted">Ваш надежный партнер в мире компьютерных технологий</p>
                </div>
                <div class="col-md-4">
                    <h6>Категории</h6>
                    <ul class="list-unstyled">
                        <li><a href="/?category=1" class="text-muted text-decoration-none">Процессоры</a></li>
                        <li><a href="/?category=2" class="text-muted text-decoration-none">Видеокарты</a></li>
                        <li><a href="/?category=4" class="text-muted text-decoration-none">Оперативная память</a></li>
                        <li><a href="/?category=6" class="text-muted text-decoration-none">SSD накопители</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h6>Контакты</h6>
                    <p class="text-muted mb-1"><i class="fas fa-phone me-2"></i>+7 (495) 123-45-67</p>
                    <p class="text-muted mb-1"><i class="fas fa-envelope me-2"></i>info@techstore.ru</p>
                    <p class="text-muted"><i class="fas fa-map-marker-alt me-2"></i>Москва, ул. Технологическая, 1</p>
                </div>
            </div>
            <hr class="my-3">
            <div class="text-center text-muted">
                <p>&copy; 2024 TechStore. Все права защищены.</p>
            </div>
        </div>
    </footer>

    <!-- Модальное окно корзины -->
    <div class="modal fade" id="cartModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Корзина</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="cartContent">
                    <p class="text-muted">Корзина пуста</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
                    <button type="button" class="btn btn-primary" id="checkoutButton" disabled>Оформить заказ</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/js/main.js"></script>
</body>
</html>
