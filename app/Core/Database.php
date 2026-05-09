<?php

namespace App\Core;

class Database {
    private static $instance = null;
    private $handle;

    private function __construct() {
        require_once dirname(__DIR__, 2) . '/config/database.php';
        // Use pfsockopen for persistent connection (much faster)
        $this->handle = pfsockopen(REDIS_HOST, REDIS_PORT, $errno, $errstr, 2);
        if (!$this->handle) die("Redis Connection Error: $errstr ($errno)");
        
        $this->execute("AUTH", REDIS_PASS);
    }

    public static function getInstance() {
        if (self::$instance == null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    public function execute(...$args) {
        $cmd = "*" . count($args) . "\r\n";
        foreach ($args as $arg) $cmd .= "$" . strlen($arg) . "\r\n$arg\r\n";
        fwrite($this->handle, $cmd);
        return $this->parseResponse();
    }

    private function parseResponse() {
        $line = fgets($this->handle);
        if (!$line) return null;
        $type = $line[0];
        $payload = substr($line, 1, -2);
        switch ($type) {
            case '+': return $payload;
            case '-': return null;
            case ':': return (int)$payload;
            case '$':
                if ($payload == '-1') return null;
                $len = (int)$payload;
                $data = '';
                while (strlen($data) < $len) {
                    $data .= fread($this->handle, $len - strlen($data));
                }
                fgets($this->handle); 
                return $data;
            case '*':
                $count = (int)$payload;
                $res = [];
                for ($i = 0; $i < $count; $i++) $res[] = $this->parseResponse();
                return $res;
        }
    }

    public function get($k) { return $this->execute("GET", $k); }
    public function set($k, $v) { return $this->execute("SET", $k, $v); }
    public function sAdd($k, $v) { return $this->execute("SADD", $k, $v); }
    public function sMembers($k) { return $this->execute("SMEMBERS", $k); }
    public function del($k) { return $this->execute("DEL", $k); }
    public function keys($p) { return $this->execute("KEYS", $p); }
    public function lPush($k, $v) { return $this->execute("LPUSH", $k, $v); }
    public function lRange($k, $s, $e) { return $this->execute("LRANGE", $k, (string)$s, (string)$e); }
    
    // NEW: Batch Get for speed
    public function mGet($keys) {
        if (empty($keys)) return [];
        return $this->execute("MGET", ...$keys);
    }
}
