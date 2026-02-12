<?php
interface StorageInterface {
    public function get(string $id);
    public function set(string $id, $value);
    public function has(string $id);
}