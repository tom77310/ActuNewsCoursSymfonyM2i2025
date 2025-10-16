<?php
namespace App\Controller;

use Symfony\Component\HttpFoundation\Response;
class AdminController
{
    /**
     * @Route("/path")
     */
    public function gereruser(): Response
    {
       return new Response('Gerer les utilisateurs');
    }
    
    
    
    public function créerArticle(): Response
    {
       return new Response('Créer un article');
    }
}



?>