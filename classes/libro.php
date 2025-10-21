<?php
class Libro {
    private $id;
    private $titulo;
    private $autor;
    private $categoria;
    private $disponible;

    public function __construct($id, $titulo, $autor, $categoria, $disponible = true) {
        $this->id = $id;
        $this->titulo = $titulo;
        $this->autor = $autor;
        $this->categoria = $categoria;
        $this->disponible = $disponible;
    }

    // Encapsulamiento con Getters y Setters
    public function getId() { return $this->id; }
    public function getTitulo() { return $this->titulo; }
    public function getAutor() { return $this->autor; }
    public function getCategoria() { return $this->categoria; }
    public function estaDisponible() { return $this->disponible; }

    public function prestarLibro() { $this->disponible = false; }
    public function devolverLibro() { $this->disponible = true; }

    public function toArray() {
        return [
            'id' => $this->id,
            'titulo' => $this->titulo,
            'autor' => $this->autor,
            'categoria' => $this->categoria,
            'disponible' => $this->disponible
        ];
    }

    public static function fromArray($data) {
        return new self($data['id'], $data['titulo'], $data['autor'], $data['categoria'], $data['disponible']);
    }
}
