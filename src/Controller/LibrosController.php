<?php

namespace App\Controller;

use App\Entity\Libro;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route(
    path: '/libros',
    name: 'app_libros_'
)]
class LibrosController extends AbstractController
{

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

    public function __construct(private EntityManagerInterface $entityManager)
    {    }

    #[Route(
        path: '/',
        name: 'cget',
        methods: ['GET'],
    )]
    public function cget(): Response
    {
        $libros = $this->entityManager->getRepository(Libro::class)->findAll();
        // dump($libros);

        return new Response(json_encode($libros));
    }

    #[Route(
        path: '/{id}',
        name: 'getById',
        requirements: ['id' => '\d+'],
        methods: ['GET']
    )]
    public function getById(int $id): Response
    {
        $libro = $this->entityManager->getRepository(Libro::class)->find($id);

        return (null === $libro)
            ? new Response(
                json_encode(['message' => 'Libro no encontrado']),
                404,
                ['Content-Type' => 'application/json']
            )
            : new Response(
                content: json_encode($libro),
                headers: ['Content-Type' => 'application/json']
            );
    }


        #[Route(
        path: '/{isbn}',
        name: 'get',
        methods: ['GET']
    )]
    public function get(string $isbn): Response
    {
        foreach (self::MIS_LIBROS as $libro) {
            if ($libro['isbn'] === $isbn) {

                // dd($libro);

                return new Response(
                    content: json_encode($libro),
                    headers: ['Content-Type' => 'application/json']
                );
            }
        }


        return new Response(
            json_encode(['message' => 'Libro no encontrado']),
            404,
            ['Content-Type' => 'application/json']
        );
    }

    #[Route(
        path: '/loadFixtures',
        name: 'loadFixtures',
        methods: [ 'POST' ]
    )]
    public function loadFixtures(): Response
    {
        foreach (self::MIS_LIBROS as $libro) {
            $newLibro = new Libro(
                titulo: $libro['titulo'],
                autor: $libro['autor'],
                editorial: $libro['editorial'],
                fecha_publicacion: $libro['fecha_publicacion'],
                isbn: $libro['isbn']
            );
            $this->entityManager->persist($newLibro);
        }
        $this->entityManager->flush();
        return new Response(json_encode(['message' => 'Fixtures cargados correctamente']));
    }
}
