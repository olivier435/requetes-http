<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Cookie;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PreferenceController extends AbstractController
{
    #[Route(
        '/preferences',
        name: 'app_preferences',
        methods: ['GET']
    )]
    public function afficher(Request $request): Response
    {
        // Valeur reçue dans cette requete 
        // Sans cookie de ce nom, get () renvoie null.
        $cookieTheme = $request->cookies->get('cours_theme');

        // Valeur utilisée par défaut pour l'affichage.
        $theme = 'clair';

        //Nous n'acceptons que les deux valeurs prévues.
        if (in_array($cookieTheme, ['clair', 'sombre'], true)) {
            $theme = $cookieTheme;
        }

        return $this->render('preference/index.html.twig', [
            'theme' => $theme,
            'cookieTheme' => $cookieTheme,
        ]);
    }

    #[Route(
        '/preferences/theme',
        name: 'app_preferences_theme',
        methods: ['POST']
    )]
    public function memoriserTheme(Request $request): Response
    {
        // //Le choix vient du corps du formulaire POST
        $theme = $request->request->get('theme', '');

        // Refus d'une valeur qui ne fait pas partie des choix autorisé.

        if (!in_array($theme, ['clair', 'sombre'], true)) {
            return new Response(
                'Theme invalide.',
                Response::HTTP_BAD_REQUEST,
                ['Content-Type' => 'text/plain; charset=UTF-8']
            );
        }

        // //Description du cookie que nous demandons au navigateur de conserver,
        $cookie = Cookie::create('cours_theme')
            ->withValue($theme)
            ->withExpires(new \DateTimeImmutable('+30 days'))
            ->withPath('/')
            ->withSecure(false)
            ->withHttpOnly(true)
            ->withSameSite(Cookie::SAMESITE_LAX);

        //Comme dans la partie 6 : le POST sera suivi d'un get

        $response = $this->redirectToRoute(
            'app_preferences',
            [],
            Response::HTTP_SEE_OTHER
        );
        // Ajout de Set-Cookie à la éponse de redirection.
        $response->headers->setCookie($cookie);

        return $response;
    }

    #[Route(
        '/preferences/oubli',
        name: 'app_preferences_oubli',
        methods: ['POST']
    )]
    public function oublierTheme(): Response
    {
        $response = $this->redirectToRoute(
            'app_preferences',
            [],
            Response::HTTP_SEE_OTHER
        );
        // Demande au navigateur de supprimer le cookie
        $response->headers->ClearCookie(
            name: 'cours_theme',
            path: '/',
            domain: null,
            secure: false,
            httpOnly: true,
            sameSite: Cookie::SAMESITE_LAX
        );

        return $response;
    }
}
