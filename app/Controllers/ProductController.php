<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Product;
use App\Models\User;

class ProductController extends Controller {
    public function index() {
        $productModel = new Product();
        $filters = [];
        if (isset($_GET['category'])) $filters['category_name'] = $_GET['category'];
        if (isset($_GET['name'])) $filters['name'] = $_GET['name'];
        if (isset($_GET['min_price'])) $filters['min_price'] = (float)$_GET['min_price'];
        if (isset($_GET['max_price'])) $filters['max_price'] = (float)$_GET['max_price'];
        
        $sort = ['by' => $_GET['sort'] ?? 'newest'];
        
        $products = $productModel->getAll($filters, $sort);
        $categories = $productModel->getCategories();
        
        $this->view('shop', [
            'products' => $products,
            'categories' => $categories,
            'title' => 'Elite Catalog'
        ]);
    }

    public function show($id) {
        $productModel = new Product();
        $product = $productModel->getById($id);
        
        if (!$product) {
            $this->redirect('/shop');
        }

        $recommendations = $productModel->getRecommendations($product['category_name'], $id);

        $this->view('product', [
            'product' => $product,
            'recommendations' => $recommendations,
            'title' => $product['name'] . ' | Elite Piece'
        ]);
    }
}
