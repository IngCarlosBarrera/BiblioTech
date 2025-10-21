<?php
require_once 'classes/Biblioteca.php';

$bib = new Biblioteca();

// Agregar libros
$bib->agregarLibro(new Libro(1, "Cien Años de Soledad", "Gabriel García Márquez", "Realismo mágico"));
$bib->agregarLibro(new Libro(2, "1984", "George Orwell", "Distopía"));

// Buscar libros
$resultado = $bib->buscarPorAutor("Orwell");
foreach ($resultado as $libro) {
    echo "Encontrado: " . $libro->getTitulo() . " por " . $libro->getAutor() . "<br>";
}

// Préstamo
if ($bib->prestarLibro(2)) {
    echo "Libro prestado exitosamente.<br>";
} else {
    echo "El libro no está disponible.<br>";
}

// Mostrar todos los libros
foreach ($bib->listarLibros() as $libro) {
    echo "ID: {$libro->getId()} | Título: {$libro->getTitulo()} | Disponible: " . ($libro->estaDisponible() ? 'Sí' : 'No') . "<br>";
}
