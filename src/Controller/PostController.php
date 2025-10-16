<?php

namespace App\Controller;

use App\Entity\Post;
use App\Form\PostFormType;
use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\String\Slugger\SluggerInterface;

#[Route('/admin')]
final class PostController extends AbstractController{
    #[Route('/createpost', name: 'post_createpost', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function createPost(Request $request, EntityManagerInterface $entityManager, SluggerInterface $slugger, #[Autowire('%kernel.project_dir%/public/uploads/post')] string $imagedirectory): Response
    {

        // on créer un nouvel article
        $post = new Post();
        $post->setCreatedAt(new DateTimeImmutable());
        $post->setUpdatedAt(new DateTimeImmutable());
        // on recupere le formulaire    
        $form = $this->createForm(PostFormType::class, $post);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $imageFile = $form->get('image')->getData();

            if ($imageFile) {
                $originalFilename = pathinfo($imageFile->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = $slugger->slug($originalFilename);
                $newFilename = $safeFilename.'-'.uniqid().'.'.$imageFile->guessExtension();

                try {
                    $imageFile->move($imagedirectory, $newFilename);
                } catch (FileException $e) {
                    
                }
                $post->setImage($newFilename);
            }

            $entityManager->persist($post);
            $entityManager->flush();
            
            # Redirection vers la page de l'article
            return $this->redirectToRoute('default_post', [
                'categorySlug' => $post->getCategory()->getSlug(),
                'postSlug' => $post->getSlug(),
                'id' => $post->getId()
            ]);
        }


        return $this->render('post/createpost.html.twig', [
            'form' => $form,
        ]);
    }
}
