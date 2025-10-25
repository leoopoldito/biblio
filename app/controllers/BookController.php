<?php
// ¡CORRECCIÓN 1: Cargar el modelo!
// El controlador necesita conocer la clase 'Book' para poder usarla.
require_once '../app/models/Book.php';

class BookController {

    private $bookModel;
    private $db;

    public function index() {

        // 1. Creamos una instancia de nuestra clase Database
        $database = new Database();

        // 2. Llamamos a su método connect()
        $db = $database->connect();

        // 3. Creamos una instancia del Modelo (Book)
        // (Esta línea ahora funciona gracias a la Corrección 1)
        $this->bookModel = new Book($db);

        // 4. Ahora el controlador usa el modelo
        $libros = $this->bookModel->getAll();

        // ¡CORRECCIÓN 2: Ruta de la vista!
        // La ruta debe ser relativa y apuntar a tu carpeta 'view'.
        require_once '../app/view/book/Books.php';
    }

    /**
     * Método para mostrar el formulario de agregar
     */
    public function add() {
        // ¡CORRECCIÓN 2 (Repetida): Ruta de la vista!
        require_once '../app/view/book/addBook.php';
    }

    /**
     * Método para guardar el nuevo libro en la BD
     */
    public function store() {
        // 1. Instanciamos Database y conectamos
        $database = new Database();
        $db = $database->connect();

        // 2. Instanciamos el Modelo (Book)
        $this->bookModel = new Book($db);

        // 3. (Validación...)

        // 4. Llamamos al método create del modelo
        $this->bookModel->insert(
            $_POST['id'],
            $_POST['titulo'],
            $_POST['autor'],
            $_POST['anho']
        );

        // ¡CORRECCIÓN 3: Redirección!
        // Redirige a la URL amigable correcta con el nombre de tu proyecto.
        header('Location: /Proyecto-mvccopy/book/index');
    }
}
?>