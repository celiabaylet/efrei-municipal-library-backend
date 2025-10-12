<?php

namespace App\Controller;


use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Cookie;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class HomeController extends AbstractController
{
    #[Route('/admin', name: 'app_admin')]
    public function admin(): Response
    {
        return new Response("Zone admin");
    }

    #[Route('/', name: 'app_home')]
    public function index(Request $request): Response
    {
        $darkMode = $request->cookies->get('myapp_dark_mode', 'false');

        return $this->render('home/index.html.twig', [
            'darkMode' => $darkMode,
        ]);
    }

    #[Route('/toggle-dark-mode/{value}', name: 'toggle_dark_mode')]
    public function toggleDarkMode(string $value): Response
    {
        $darkMode = $value === 'true' ? 'true' : 'false';

        // On crée le cookie valide
        $cookie = new Cookie(
            'myapp_dark_mode',    // nom
            $darkMode,            // valeur
            strtotime('+30 days') // expiration
        );

        $response = $this->redirectToRoute('app_home');
        $response->headers->setCookie($cookie);

        return $response;
    }

}
