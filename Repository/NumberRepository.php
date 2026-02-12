<?php

require_once __DIR__ . '/../Interfaces/StorageInterface.php';

class NumberRepository {
    private $storage;
    
    public function __construct(StorageInterface $storage) {
        $this->storage = $storage;
    }
    
    public function save($id, $number) {
        $this->storage->set($id, $number);
        return $id;
    }
    
    public function find($id) {
        return $this->storage->get($id);
    }
    
    public function exists($id) {
        return $this->storage->has($id);
    }
}