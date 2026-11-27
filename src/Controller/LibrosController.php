<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route(
    path: '/libros',
    name: 'app_libros_'
)]
class LibrosController {

    const array MIS_LIBROS = [

        [
            'titulo' => 'El Quijote',
            'autor' => 'Miguel de Cervantes',
            'editorial' => 'Francisco de Robles',
            'fecha_publicacion' => 1605,
            'isbn' => '978-84-376-0494-7'
        ],
        [
            'titulo' => 'Cien años de soledad',
            'autor' => 'Gabriel García Márquez',
            'editorial' => 'Editorial Sudamericana',
            'fecha_publicacion' => 1967,
            'isbn' => '978-84-376-0494-8'
        ],
        [
            'titulo' => 'La sombra del viento',
            'autor' => 'Carlos Ruiz Zafón',
            'editorial' => 'Planeta',
            'fecha_publicacion' => 2001,
            'isbn' => '978-84-08-05700-3'
        ]
    ];

    #[Route(
        path: '/',
        name: 'cget',
        methods: ['GET'],
    )]
    public function cget(): Response
    {
        return new Response(json_encode(self::MIS_LIBROS));
    }

}
