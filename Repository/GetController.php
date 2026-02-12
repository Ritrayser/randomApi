<?php

require_once __DIR__ . '/NumberRepository.php';

class GetController {
    private $numberRepo;
    
    public function __construct(NumberRepository $numberRepo) {
        $this->numberRepo = $numberRepo;
    }
    
    public function handle($id) {
        if (!$this->numberRepo->exists($id)) {
            http_response_code(404);
            return ['error' => 'Number not found'];
        }
        
        $number = $this->numberRepo->find($id);
        return ['id' => $id, 'number' => $number];
    }
}