<?php
require_once 'Libro.php';

class Biblioteca {
    private $libros = [];
    private $archivo = __DIR__ . '/../data/libros.json';

    public function __construct() {
        $this->cargarLibros();
    }

    private function cargarLibros() {
        if (file_exists($this->archivo)) {
            $json = file_get_contents($this->archivo);
            $data = json_decode($json, true);
            foreach ($data as $libroData) {
                $this->libros[] = Libro::fromArray($libroData);
            }
        }
    }

    private function guardarLibros() {
        $data = array_map(fn($libro) => $libro->toArray(), $this->libros);
        file_put_contents($this->archivo, json_encode($data, JSON_PRETTY_PRINT));
    }

    public function agregarLibro(Libro $libro) {
        $this->libros[] = $libro;
        $this->guardarLibros();
    }

    public function buscarPorTitulo($titulo) {
        return array_filter($this->libros, fn($libro) => stripos($libro->getTitulo(), $titulo) !== false);
    }

    public function buscarPorAutor($autor) {
        return array_filter($this->libros, fn($libro) => stripos($libro->getAutor(), $autor) !== false);
    }

    public function buscarPorCategoria($categoria) {
        return array_filter($this->libros, fn($libro) => stripos($libro->getCategoria(), $categoria) !== false);
    }

    public function prestarLibro($id) {
        foreach ($this->libros as $libro) {
            if ($libro->getId() == $id && $libro->estaDisponible()) {
                $libro->prestarLibro();
                $this->guardarLibros();
                return true;
            }
        }
        return false;
    }

    public function listarLibros() {
        return $this->libros;
    }
}
