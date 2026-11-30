<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AccueilController extends AbstractController
{
    // Cette fonction répond quand on va sur l'adresse "/"
    #[Route('/', name: 'app_accueil')]
    public function index(): Response
    {
        // On affiche la page Twig et on lui envoie une variable "nom_appli"
        return $this->render('accueil/index.html.twig', [
            'nom_appli' => 'LabResa',
        ]);
    }
}