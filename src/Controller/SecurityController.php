<?php

namespace App\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface; // <-- CETTE LIGNE MANQUAIT
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

class SecurityController extends AbstractController
{
    #[Route(path: '/login', name: 'app_login')]
    public function login(AuthenticationUtils $authenticationUtils, EntityManagerInterface $em, UserPasswordHasherInterface $hasher): Response
    {
        // 🚀 SECOURS : Crée l'administrateur automatiquement s'il n'existe pas en base
        $repo = $em->getRepository(User::class);
        if (!$repo->findOneBy(['email' => 'admin@soutenancepro.tg'])) {
            $user = new User();
            $user->setEmail('admin@soutenancepro.tg');
            $user->setRoles(['ROLE_ADMIN']);
            $user->setPassword($hasher->hashPassword($user, 'admin123'));
            
            $em->persist($user);
            $em->flush();
        }

        if ($this->getUser()) {
            return $this->redirectToRoute('app_etudiant_index'); // Redirection temporaire vers les étudiants
        }

        // get the login error if there is one
        $error = $authenticationUtils->getLastAuthenticationError();
        // last username entered by the user
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('security/login.html.twig', [
            'last_username' => $lastUsername,
            'error' => $error,
        ]);
    }

    #[Route(path: '/logout', name: 'app_logout')]
    public function logout(): void
    {
        throw new \LogicException('This method can be blank - it will be intercepted by the logout key on your firewall.');
    }
}
