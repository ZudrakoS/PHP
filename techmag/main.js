// Основной JavaScript для TechStore

// Корзина покупок
class ShoppingCart {
    constructor() {
        this.items = this.loadCart();
        this.updateCartUI();
        this.bindEvents();
    }

    // Загрузка корзины из localStorage
    loadCart() {
        const saved = localStorage.getItem('techstore_cart');
        return saved ? JSON.parse(saved) : [];
    }

    // Сохранение корзины в localStorage
    saveCart() {
        localStorage.setItem('techstore_cart', JSON.stringify(this.items));
    }

    // Добавление товара в корзину
    addItem(product) {
        const existingItem = this.items.find(item => item.id === product.id);
        
        if (existingItem) {
            existingItem.quantity += product.quantity || 1;
        } else {
            this.items.push({
                id: product.id,
                name: product.name,
                price: parseFloat(product.price),
                image: product.image,
                quantity: product.quantity || 1
            });
        }
        
        this.saveCart();
        this.updateCartUI();
        this.showToast('Товар добавлен в корзину!');
    }

    // Удаление товара из корзины
    removeItem(productId) {
        this.items = this.items.filter(item => item.id !== productId);
        this.saveCart();
        this.updateCartUI();
        this.renderCartModal();
    }

    // Обновление количества товара
    updateQuantity(productId, quantity) {
        const item = this.items.find(item => item.id === productId);
        if (item) {
            if (quantity <= 0) {
                this.removeItem(productId);
            } else {
                item.quantity = quantity;
                this.saveCart();
                this.updateCartUI();
                this.renderCartModal();
            }
        }
    }

    // Получение общего количества товаров
    getTotalItems() {
        return this.items.reduce((total, item) => total + item.quantity, 0);
    }

    // Получение общей стоимости
    getTotalPrice() {
        return this.items.reduce((total, item) => total + (item.price * item.quantity), 0);
    }

    // Обновление UI корзины
    updateCartUI() {
        const cartCount = document.getElementById('cartCount');
        if (cartCount) {
            const totalItems = this.getTotalItems();
            cartCount.textContent = totalItems;
            cartCount.style.display = totalItems > 0 ? 'inline' : 'none';
        }
    }

    // Отображение модального окна корзины
    renderCartModal() {
        const cartContent = document.getElementById('cartContent');
        const checkoutButton = document.getElementById('checkoutButton');
        
        if (!cartContent) return;

        if (this.items.length === 0) {
            cartContent.innerHTML = '<p class="text-muted">Корзина пуста</p>';
            checkoutButton.disabled = true;
            return;
        }

        let html = '';
        this.items.forEach(item => {
            html += `
                <div class="cart-item d-flex align-items-center">
                    <img src="${item.image}" alt="${item.name}" class="cart-item-image me-3">
                    <div class="flex-grow-1">
                        <h6 class="mb-1">${item.name}</h6>
                        <p class="text-muted mb-0">${item.price.toLocaleString()} ₽</p>
                    </div>
                    <div class="quantity-controls me-3">
                        <button type="button" class="btn-quantity-decrease" data-id="${item.id}">-</button>
                        <input type="number" value="${item.quantity}" min="1" class="quantity-input" data-id="${item.id}">
                        <button type="button" class="btn-quantity-increase" data-id="${item.id}">+</button>
                    </div>
                    <div class="text-end">
                        <p class="mb-1 fw-bold">${(item.price * item.quantity).toLocaleString()} ₽</p>
                        <button type="button" class="btn btn-sm btn-outline-danger remove-item" data-id="${item.id}">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            `;
        });

        html += `
            <hr>
            <div class="d-flex justify-content-between align-items-center">
                <h5>Итого:</h5>
                <h5 class="text-primary">${this.getTotalPrice().toLocaleString()} ₽</h5>
            </div>
        `;

        cartContent.innerHTML = html;
        checkoutButton.disabled = false;

        // Привязка событий для кнопок в корзине
        this.bindCartEvents();
    }

