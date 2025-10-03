<?php

require_once __DIR__ . '/../Models/Product.php';

class CartController {
    private $productModel;
    
    public function __construct() {
        $this->productModel = new Product();
    }
    
    public function api() {
        header('Content-Type: application/json');
        
        $method = $_SERVER['REQUEST_METHOD'];
        
        switch ($method) {
            case 'GET':
                $this->getCart();
                break;
            case 'POST':
                $this->addToCart();
                break;
            case 'PUT':
                $this->updateCart();
                break;
            case 'DELETE':
                $this->removeFromCart();
                break;
            default:
                http_response_code(405);
                echo json_encode(['error' => 'Метод не поддерживается']);
        }
    }
    
    private function getCart() {
        // В реальном приложении здесь была бы работа с сессией или базой данных
        // Пока возвращаем пустую корзину
        echo json_encode([
            'items' => [],
            'total' => 0,
            'count' => 0
        ]);
    }
    
    private function addToCart() {
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!$input || !isset($input['product_id'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Неверные данные']);
            return;
        }
        
        $productId = (int)$input['product_id'];
        $quantity = isset($input['quantity']) ? (int)$input['quantity'] : 1;
        
        // Проверяем существование товара
        $product = $this->productModel->getById($productId);
        
        if (!$product) {
            http_response_code(404);
            echo json_encode(['error' => 'Товар не найден']);
            return;
        }
        
        if ($product['stock'] < $quantity) {
            http_response_code(400);
            echo json_encode(['error' => 'Недостаточно товара в наличии']);
            return;
        }
        
        // В реальном приложении здесь была бы логика добавления в корзину
        echo json_encode([
            'success' => true,
            'message' => 'Товар добавлен в корзину',
            'product' => [
                'id' => $product['id'],
                'name' => $product['name'],
                'price' => $product['price'],
                'quantity' => $quantity
            ]
        ]);
    }
    
    private function updateCart() {
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!$input || !isset($input['product_id']) || !isset($input['quantity'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Неверные данные']);
            return;
        }
        
        echo json_encode([
            'success' => true,
            'message' => 'Количество товара обновлено'
        ]);
    }
    
    private function removeFromCart() {
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!$input || !isset($input['product_id'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Неверные данные']);
            return;
        }
        
        echo json_encode([
            'success' => true,
            'message' => 'Товар удален из корзины'
        ]);
    }
}
