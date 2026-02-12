<?php

class RandomGenerator {
    public function generate($min = 1, $max = 100) {
        return rand($min, $max);
    }
}