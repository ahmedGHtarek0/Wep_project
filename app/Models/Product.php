<?php

namespace App\Models;

use App\Core\Database;

class Product {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll($filters = [], $sort = []) {
        $ids = $this->db->sMembers("products:all") ?: [];
        if (empty($ids)) return [];

        $keys = array_map(function($id) { return "product:{$id}"; }, $ids);
        $results = $this->db->mGet($keys);
        
        $products = [];
        foreach ($results as $json) {
            if (!$json) continue;
            $p = json_decode($json, true);
            
            // Advanced Filtering
            if (isset($filters['category_name']) && $p['category_name'] != $filters['category_name']) continue;
            if (isset($filters['name']) && stripos($p['name'], (string)$filters['name']) === false) continue;
            if (isset($filters['min_price']) && $p['price'] < $filters['min_price']) continue;
            if (isset($filters['max_price']) && $p['price'] > $filters['max_price']) continue;
            
            $products[] = $p;
        }

        // Advanced Sorting
        if (isset($sort['by'])) {
            usort($products, function($a, $b) use ($sort) {
                if ($sort['by'] == 'price_low') return $a['price'] <=> $b['price'];
                if ($sort['by'] == 'price_high') return $b['price'] <=> $a['price'];
                return 0;
            });
        }
        return $products;
    }

    public function getById($id) {
        $data = $this->db->get("product:{$id}");
        return $data ? json_decode($data, true) : null;
    }

    // Recommendation Engine (Category Based)
    public function getRecommendations($category, $excludeId = null) {
        return array_slice(array_filter($this->getAll(['category_name' => $category]), function($p) use ($excludeId) {
            return $p['_id'] != $excludeId;
        }), 0, 4);
    }

    // Smart "People Also Bought" Logic (Simple Simulation)
    public function getSmartDiscovery() {
        $all = $this->getAll();
        shuffle($all);
        return array_slice($all, 0, 8);
    }

    public function create($data) {
        $id = $data['_id'] ?? uniqid();
        $data['_id'] = $id;
        $this->db->set("product:{$id}", json_encode($data));
        $this->db->sAdd("products:all", $id);
        return $id;
    }

    public function update($id, $data) {
        $current = $this->getById($id);
        if (!$current) return false;
        $updated = array_merge($current, $data);
        return $this->db->set("product:{$id}", json_encode($updated));
    }

    public function delete($id) {
        $this->db->del("product:{$id}");
        return $this->db->execute("SREM", "products:all", $id);
    }

    public function getCategories() {
        $cats = $this->db->sMembers("categories:all") ?: [];
        $result = [];
        foreach ($cats as $c) $result[] = ['name' => $c];
        return $result;
    }
}