    // Привязка событий для корзины
    bindCartEvents() {
        // Увеличение количества
        document.querySelectorAll('.btn-quantity-increase').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const productId = e.target.dataset.id;
                const item = this.items.find(item => item.id === productId);
                if (item) {
                    this.updateQuantity(productId, item.quantity + 1);
                }
            });
        });

        // Уменьшение количества
        document.querySelectorAll('.btn-quantity-decrease').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const productId = e.target.dataset.id;
                const item = this.items.find(item => item.id === productId);
                if (item) {
                    this.updateQuantity(productId, item.quantity - 1);
                }
            });
        });

        // Изменение количества через input
        document.querySelectorAll('.quantity-input').forEach(input => {
            input.addEventListener('change', (e) => {
                const productId = e.target.dataset.id;
                const quantity = parseInt(e.target.value);
                this.updateQuantity(productId, quantity);
            });
        });

        // Удаление товара
        document.querySelectorAll('.remove-item').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const productId = e.target.closest('.remove-item').dataset.id;
                this.removeItem(productId);
            });
        });
    }

    // Привязка основных событий
    bindEvents() {
        // Кнопка корзины
        const cartButton = document.getElementById('cartButton');
        if (cartButton) {
            cartButton.addEventListener('click', (e) => {
                e.preventDefault();
                this.renderCartModal();
                const cartModal = new bootstrap.Modal(document.getElementById('cartModal'));
                cartModal.show();
            });
        }

        // Кнопки "Добавить в корзину"
        document.addEventListener('click', (e) => {
            if (e.target.closest('.add-to-cart')) {
                e.preventDefault();
                const button = e.target.closest('.add-to-cart');
                const product = {
                    id: button.dataset.productId,
                    name: button.dataset.productName,
                    price: button.dataset.productPrice,
                    image: button.dataset.productImage,
                    quantity: this.getQuantityFromPage()
                };
                
                this.addItem(product);
                
                // Анимация кнопки
                button.classList.add('pulse');
                setTimeout(() => button.classList.remove('pulse'), 500);
            }
        });
    }

    // Получение количества с страницы товара
    getQuantityFromPage() {
        const quantityInput = document.getElementById('quantity');
        return quantityInput ? parseInt(quantityInput.value) : 1;
    }

    // Показ уведомления
    showToast(message) {
        const toast = document.getElementById('cartToast');
        if (toast) {
            const toastBody = toast.querySelector('.toast-body');
            if (toastBody) {
                toastBody.textContent = message;
            }
            const bsToast = new bootstrap.Toast(toast);
            bsToast.show();
        }
    }

    // Очистка корзины
    clearCart() {
        this.items = [];
        this.saveCart();
        this.updateCartUI();
        this.renderCartModal();
    }
}

// Управление количеством на странице товара
class ProductQuantity {
    constructor() {
        this.bindEvents();
    }

    bindEvents() {
        const decreaseBtn = document.getElementById('decreaseQty');
        const increaseBtn = document.getElementById('increaseQty');
        const quantityInput = document.getElementById('quantity');

        if (decreaseBtn && increaseBtn && quantityInput) {
            decreaseBtn.addEventListener('click', () => {
                const currentValue = parseInt(quantityInput.value);
                const minValue = parseInt(quantityInput.min);
                if (currentValue > minValue) {
                    quantityInput.value = currentValue - 1;
                }
            });

            increaseBtn.addEventListener('click', () => {
                const currentValue = parseInt(quantityInput.value);
                const maxValue = parseInt(quantityInput.max);
                if (currentValue < maxValue) {
                    quantityInput.value = currentValue + 1;
                }
            });

            quantityInput.addEventListener('input', () => {
                const value = parseInt(quantityInput.value);
                const min = parseInt(quantityInput.min);
                const max = parseInt(quantityInput.max);
                
                if (value < min) quantityInput.value = min;
                if (value > max) quantityInput.value = max;
            });
        }
    }
}

// Сортировка товаров
class ProductSorter {
    constructor() {
        this.bindEvents();
    }

    bindEvents() {
        const sortSelect = document.getElementById('sortSelect');
        if (sortSelect) {
            sortSelect.addEventListener('change', (e) => {
                this.sortProducts(e.target.value);
            });
        }
    }

    sortProducts(sortBy) {
        const productsGrid = document.getElementById('productsGrid');
        if (!productsGrid) return;

        const products = Array.from(productsGrid.children);
        
        products.sort((a, b) => {
            switch (sortBy) {
                case 'price_asc':
                    return this.getPrice(a) - this.getPrice(b);
                case 'price_desc':
                    return this.getPrice(b) - this.getPrice(a);
                case 'name':
                    return this.getName(a).localeCompare(this.getName(b));
                case 'newest':
                default:
                    return this.getId(b) - this.getId(a);
            }
        });

        // Перестановка элементов
        products.forEach(product => {
            productsGrid.appendChild(product);
        });

        // Анимация
        products.forEach((product, index) => {
            setTimeout(() => {
                product.classList.add('fade-in');
            }, index * 50);
        });
    }

