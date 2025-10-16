<?php
namespace App\Controller;

use Symfony\Component\HttpFoundation\Response;
class ContactController
{
    /**
     * @Route("/path")
     */
    public function contact(): Response
    {
       return new Response('Contact');
    }
}



?>