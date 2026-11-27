<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity, ORM\Table(name: 'libros')]
class Libro implements \JsonSerializable {

    #[ORM\Id, ORM\GeneratedValue, ORM\Column(type: 'integer')]
    protected int $id;

    #[ORM\Column(type: 'string', length: 255, nullable: false)]
    protected string $titulo;

    #[ORM\Column(type: 'string', length: 255, nullable: false)]
    protected string $autor;

    #[ORM\Column(type: 'string', length: 255, nullable: false)]
    protected string $editorial;

    #[ORM\Column(type: 'integer')]
    protected int|null $fecha_publicacion;

    #[ORM\Column(type: 'string', length: 20)]
    protected string|null $isbn;

    /**
     * @param string $titulo
     * @param string $autor
     * @param string $editorial
     * @param int|null $fecha_publicacion
     * @param string|null $isbn
     */
    public function __construct(string $titulo, string $autor, string $editorial, ?int $fecha_publicacion = null, ?string $isbn = null)
    {
        $this->id = 0;
        $this->titulo = $titulo;
        $this->autor = $autor;
        $this->editorial = $editorial;
        $this->fecha_publicacion = $fecha_publicacion;
        $this->isbn = $isbn;
    }

    /** @see \JsonSerializable::jsonSerialize() */
    public function jsonSerialize(): mixed
    {
        return [
            'id' => $this->id,
            'titulo' => $this->titulo,
            'autor' => $this->autor,
            'editorial' => $this->editorial,
            'fecha_publicacion' => $this->fecha_publicacion ?? '(null)',
            'isbn' => $this->isbn ?? '(null)'
        ];
    }
}
