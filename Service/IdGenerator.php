<?php

class IdGenerator {
    public function generate() {
        return uniqid('', true);
    }
}