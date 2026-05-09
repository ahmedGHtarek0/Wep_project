<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Product;
use App\Models\Order;
use App\Models\User;

class AdminController extends Controller {
    public function __construct() {
        if (!isset($_SESSION['role']) || ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'super_admin')) {
            $this->redirect('/login');
        }
    }

    public function dashboard() {
        $productModel = new Product();
        $orderModel = new Order();
        $userModel = new User();
        $orders = $orderModel->getAll();

        $stats = [
            'total_products' => count($productModel->getAll()),
            'total_orders' => count($orders),
            'pending_orders' => count(array_filter($orders, function($o) { return $o['status'] == 'Pending Confirmation'; })),
            'total_users' => count($userModel->getAllAdmins()), 
            'revenue' => array_sum(array_column($orders, 'total')),
            'low_stock' => array_filter($productModel->getAll(), function($p) { return ($p['stock'] ?? 0) < 10; })
        ];

        $this->view('admin/dashboard', [
            'stats' => $stats, 
            'recent_orders' => array_slice($orders, 0, 5),
            'title' => 'Admin Elite Dashboard'
        ]);
    }

    public function orders() {
        $orderModel = new Order();
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if ($_POST['action'] == 'update_status') {
                $orderModel->updateStatus($_POST['id'], $_POST['status']);
            } elseif ($_POST['action'] == 'delete') {
                $orderModel->delete($_POST['id']);
            }
            $this->redirect('/admin/orders');
        }

        $this->view('admin/orders', ['orders' => $orderModel->getAll(), 'title' => 'Order Control']);
    }

    public function users() {
        $userModel = new User();
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if ($_POST['action'] == 'delete') {
                $userModel->delete($_POST['id']);
            } elseif ($_POST['action'] == 'promote') {
                $userModel->updateRole($_POST['id'], 'admin');
            }
            $this->redirect('/admin/users');
        }

        $this->view('admin/users', ['users' => $userModel->getAllAdmins(), 'title' => 'Member Directory']);
    }

    public function profile() {
        $userModel = new User();
        $admin = $userModel->findById($_SESSION['user_id']);

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'full_name' => $_POST['full_name'],
                'email' => $_POST['email']
            ];

            if (!empty($_POST['password'])) {
                $data['password'] = password_hash($_POST['password'], PASSWORD_DEFAULT);
            }

            // Handle Profile Picture
            if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] == 0) {
                $avatarName = time() . '_avatar_' . $_FILES['avatar']['name'];
                move_uploaded_file($_FILES['avatar']['tmp_name'], dirname(__DIR__, 2) . '/public/assets/images/' . $avatarName);
                $data['avatar'] = $avatarName;
            }

            $userModel->create(array_merge($admin, $data)); // Reuses create logic for Update in Redis
            $_SESSION['full_name'] = $data['full_name'];
            $this->redirect('/admin/profile');
        }

        $this->view('admin/profile', ['admin' => $admin, 'title' => 'My Profile']);
    }

    public function products() {
        $productModel = new Product();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // ... existing product logic ...
             $imageName = $_POST['current_image'] ?? 'sample.jpg';
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $imageName = time() . '_' . $_FILES['image']['name'];
                move_uploaded_file($_FILES['image']['tmp_name'], dirname(__DIR__, 2) . '/public/assets/images/' . $imageName);
            }
            $data = ['name' => $_POST['name'], 'category_name' => $_POST['category'], 'price' => (float)$_POST['price'], 'stock' => (int)$_POST['stock'], 'image' => $imageName, 'description' => $_POST['description']];
            if ($_POST['action'] == 'add') $productModel->create($data);
            elseif ($_POST['action'] == 'update') $productModel->update($_POST['id'], $data);
            elseif ($_POST['action'] == 'delete') $productModel->delete($_POST['id']);
            $this->redirect('/admin/products');
        }
        $this->view('admin/products', ['products' => $productModel->getAll(), 'editProduct' => isset($_GET['edit']) ? $productModel->getById($_GET['edit']) : null, 'title' => 'Inventory']);
    }
}
