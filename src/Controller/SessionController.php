<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class SessionController extends AbstractController
{
    #[Route(
        '/session/compteur',
        name: 'app_session_compteur',
        methods: ['GET']
    )]
    public function afficher(Request $request): Response
    {
        // Accès à la session associée à cette requête
        $session = $request->getSession();

        // Première utilisation : création de note donnée de démonstration.
        if (!$session->has('cours_compteur')) {
            $session->set('cours_compteur', 0);
        }

        // Lecture de la valeur conservée dans cette session.
        $compteur = $session->get('cours_compteur');

        return $this->render('session/compteur.html.twig', [
            'compteur' => $compteur,
        ]);
    }
    #[Route(
        '/session/compteur/ajouter',
        name: 'app_session_compteur_ajouter',
        methods: ['POST']
    )]
    public function ajouter(Request $request): Response
    {
        // Accès à la session associée à cette requête
        $session = $request->getSession();

        // si la donnée est absente , nous partons de zero
        $compteur = $session->get('cours_compteur', 0);

        // Calcul effectué dans la variable locale
        $compteur = $compteur + 1;
        // Conservation de la nouvelle valeur dans la session
        $session->set('cours_compteur', $compteur);

        return $this->redirectToRoute(
            'app_session_compteur',
            [],
            Response::HTTP_SEE_OTHER

        );
    }

    #[Route(
        '/session/compteur/reinitialiser',
        name: 'app_session_compteur_reinitialiser',
        methods: ['POST']
    )]
    public function reinitialiser(Request $request): Response
    {
        $session = $request->getSession();

        // remet le compteur à zero
        $session->set('cours_compteur', 0);

        return $this->redirectToRoute(
            'app_session_compteur',
            [],
            Response::HTTP_SEE_OTHER
        );
    }
    //Demande fin de session
    #[Route(
        '/session/recommencer',
        name: 'app_session_recommencer',
        methods: ['POST']
    )]
    public function recommencer(Request $request): Response
    {
        $session = $request->getSession();
        $session->start();
        // efface les donnnées et renouvelle l'identifiant
        // en détruisant l'ancienne session

        $session->invalidate();

        //première donnée de notre nouvelle session
        $session->set('cours_compteur', 0);

        return $this->redirectToRoute(
            'app_session_compteur',
            [],
            Response::HTTP_SEE_OTHER
        );
    }
    #[Route(
        '/session/compteur/ajouter-cinq',
        name: 'app_session_compteur_ajouter_cinq',
        methods: ['POST']
    )]
    public function ajouterCinq(Request $request): Response
    {
        // Accès à la session associée à cette requête
        $session = $request->getSession();

        // si la donnée est absente , nous partons de zero
        $compteur = $session->get('cours_compteur', 0);

        // Calcul effectué dans la variable locale
        $compteur = $compteur + 5;
        // Conservation de la nouvelle valeur dans la session
        $session->set('cours_compteur', $compteur);

        return $this->redirectToRoute(
            'app_session_compteur',
            [],
            Response::HTTP_SEE_OTHER

        );
    }
}
