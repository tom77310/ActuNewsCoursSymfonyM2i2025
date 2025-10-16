<?php
namespace App\Controller;

use Symfony\Component\HttpFoundation\Response;
class MentionsController
{
    /**
     * @Route("/path")
     */
    public function mentions(): Response
    {
       return new Response('Mentions Légales');
    }
}



?>