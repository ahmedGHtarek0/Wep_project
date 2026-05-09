<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;
use App\Models\Order;

class UserController extends Controller {
    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/login');
        }
    }

    public function profile() {
        $userModel = new User();
        $orderModel = new Order();
        
        $user = $userModel->findById($_SESSION['user_id']);
        if (!$user) {
            session_destroy();
            $this->redirect('/login');
        }

        $orders = $orderModel->getByUser($_SESSION['user_id']) ?: [];

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'full_name' => $_POST['full_name'],
                'email' => $_POST['email']
            ];
            
            if (!empty($_POST['password'])) {
                $data['password'] = password_hash($_POST['password'], PASSWORD_DEFAULT);
            }

            if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] == 0) {
                $avatarName = time() . '_avatar_' . $_FILES['avatar']['name'];
                move_uploaded_file($_FILES['avatar']['tmp_name'], dirname(__DIR__, 2) . '/public/assets/images/' . $avatarName);
                $data['avatar'] = $avatarName;
            }

            $userModel->update($_SESSION['user_id'], $data);
            $_SESSION['full_name'] = $data['full_name'];
            $this->redirect('/profile');
        }

        $this->view('user/profile', [
            'user' => $user,
            'orders' => $orders,
            'title' => 'My Elite Boutique'
        ]);
    }

    public function orders() {
        $orderModel = new Order();
        $orders = $orderModel->getByUser($_SESSION['user_id']) ?: [];
        $this->view('user/orders', ['orders' => $orders, 'title' => 'My Acquisitions']);
    }

    public function orderDetails($id) {
        $orderModel = new Order();
        $order = $orderModel->getById($id);
        
        if (!$order || $order['user_id'] !== $_SESSION['user_id']) {
            $this->redirect('/orders');
        }

        $this->view('user/order_details', ['order' => $order, 'title' => 'Order Details']);
    }
}
