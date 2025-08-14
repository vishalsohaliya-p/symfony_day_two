<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class HomeController extends AbstractController {

    #[Route('/home', name: 'home')]
    public function home(): Response
    {
        return new Response("Home");
    }

    #[Route('/about', name: 'about')]
    public function about(): Response
    {
        return new Response("About");
    }

    #[Route('/api/status', name: 'status')]
    public function status(): Response
    {
        return new Response('api/satus');
    }

    #[Route('/show/{name}', name: 'show')]
    public function show(string $name): Response
    {
        if (preg_match('/^\d+$/', $name)) {
            throw new NotFoundHttpException("Only strings are allowed, not integers.");
        }
        return $this->render('home/show.html.twig', 
        [
            'name' => $name
        ]);
    }
}