    getPrice(element) {
        const priceText = element.querySelector('.text-primary.fw-bold').textContent;
        return parseFloat(priceText.replace(/[^\d]/g, ''));
    }

    getName(element) {
        return element.querySelector('.card-title a').textContent.trim();
    }

    getId(element) {
        return parseInt(element.dataset.productId);
    }
}

// Поиск товаров
class ProductSearch {
    constructor() {
        this.bindEvents();
    }

    bindEvents() {
        const searchForm = document.querySelector('form[method="GET"]');
        if (searchForm) {
            searchForm.addEventListener('submit', (e) => {
                const searchInput = searchForm.querySelector('input[name="search"]');
                if (searchInput && searchInput.value.trim().length < 2) {
                    e.preventDefault();
                    alert('Введите минимум 2 символа для поиска');
                }
            });
        }
    }
}

// Избранное и сравнение (заглушки)
class ProductActions {
    constructor() {
        this.bindEvents();
    }

    bindEvents() {
        // Добавление в избранное
        document.addEventListener('click', (e) => {
            if (e.target.closest('#addToWishlist')) {
                e.preventDefault();
                this.toggleWishlist(e.target.closest('#addToWishlist'));
            }
        });

        // Добавление к сравнению
        document.addEventListener('click', (e) => {
            if (e.target.closest('#compareProduct')) {
                e.preventDefault();
                this.toggleCompare(e.target.closest('#compareProduct'));
            }
        });
    }

    toggleWishlist(button) {
        const icon = button.querySelector('i');
        const isActive = icon.classList.contains('fas');
        
        if (isActive) {
            icon.classList.remove('fas');
            icon.classList.add('far');
            button.classList.remove('btn-primary');
            button.classList.add('btn-outline-primary');
            this.showToast('Товар удален из избранного');
        } else {
            icon.classList.remove('far');
            icon.classList.add('fas');
            button.classList.remove('btn-outline-primary');
            button.classList.add('btn-primary');
            this.showToast('Товар добавлен в избранное');
        }
    }

    toggleCompare(button) {
        const isActive = button.classList.contains('btn-primary');
        
        if (isActive) {
            button.classList.remove('btn-primary');
            button.classList.add('btn-outline-secondary');
            this.showToast('Товар удален из сравнения');
        } else {
            button.classList.remove('btn-outline-secondary');
            button.classList.add('btn-primary');
            this.showToast('Товар добавлен к сравнению');
        }
    }

    showToast(message) {
        const toast = document.getElementById('cartToast');
        if (toast) {
            const toastBody = toast.querySelector('.toast-body');
            if (toastBody) {
                toastBody.textContent = message;
            }
            const bsToast = new bootstrap.Toast(toast);
            bsToast.show();
        }
    }
}

// Ленивая загрузка изображений
class LazyImageLoader {
    constructor() {
        this.initObserver();
    }

    initObserver() {
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        img.src = img.dataset.src || img.src;
                        img.classList.remove('loading');
                        observer.unobserve(img);
                    }
                });
            });

            document.querySelectorAll('img[loading="lazy"]').forEach(img => {
                img.classList.add('loading');
                imageObserver.observe(img);
            });
        }
    }
}

// Инициализация при загрузке страницы
document.addEventListener('DOMContentLoaded', () => {
    // Инициализация компонентов
    window.cart = new ShoppingCart();
    new ProductQuantity();
    new ProductSorter();
    new ProductSearch();
    new ProductActions();
    new LazyImageLoader();

    // Плавная прокрутка для якорных ссылок
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Анимация появления элементов при прокрутке
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('fade-in');
            }
        });
    }, observerOptions);

    document.querySelectorAll('.product-card').forEach(card => {
        observer.observe(card);
    });
});

// Обработка ошибок загрузки изображений
document.addEventListener('error', (e) => {
    if (e.target.tagName === 'IMG') {
        e.target.src = 'https://via.placeholder.com/300x300?text=Изображение+недоступно';
    }
}, true);

// Экспорт для использования в других скриптах
window.TechStore = {
    cart: null,
    init: () => {
        if (!window.cart) {
            window.cart = new ShoppingCart();
        }
    }
};
