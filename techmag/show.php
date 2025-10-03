<div class="container my-4">
    <!-- Навигационные крошки -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/">Главная</a></li>
            <li class="breadcrumb-item">
                <a href="/?category=<?= $product['category_id'] ?>">
                    <?= htmlspecialchars($product['category_name']) ?>
                </a>
            </li>
            <li class="breadcrumb-item active"><?= htmlspecialchars($product['name']) ?></li>
        </ol>
    </nav>

    <div class="row">
        <!-- Изображение товара -->
        <div class="col-lg-6 mb-4">
            <div class="product-image-container">
                <img src="<?= htmlspecialchars($product['image_url']) ?>" 
                     class="img-fluid rounded shadow" 
                     alt="<?= htmlspecialchars($product['name']) ?>"
                     id="productMainImage">
            </div>
        </div>

        <!-- Информация о товаре -->
        <div class="col-lg-6">
            <div class="product-info">
                <!-- Категория -->
                <div class="mb-3">
                    <span class="badge bg-primary fs-6">
                        <?= htmlspecialchars($product['category_name']) ?>
                    </span>
                </div>

                <!-- Название -->
                <h1 class="display-5 fw-bold mb-3"><?= htmlspecialchars($product['name']) ?></h1>

                <!-- Цена -->
                <div class="price-section mb-4">
                    <span class="display-4 text-primary fw-bold">
                        <?= number_format($product['price'], 0, ',', ' ') ?> ₽
                    </span>
                </div>

                <!-- Наличие -->
                <div class="stock-info mb-4">
                    <?php if ($product['stock'] > 0): ?>
                        <div class="d-flex align-items-center">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <span class="text-success fw-bold">В наличии: <?= $product['stock'] ?> шт.</span>
                        </div>
                        <?php if ($product['stock'] <= 5): ?>
                            <small class="text-warning">
                                <i class="fas fa-exclamation-triangle me-1"></i>
                                Осталось мало товара!
                            </small>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="d-flex align-items-center">
                            <i class="fas fa-times-circle text-danger me-2"></i>
                            <span class="text-danger fw-bold">Нет в наличии</span>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Количество и кнопки -->
                <div class="purchase-section mb-4">
                    <?php if ($product['stock'] > 0): ?>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="quantity" class="form-label">Количество:</label>
                                <div class="input-group">
                                    <button class="btn btn-outline-secondary" type="button" id="decreaseQty">-</button>
                                    <input type="number" class="form-control text-center" id="quantity" 
                                           value="1" min="1" max="<?= $product['stock'] ?>">
                                    <button class="btn btn-outline-secondary" type="button" id="increaseQty">+</button>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label">&nbsp;</label>
                                <div class="d-grid">
                                    <button class="btn btn-primary btn-lg add-to-cart" 
                                            data-product-id="<?= $product['id'] ?>"
                                            data-product-name="<?= htmlspecialchars($product['name']) ?>"
                                            data-product-price="<?= $product['price'] ?>"
                                            data-product-image="<?= htmlspecialchars($product['image_url']) ?>">
                                        <i class="fas fa-cart-plus me-2"></i>Добавить в корзину
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="d-grid">
                            <button class="btn btn-secondary btn-lg" disabled>
                                <i class="fas fa-times me-2"></i>Товар недоступен
                            </button>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Быстрые действия -->
                <div class="quick-actions mb-4">
                    <div class="row g-2">
                        <div class="col-6">
                            <button class="btn btn-outline-primary w-100" id="addToWishlist">
                                <i class="fas fa-heart me-2"></i>В избранное
                            </button>
                        </div>
                        <div class="col-6">
                            <button class="btn btn-outline-secondary w-100" id="compareProduct">
                                <i class="fas fa-balance-scale me-2"></i>Сравнить
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Дополнительная информация -->
                <div class="additional-info">
                    <div class="row text-muted small">
                        <div class="col-6">
                            <i class="fas fa-truck me-2"></i>Доставка: 1-3 дня
                        </div>
                        <div class="col-6">
                            <i class="fas fa-shield-alt me-2"></i>Гарантия: 2 года
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Описание товара -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <ul class="nav nav-tabs card-header-tabs" role="tablist">
                        <li class="nav-item">
                            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#description">
                                Описание
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#specifications">
                                Характеристики
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#reviews">
                                Отзывы
                            </button>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="description">
                            <p class="lead"><?= nl2br(htmlspecialchars($product['description'])) ?></p>
                            <p>Этот товар отличается высоким качеством и надежностью. Идеально подходит для профессионального использования и игр.</p>
                        </div>
                        <div class="tab-pane fade" id="specifications">
                            <table class="table table-striped">
                                <tbody>
                                    <tr>
                                        <td><strong>Артикул</strong></td>
                                        <td>TECH-<?= str_pad($product['id'], 6, '0', STR_PAD_LEFT) ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Категория</strong></td>
                                        <td><?= htmlspecialchars($product['category_name']) ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Гарантия</strong></td>
                                        <td>24 месяца</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Страна производитель</strong></td>
                                        <td>Различные</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="tab-pane fade" id="reviews">
                            <div class="text-center py-4">
                                <i class="fas fa-star fa-2x text-muted mb-3"></i>
                                <h5>Пока нет отзывов</h5>
                                <p class="text-muted">Будьте первым, кто оставит отзыв об этом товаре!</p>
                                <button class="btn btn-primary">Написать отзыв</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Рекомендуемые товары -->
    <div class="row mt-5">
        <div class="col-12">
            <h3 class="mb-4">Рекомендуемые товары</h3>
            <div class="row">
                <div class="col-md-3 mb-3">
                    <div class="card h-100">
                        <img src="https://via.placeholder.com/200x200?text=Товар+1" class="card-img-top" alt="Рекомендуемый товар">
                        <div class="card-body">
                            <h6 class="card-title">Похожий товар 1</h6>
                            <p class="text-primary fw-bold">15 000 ₽</p>
                            <button class="btn btn-sm btn-outline-primary">Подробнее</button>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card h-100">
                        <img src="https://via.placeholder.com/200x200?text=Товар+2" class="card-img-top" alt="Рекомендуемый товар">
                        <div class="card-body">
                            <h6 class="card-title">Похожий товар 2</h6>
                            <p class="text-primary fw-bold">22 000 ₽</p>
                            <button class="btn btn-sm btn-outline-primary">Подробнее</button>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card h-100">
                        <img src="https://via.placeholder.com/200x200?text=Товар+3" class="card-img-top" alt="Рекомендуемый товар">
                        <div class="card-body">
                            <h6 class="card-title">Похожий товар 3</h6>
                            <p class="text-primary fw-bold">18 500 ₽</p>
                            <button class="btn btn-sm btn-outline-primary">Подробнее</button>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card h-100">
                        <img src="https://via.placeholder.com/200x200?text=Товар+4" class="card-img-top" alt="Рекомендуемый товар">
                        <div class="card-body">
                            <h6 class="card-title">Похожий товар 4</h6>
                            <p class="text-primary fw-bold">31 000 ₽</p>
                            <button class="btn btn-sm btn-outline-primary">Подробнее</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Toast уведомления -->
<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="cartToast" class="toast" role="alert">
        <div class="toast-header">
            <i class="fas fa-shopping-cart text-success me-2"></i>
            <strong class="me-auto">Корзина</strong>
            <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
        </div>
        <div class="toast-body">
            Товар добавлен в корзину!
        </div>
    </div>
</div>
