<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Product;

class ChatbotController extends Controller {
    public function handle() {
        $input = json_decode(file_get_contents('php://input'), true);
        $message = strtolower($input['message'] ?? '');
        
        $response = "I'm sorry, I didn't quite get that. Try asking about 'products', 'sizing', or 'shipping'.";
        
        if (strpos($message, 'product') !== false || strpos($message, 'shop') !== false) {
            $productModel = new Product();
            $featured = $productModel->getFeatured();
            $pName = $featured[0]['name'];
            $response = "Check out our latest arrivals! Our best seller right now is the **$pName**. You can see all items in our Shop section.";
        } elseif (strpos($message, 'size') !== false || strpos($message, 'sizing') !== false) {
            $response = "Most of our clothing follows standard US sizing (S through XL). Each product page has a detailed size guide to help you find the perfect fit!";
        } elseif (strpos($message, 'shipping') !== false) {
            $response = "We offer free standard shipping on orders over $100. Delivery typically takes 3-5 business days.";
        } elseif (strpos($message, 'hello') !== false || strpos($message, 'hi') !== false) {
            $response = "Hello! I'm TrendyAI, your personal shopping assistant. How can I help you today?";
        }

        $this->json(['response' => $response]);
    }
}
