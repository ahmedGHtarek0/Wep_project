<?php

namespace App\Core;

class Controller {
    protected function view($view, $data = []) {
        extract($data);
        $file = dirname(__DIR__) . "/Views/" . $view . ".php";
        if (file_exists($file)) {
            require_once $file;
        } else {
            die("View $view not found in $file");
        }
    }

    protected function redirect($url) {
        header("Location: " . BASE_URL . $url);
        exit;
    }
}
