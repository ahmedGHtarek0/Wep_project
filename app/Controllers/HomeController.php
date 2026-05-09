<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Product;

class HomeController extends Controller {
    public function index() {
        $productModel = new Product();
        $featured = $productModel->getSmartDiscovery(); // Get 8 randomized pieces
        $discovery = $productModel->getSmartDiscovery(); // Another set for "You'll love"
        
        $this->view('home', [
            'featured' => $featured,
            'discovery' => $discovery,
            'title' => 'Trendy Elite | Luxury Fashion'
        ]);
    }

    public function journal() {
        $this->view('journal', ['title' => 'The Archive | Trendy Journal']);
    }

    public function article() {
        $id = $_GET['id'] ?? 1;
        $this->view('article', ['id' => $id, 'title' => 'Article Details | Trendy Journal']);
    }
}
