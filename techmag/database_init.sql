-- Создание таблиц для интернет-магазина компьютерных девайсов

USE computer_store;

-- Таблица категорий
CREATE TABLE categories (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL UNIQUE
);

-- Таблица продуктов
CREATE TABLE products (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    image_url VARCHAR(255),
    category_id INT(11),
    stock INT(11) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

-- Таблица пользователей
CREATE TABLE users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) NOT NULL UNIQUE,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Таблица заказов
CREATE TABLE orders (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11),
    total_amount DECIMAL(10, 2) NOT NULL,
    status VARCHAR(50) NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Таблица элементов заказа
CREATE TABLE order_items (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    order_id INT(11),
    product_id INT(11),
    quantity INT(11) NOT NULL DEFAULT 1,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Вставка тестовых категорий
INSERT INTO categories (name) VALUES 
('Процессоры'),
('Видеокарты'),
('Материнские платы'),
('Оперативная память'),
('Жесткие диски'),
('SSD накопители'),
('Блоки питания'),
('Корпуса'),
('Мониторы'),
('Клавиатуры'),
('Мыши'),
('Наушники');

-- Вставка тестовых продуктов
INSERT INTO products (name, description, price, image_url, category_id, stock) VALUES 
('Intel Core i7-13700K', 'Высокопроизводительный процессор для игр и работы', 45000.00, 'https://via.placeholder.com/300x300?text=Intel+i7', 1, 15),
('AMD Ryzen 9 7900X', 'Мощный процессор с архитектурой Zen 4', 52000.00, 'https://via.placeholder.com/300x300?text=AMD+Ryzen+9', 1, 12),
('NVIDIA GeForce RTX 4080', 'Топовая видеокарта для 4K гейминга', 120000.00, 'https://via.placeholder.com/300x300?text=RTX+4080', 2, 8),
('AMD Radeon RX 7800 XT', 'Производительная видеокарта для высоких настроек', 85000.00, 'https://via.placeholder.com/300x300?text=RX+7800+XT', 2, 10),
('ASUS ROG STRIX Z790-E', 'Игровая материнская плата с Wi-Fi 6E', 35000.00, 'https://via.placeholder.com/300x300?text=ASUS+Z790', 3, 20),
('MSI MAG B650 TOMAHAWK', 'Надежная материнская плата для AMD', 18000.00, 'https://via.placeholder.com/300x300?text=MSI+B650', 3, 25),
('Corsair Vengeance LPX 32GB', 'Высокоскоростная оперативная память DDR4', 12000.00, 'https://via.placeholder.com/300x300?text=Corsair+32GB', 4, 30),
('G.Skill Trident Z5 RGB 32GB', 'RGB память DDR5 с высокой частотой', 18000.00, 'https://via.placeholder.com/300x300?text=GSkill+DDR5', 4, 22),
('Samsung 980 PRO 1TB', 'Быстрый NVMe SSD накопитель', 8500.00, 'https://via.placeholder.com/300x300?text=Samsung+980', 6, 40),
('WD Black SN850X 2TB', 'Игровой SSD с высокой скоростью', 15000.00, 'https://via.placeholder.com/300x300?text=WD+Black', 6, 18),
('Corsair RM850x', 'Модульный блок питания 850W 80+ Gold', 12000.00, 'https://via.placeholder.com/300x300?text=Corsair+PSU', 7, 35),
('NZXT H7 Flow', 'Современный корпус с отличным охлаждением', 9500.00, 'https://via.placeholder.com/300x300?text=NZXT+H7', 8, 28),
('ASUS TUF Gaming VG27AQ', '27" игровой монитор 1440p 165Hz', 28000.00, 'https://via.placeholder.com/300x300?text=ASUS+Monitor', 9, 15),
('Logitech G Pro X Superlight', 'Беспроводная игровая мышь', 8500.00, 'https://via.placeholder.com/300x300?text=Logitech+Mouse', 11, 45),
('SteelSeries Apex Pro', 'Механическая клавиатура с OLED дисплеем', 15000.00, 'https://via.placeholder.com/300x300?text=SteelSeries+KB', 10, 20),
('Sony WH-1000XM5', 'Беспроводные наушники с шумоподавлением', 25000.00, 'https://via.placeholder.com/300x300?text=Sony+Headphones', 12, 12);
