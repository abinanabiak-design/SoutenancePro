<?php

namespace App\Controller;

use App\Repository\EtudiantRepository;
use App\Repository\EnseignantRepository;
use App\Repository\SoutenanceRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AdminController extends AbstractController
{
    #[Route('/admin', name: 'app_admin')]
    public function index(
        EtudiantRepository $etudiantRepo,
        EnseignantRepository $enseignantRepo,
        SoutenanceRepository $soutenanceRepo): Response
    {
       if ($this->isGranted('ROLE_ENSEIGNANT') && !$this->isGranted('ROLE_ADMIN')) {
            
            // On retrouve l'enseignant grâce à son email de connexion unique
            $enseignantConnecte = $enseignantRepo->findOneBy(['email' => $this->getUser()->getUserIdentifier()]);

            // Sécurité si l'enseignant n'existe pas encore en base
            $soutenancesAPresider = $enseignantConnecte ? $soutenanceRepo->count(['presidentJury' => $enseignantConnecte]) : 0;
            $mesSoutenances = $enseignantConnecte ? $soutenanceRepo->findBy(
                ['presidentJury' => $enseignantConnecte],
                ['date' => 'ASC', 'time' => 'ASC'],
                5
            ) : [];

            return $this->render('admin/dashboard_enseignant.html.twig', [
                'soutenances_compte' => $soutenancesAPresider,
                'soutenances' => $mesSoutenances,
            ]);
        }
        // 2. On récupère les vrais chiffres de la base de données
        $totalEtudiants = $etudiantRepo->count([]);
        $totalEnseignants = $enseignantRepo->count([]);
        $totalSoutenances = $soutenanceRepo->count([]);

        // 3. On récupère les 5 dernières lignes de soutenances programmées
        $dernieresSoutenances = $soutenanceRepo->findBy([], ['id' => 'DESC'], 5);
        return $this->render('admin/dashboard.html.twig', [
            'controller_name' => 'AdminController',
            'total_etudiants' => $totalEtudiants,
            'total_enseignants' => $totalEnseignants,
            'total_soutenances' => $totalSoutenances,
            'soutenances' => $dernieresSoutenances,
        ]);
    }

    
  #[Route('/admin/mes-soutenances", name="app_admin_mes_soutenances')]
 
    public function mesSoutenances(SoutenanceRepository $soutenanceRepo, EnseignantRepository $enseignantRepo): Response
    {
        // On s'assure que seul un enseignant accède à cette liste personnalisée
        $this->denyAccessUnlessGranted('ROLE_ENSEIGNANT');

        $enseignantConnecte = $enseignantRepo->findOneBy(['email' => $this->getUser()->getUserIdentifier()]);
        
        $toutesMesSoutenances = $enseignantConnecte ? $soutenanceRepo->findBy(
            ['presidentJury' => $enseignantConnecte],
            ['date' => 'ASC']
        ) : [];

        return $this->render('admin/mes_soutenances.html.twig', [
            'soutenances' => $toutesMesSoutenances,
        ]);
    }


  #[Route('/admin/mes-jurys", name="app_admin_mes_jurys')]
 
    public function mesJurys(SoutenanceRepository $soutenanceRepo, EnseignantRepository $enseignantRepo): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ENSEIGNANT');

        $enseignantConnecte = $enseignantRepo->findOneBy(['email' => $this->getUser()->getUserIdentifier()]);

        // Optionnel : Ici tu pourrais lister les soutenances où il est simple membre/examinateur 
        // Si ton entité ne gère que le Président pour l'instant, on réutilise la même logique filtrée
        $mesJurys = $enseignantConnecte ? $soutenanceRepo->findBy(
            ['presidentJury' => $enseignantConnecte],
            ['date' => 'ASC']
        ) : [];

        return $this->render('admin/mes_jurys.html.twig', [
            'soutenances' => $mesJurys,
        ]);
    }
}
