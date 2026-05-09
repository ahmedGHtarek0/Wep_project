<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Product;
use App\Models\Order;

class CartController extends Controller {
    public function index() {
        $cart = $_SESSION['cart'] ?? [];
        $this->view('cart', ['cart' => $cart, 'title' => 'Elite Bag']);
    }

    public function add() {
        $productId = $_POST['product_id'] ?? '';
        $qty = (int)($_POST['quantity'] ?? 1);
        $size = $_POST['size'] ?? 'M';

        $productModel = new Product();
        $product = $productModel->getById($productId);

        if ($product) {
            $itemKey = $productId . '_' . $size;
            if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
            
            if (isset($_SESSION['cart'][$itemKey])) {
                $_SESSION['cart'][$itemKey]['quantity'] += $qty;
            } else {
                $_SESSION['cart'][$itemKey] = [
                    'id' => $productId,
                    'name' => $product['name'],
                    'price' => $product['price'],
                    'size' => $size,
                    'quantity' => $qty,
                    'image' => $product['image']
                ];
            }
        }
        $this->redirect('/cart');
    }

    public function remove() {
        $key = $_GET['key'] ?? '';
        if (isset($_SESSION['cart'][$key])) {
            unset($_SESSION['cart'][$key]);
        }
        $this->redirect('/cart');
    }

    public function update() {
        $key = $_GET['key'] ?? '';
        $delta = (int)($_GET['delta'] ?? 0);
        
        if (isset($_SESSION['cart'][$key])) {
            $_SESSION['cart'][$key]['quantity'] += $delta;
            if ($_SESSION['cart'][$key]['quantity'] <= 0) {
                unset($_SESSION['cart'][$key]);
            }
        }
        $this->redirect('/cart');
    }

    public function checkout() {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/login');
        }

        $cart = $_SESSION['cart'] ?? [];
        if (empty($cart)) $this->redirect('/shop');

        $orderModel = new Order();
        $total = array_reduce($cart, function($carry, $item) {
            return $carry + ($item['price'] * $item['quantity']);
        }, 0);

        $orderId = $orderModel->create([
            'user_id' => $_SESSION['user_id'],
            'customer_name' => $_SESSION['full_name'],
            'items' => array_values($cart),
            'total' => $total,
            'status' => 'Pending Confirmation'
        ]);

        unset($_SESSION['cart']);
        $this->view('checkout_success', ['orderId' => $orderId, 'title' => 'Order Completed']);
    }
}
