<?php
namespace App\Controller;

use App\Entity\User;
use App\Form\UserType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserController extends AbstractController
{

    #[Route('/inscription', name: 'user_register', methods: ['GET', 'POST'])]
    public function register(Request $request, EntityManagerInterface $entityManager, UserPasswordHasherInterface $hasher): Response
    {
      // creation d'un nouvel utilisateur
      $user = new User;
      $user->setRoles(['ROLE_USER']); // on lui attribue un role par défault
      
      // dump($user);
      # Récupérer le formulaire
        # 1er paramètre : Le type de formulaire
        # 2ème paramètre : L'entité à laquelle le formulaire est lié
        # ($user : L'objet qui contiendra les données du formulaire )

       $form = $this->createForm(UserType::class, $user);
       $form->handleRequest($request);


       if ($form->isSubmitted() && $form->isValid()) {

        // hashage du mot de passe
        $user->setPassword($hasher->hashPassword($user, $user->getPassword()));

         // Sauvegarder les données dans la base de données
         $entityManager->persist($user);
         $entityManager->flush();

          # Notification de succès
          $this->addFlash('success', 'Votre compte a bien été créé !');

          # Redirection vers la page de connexion
          return $this->redirectToRoute('security_login');
       }

      // afficher le formulaire
      return $this->render('user/register.html.twig', [
         'form' =>$form
      ]);

    }
    
    
    #[Route('/profil', name: 'app_profil', methods: ['GET'])]
    public function profiluser(): Response
    {
       return new Response('Mon Profil');
    }
}



?>