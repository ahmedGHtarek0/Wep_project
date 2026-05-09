<?php

namespace App\Models;

use App\Core\Database;

class Order {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getById($id) {
        $json = $this->db->get("order:{$id}");
        return $json ? json_decode($json, true) : null;
    }

    public function create($data) {
        $id = uniqid();
        $data['_id'] = $id;
        $data['created_at'] = date('Y-m-d H:i:s');
        $this->db->set("order:{$id}", json_encode($data));
        $this->db->lPush("orders:list", $id);
        return $id;
    }

    public function getAll() {
        $ids = $this->db->lRange("orders:list", 0, -1) ?: [];
        if (empty($ids)) return [];
        $keys = array_map(function($id) { return "order:{$id}"; }, $ids);
        $results = $this->db->mGet($keys);
        
        $orders = [];
        foreach ($results as $json) if ($json) $orders[] = json_decode($json, true);
        return $orders;
    }

    public function getByUser($userId) {
        $all = $this->getAll();
        if (empty($all)) return [];
        return array_values(array_filter($all, function($o) use ($userId) { 
            return isset($o['user_id']) && $o['user_id'] == $userId; 
        }));
    }

    public function updateStatus($id, $status) {
        $order = json_decode($this->db->get("order:{$id}"), true);
        if ($order) {
            $order['status'] = $status;
            return $this->db->set("order:{$id}", json_encode($order));
        }
        return false;
    }

    public function delete($id) {
        $this->db->del("order:{$id}");
        return $this->db->execute("LREM", "orders:list", "0", $id);
    }
}
