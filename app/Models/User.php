<?php

namespace App\Models;

use App\Core\Database;

class User {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function findByUsername($username) {
        $userData = $this->db->get("user:{$username}");
        return $userData ? json_decode($userData, true) : null;
    }

    public function findById($id) {
        $userData = $this->db->get("user_id:{$id}");
        return $userData ? json_decode($userData, true) : null;
    }

    public function update($id, $data) {
        $current = $this->findById($id);
        if (!$current) return false;
        $updated = array_merge($current, $data);
        $json = json_encode($updated);
        $this->db->set("user:{$updated['username']}", $json);
        $this->db->set("user_id:{$id}", $json);
        return true;
    }

    public function create($data) {
        $id = $data['_id'] ?? uniqid();
        $data['_id'] = $id;
        $json = json_encode($data);
        $this->db->set("user:{$data['username']}", $json);
        $this->db->set("user_id:{$id}", $json);
        $this->db->sAdd("users:all", $data['username']);
        return $id;
    }

    public function getAllAdmins() {
        $usernames = $this->db->sMembers("users:all") ?: [];
        $users = [];
        $keys = array_map(function($u) { return "user:{$u}"; }, $usernames);
        $results = $this->db->mGet($keys);
        foreach ($results as $json) if ($json) $users[] = json_decode($json, true);
        return $users;
    }

    // Wishlist Logic
    public function addToWishlist($userId, $productId) {
        return $this->db->sAdd("wishlist:{$userId}", $productId);
    }

    public function removeFromWishlist($userId, $productId) {
        return $this->db->execute("SREM", "wishlist:{$userId}", $productId);
    }

    public function getWishlist($userId) {
        return $this->db->sMembers("wishlist:{$userId}") ?: [];
    }

    public function isInWishlist($userId, $productId) {
        return $this->db->sIsMember("wishlist:{$userId}", $productId);
    }

    public function delete($id) {
        $user = $this->findById($id);
        if (!$user) return false;
        
        $this->db->del("user:{$user['username']}");
        $this->db->del("user_id:{$id}");
        $this->db->execute("SREM", "users:all", $user['username']);
        return true;
    }

    public function updateRole($id, $role) {
        $user = $this->findById($id);
        if (!$user) return false;
        
        $user['role'] = $role;
        $json = json_encode($user);
        $this->db->set("user:{$user['username']}", $json);
        $this->db->set("user_id:{$id}", $json);
        return true;
    }
}
