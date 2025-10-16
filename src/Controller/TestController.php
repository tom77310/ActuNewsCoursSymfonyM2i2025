<?php
namespace App\Controller;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class TestController{
    #[Route('/test', name: 'test_test', methods: ['GET'])]
    public function test():Response{
        return new Response('<h1>Test Page à la main</h1>');
    }
}