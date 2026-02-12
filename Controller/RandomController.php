<?php

require_once __DIR__ . '/../Repository/NumberRepository.php';
require_once __DIR__ . '/../Service/IdGenerator.php';
require_once __DIR__ . '/../Service/RandomGenerator.php';

class RandomController {
    private $numberRepo;
    private $idGenerator;
    private $randomGenerator;
    
    public function __construct(NumberRepository $numberRepo, IdGenerator $idGenerator, RandomGenerator $randomGenerator) {
        $this->numberRepo = $numberRepo;
        $this->idGenerator = $idGenerator;
        $this->randomGenerator = $randomGenerator;
    }
    
    public function handle() {
        $id = $this->idGenerator->generate();
        $number = $this->randomGenerator->generate();
        
        $this->numberRepo->save($id, $number);
        
        return [
            'id' => $id,
            'number' => $number
        ];
    }
}