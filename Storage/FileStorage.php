<?php

class FileStorage implements StorageInterface {
    private $file;
    private $data;
    
    public function __construct($file) {
        $this->file = $file;
        $this->load();
    }
    
    private function load() {
        if (!file_exists($this->file)) {
            file_put_contents($this->file, '{}');
        }
        $this->data = json_decode(file_get_contents($this->file), true);
    }
    
    private function save() {
        file_put_contents($this->file, json_encode($this->data));
    }
    
    public function get(string $id) {
        return $this->data[$id] ?? null;
    }
    
    public function set(string $id, $value) {
        $this->data[$id] = $value;
        $this->save();
    }
    
    public function has(string $id) {
        return isset($this->data[$id]);
    }
}