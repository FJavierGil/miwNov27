<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity, ORM\Table(name: 'libros')]
class Libro {

    #[ORM\Id, ORM\GeneratedValue, ORM\Column(type: 'integer')]
    protected int $id;

    #[ORM\Column(type: 'string', length: 255, nullable: false)]
    protected string $titulo;

    #[ORM\Column(type: 'string', length: 255, nullable: false)]
    protected string $autor;

    #[ORM\Column(type: 'string', length: 255, nullable: false)]
    protected string $editorial;

    #[ORM\Column(type: 'integer')]
    protected int $fecha_publicacion;

    #[ORM\Column(type: 'string', length: 20, nullable: false)]
    protected string $isbn;
}
