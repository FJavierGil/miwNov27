<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route(
    path: '/saluda',
    name: 'app_saludo_'
)]
class SaludoController {

    #[Route(
        path: '/{name}',
        name: 'getSaluda',
        methods: ['GET']
    )]
    function saluda(Request $request, string $name = 'MiW 26-27' ): Response {
        return new Response('Hola ' . $name);
    }

}
