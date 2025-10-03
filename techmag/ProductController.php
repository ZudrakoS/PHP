<?php

require_once __DIR__ . '/../Models/Product.php';
require_once __DIR__ . '/../Models/Category.php';

class ProductController {
    private $productModel;
    private $categoryModel;
    
    public function __construct() {
        $this->productModel = new Product();
        $this->categoryModel = new Category();
    }
    
    public function index() {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 12;
        $offset = ($page - 1) * $limit;
        
        $categoryId = isset($_GET['category']) ? (int)$_GET['category'] : null;
        $search = isset($_GET['search']) ? trim($_GET['search']) : null;
        
        if ($search) {
            $products = $this->productModel->search($search, $limit, $offset);
            $title = "Результаты поиска: " . htmlspecialchars($search);
        } elseif ($categoryId) {
            $products = $this->productModel->getByCategory($categoryId, $limit, $offset);
            $category = $this->categoryModel->getById($categoryId);
            $title = $category ? $category['name'] : "Товары";
        } else {
            $products = $this->productModel->getAll($limit, $offset);
            $title = "Все товары";
        }
        
        $categories = $this->categoryModel->getAll();
        
        $data = [
            'products' => $products,
            'categories' => $categories,
            'title' => $title,
            'currentPage' => $page,
            'currentCategory' => $categoryId,
            'searchQuery' => $search
        ];
        
        $this->render('products/index', $data);
    }
    
    public function show($id) {
        $product = $this->productModel->getById($id);
        
        if (!$product) {
            http_response_code(404);
            echo "Товар не найден";
            return;
        }
        
        $categories = $this->categoryModel->getAll();
        
        $data = [
            'product' => $product,
            'categories' => $categories
        ];
        
        $this->render('products/show', $data);
    }
    
    public function api() {
        header('Content-Type: application/json');
        
        $method = $_SERVER['REQUEST_METHOD'];
        
        switch ($method) {
            case 'GET':
                $this->apiGet();
                break;
            case 'POST':
                $this->apiPost();
                break;
            default:
                http_response_code(405);
                echo json_encode(['error' => 'Метод не поддерживается']);
        }
    }
    
    private function apiGet() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : null;
        
        if ($id) {
            $product = $this->productModel->getById($id);
            if ($product) {
                echo json_encode($product);
            } else {
                http_response_code(404);
                echo json_encode(['error' => 'Товар не найден']);
            }
        } else {
            $products = $this->productModel->getAll();
            echo json_encode($products);
        }
    }
    
    private function apiPost() {
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!$input) {
            http_response_code(400);
            echo json_encode(['error' => 'Неверные данные']);
            return;
        }
        
        // Здесь можно добавить логику для добавления товара в корзину
        // Пока просто возвращаем успешный ответ
        echo json_encode(['success' => true, 'message' => 'Товар добавлен в корзину']);
    }
    
    private function render($view, $data = []) {
        extract($data);
        
        ob_start();
        include __DIR__ . "/../Views/$view.php";
        $content = ob_get_clean();
        
        include __DIR__ . "/../Views/layouts/main.php";
    }
}
