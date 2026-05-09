<?php

require_once __DIR__ . '/../public/index.php';

use App\Core\Database;

$db = Database::getInstance();

echo "Seeding Redis database using Native Sockets...\n";

// Clear existing Redis data
$keys = $db->keys('*');
if (!empty($keys)) {
    foreach ($keys as $key) $db->del($key);
}

// Seed Users
$userModel = new \App\Models\User();
$userModel->create([
    'username' => 'admin',
    'password' => password_hash('12345', PASSWORD_DEFAULT),
    'email' => 'admin@trendy.com',
    'role' => 'super_admin',
    'full_name' => 'Super Admin'
]);
$userModel->create([
    'username' => 'user',
    'password' => password_hash('12345', PASSWORD_DEFAULT),
    'email' => 'user@gmail.com',
    'role' => 'customer',
    'full_name' => 'John Doe'
]);

// Seed Categories
$categories = ['T-Shirts', 'Hoodies', 'Jackets', 'Jeans', 'Sneakers'];
foreach ($categories as $cat) {
    $db->sAdd("categories:all", $cat);
}

// Seed Products
$productModel = new \App\Models\Product();
$sampleProducts = [
    ['name' => 'Classic White T-Shirt', 'cat' => 'T-Shirts', 'price' => 25],
    ['name' => 'Black Urban Hoodie', 'cat' => 'Hoodies', 'price' => 55],
    ['name' => 'Leather Biker Jacket', 'cat' => 'Jackets', 'price' => 120],
    ['name' => 'Slim Fit Blue Jeans', 'cat' => 'Jeans', 'price' => 45],
    ['name' => 'White Street Sneakers', 'cat' => 'Sneakers', 'price' => 85],
    ['name' => 'Graphic Print Tee', 'cat' => 'T-Shirts', 'price' => 30],
];

foreach ($sampleProducts as $p) {
    $productModel->create([
        'name' => $p['name'],
        'category_name' => $p['cat'],
        'price' => $p['price'],
        'sale_price' => $p['price'] * 0.9,
        'image' => 'sample.jpg',
        'description' => 'Premium ' . $p['name'],
        'sizes' => ['S', 'M', 'L', 'XL'],
        'colors' => ['Black', 'White'],
        'stock' => rand(10, 50),
        'status' => 'active',
        'featured' => (rand(0, 10) > 5)
    ]);
}

echo "✅ Redis Seeded successfully via Native Sockets! Try the site again.\n";
