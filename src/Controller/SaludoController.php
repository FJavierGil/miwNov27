<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class SaludoController {

    #[Route('/saluda')]
    function saluda(Request $request): Response {
        return new Response('Hola MiW 26-27');
    }

}
