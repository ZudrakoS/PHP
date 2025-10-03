<!-- Заголовок страницы -->
<div class="bg-primary text-white py-4">
    <div class="container">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="mb-0"><?= htmlspecialchars($title) ?></h1>
                <p class="mb-0 opacity-75">Найдите идеальные компоненты для вашего ПК</p>
            </div>
        </div>
    </div>
</div>

<div class="container my-4">
    <!-- Фильтры и сортировка -->
    <div class="row mb-4">
        <div class="col-md-8">
            <div class="d-flex flex-wrap gap-2">
                <a href="/" class="btn <?= !isset($currentCategory) ? 'btn-primary' : 'btn-outline-primary' ?>">
                    Все товары
                </a>
                <?php foreach ($categories as $category): ?>
                    <a href="/?category=<?= $category['id'] ?>" 
                       class="btn <?= isset($currentCategory) && $currentCategory == $category['id'] ? 'btn-primary' : 'btn-outline-primary' ?>">
                        <?= htmlspecialchars($category['name']) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="col-md-4">
            <select class="form-select" id="sortSelect">
                <option value="newest">Сначала новые</option>
                <option value="price_asc">Цена: по возрастанию</option>
                <option value="price_desc">Цена: по убыванию</option>
                <option value="name">По названию</option>
            </select>
        </div>
    </div>

    <!-- Сетка товаров -->
    <?php if (empty($products)): ?>
        <div class="text-center py-5">
            <i class="fas fa-search fa-3x text-muted mb-3"></i>
            <h3 class="text-muted">Товары не найдены</h3>
            <p class="text-muted">Попробуйте изменить параметры поиска или выберите другую категорию</p>
            <a href="/" class="btn btn-primary">Посмотреть все товары</a>
        </div>
    <?php else: ?>
        <div class="row" id="productsGrid">
            <?php foreach ($products as $product): ?>
                <div class="col-lg-3 col-md-4 col-sm-6 mb-4" data-product-id="<?= $product['id'] ?>">
                    <div class="card h-100 product-card shadow-sm">
                        <div class="position-relative">
                            <img src="<?= htmlspecialchars($product['image_url']) ?>" 
                                 class="card-img-top product-image" 
                                 alt="<?= htmlspecialchars($product['name']) ?>"
                                 loading="lazy">
                            
                            <?php if ($product['stock'] <= 5 && $product['stock'] > 0): ?>
                                <span class="badge bg-warning position-absolute top-0 end-0 m-2">
                                    Осталось <?= $product['stock'] ?>
                                </span>
                            <?php elseif ($product['stock'] == 0): ?>
                                <span class="badge bg-danger position-absolute top-0 end-0 m-2">
                                    Нет в наличии
                                </span>
                            <?php endif; ?>
                        </div>
                        
                        <div class="card-body d-flex flex-column">
                            <div class="mb-2">
                                <span class="badge bg-secondary"><?= htmlspecialchars($product['category_name']) ?></span>
                            </div>
                            
                            <h5 class="card-title">
                                <a href="/product/<?= $product['id'] ?>" class="text-decoration-none text-dark">
                                    <?= htmlspecialchars($product['name']) ?>
                                </a>
                            </h5>
                            
                            <p class="card-text text-muted small flex-grow-1">
                                <?= htmlspecialchars(mb_substr($product['description'], 0, 100)) ?>
                                <?= mb_strlen($product['description']) > 100 ? '...' : '' ?>
                            </p>
                            
                            <div class="mt-auto">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="h5 mb-0 text-primary fw-bold">
                                        <?= number_format($product['price'], 0, ',', ' ') ?> ₽
                                    </span>
                                    <small class="text-muted">
                                        В наличии: <?= $product['stock'] ?>
                                    </small>
                                </div>
                                
                                <div class="d-grid gap-2">
                                    <?php if ($product['stock'] > 0): ?>
                                        <button class="btn btn-primary add-to-cart" 
                                                data-product-id="<?= $product['id'] ?>"
                                                data-product-name="<?= htmlspecialchars($product['name']) ?>"
                                                data-product-price="<?= $product['price'] ?>"
                                                data-product-image="<?= htmlspecialchars($product['image_url']) ?>">
                                            <i class="fas fa-cart-plus me-2"></i>В корзину
                                        </button>
                                    <?php else: ?>
                                        <button class="btn btn-secondary" disabled>
                                            <i class="fas fa-times me-2"></i>Нет в наличии
                                        </button>
                                    <?php endif; ?>
                                    
                                    <a href="/product/<?= $product['id'] ?>" class="btn btn-outline-primary">
                                        <i class="fas fa-eye me-2"></i>Подробнее
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Пагинация (заглушка) -->
        <nav aria-label="Навигация по страницам" class="mt-4">
            <ul class="pagination justify-content-center">
                <li class="page-item <?= $currentPage <= 1 ? 'disabled' : '' ?>">
                    <a class="page-link" href="?page=<?= $currentPage - 1 ?><?= isset($currentCategory) ? '&category=' . $currentCategory : '' ?><?= isset($searchQuery) ? '&search=' . urlencode($searchQuery) : '' ?>">
                        Предыдущая
                    </a>
                </li>
                
                <?php for ($i = max(1, $currentPage - 2); $i <= min($currentPage + 2, $currentPage + 2); $i++): ?>
                    <li class="page-item <?= $i == $currentPage ? 'active' : '' ?>">
                        <a class="page-link" href="?page=<?= $i ?><?= isset($currentCategory) ? '&category=' . $currentCategory : '' ?><?= isset($searchQuery) ? '&search=' . urlencode($searchQuery) : '' ?>">
                            <?= $i ?>
                        </a>
                    </li>
                <?php endfor; ?>
                
                <li class="page-item">
                    <a class="page-link" href="?page=<?= $currentPage + 1 ?><?= isset($currentCategory) ? '&category=' . $currentCategory : '' ?><?= isset($searchQuery) ? '&search=' . urlencode($searchQuery) : '' ?>">
                        Следующая
                    </a>
                </li>
            </ul>
        </nav>
    <?php endif; ?>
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
