<?php
namespace App\Controller;

use App\Repository\CategoryRepository;
use App\Repository\PostRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DefaultController extends AbstractController
{
    #[Route('/', name: 'default_home', methods: ['GET'])]
    public function home(PostRepository $postRepository): Response
    {
        // return $this->render('default/home.html.twig');

         # Récupérer les derniers articles (Contact du model)
         $posts = $postRepository->findBy([], ['createdAt' => 'DESC']);

         # Transmettre les données à la vue
         return $this->render('default/home.html.twig', [
             'posts' => $posts,
         ]);
    }

      #[Route('/categorie/{slug}', name: 'default_category', methods: ['GET'])]
    public function category($slug, CategoryRepository $categoryRepository): Response
    {

        $category = $categoryRepository->findOneBy([
            'slug' => $slug,
        ]); 
        
        return $this->render('default/categorie.html.twig', [
            'category' => $category,
        ]);



        //  return $this->render('default/categorie.html.twig');
        // return new Response("<h1>Catégorie : $slug</h1>");
    }
    #[Route('/{categorySlug}/{postSlug}_{id}', name: 'default_post', methods: ['GET'])]
    public function post($categorySlug, $postSlug, $id, PostRepository $postRepository): Response
    {

        $post = $postRepository->find($id);

        return $this->render('default/post.html.twig', [
            'post' => $post,
        ]);
    }
}



?>