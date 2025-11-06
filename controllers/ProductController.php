<?php
require_once "models/ProductModel.php";

class ProductController {
    private $model;

    public function __construct() {
        $this->model = new ProductModel();
    }

    public function index() {
        $productos = $this->model->getAll();
        include "views/header.php";
        include "views/list.php";
        include "views/footer.php";
    }

    public function create() {
        $producto = ['nombre'=>'', 'precio'=>'', 'categoria'=>'', 'stock'=>''];
        include "views/header.php";
        include "views/form.php";
        include "views/footer.php";
    }

    public function store() {
        $nombre = trim($_POST['nombre']);
        $precio = $_POST['precio'];
        $categoria = $_POST['categoria'];
        $stock = $_POST['stock'];

        $errores = [];
        if (!$nombre) $errores[] = "El nombre es obligatorio.";
        if ($precio === '' || !is_numeric($precio) || $precio < 0) $errores[] = "Precio inválido.";
        if ($stock === '' || !is_numeric($stock) || $stock < 0) $errores[] = "Stock inválido.";
        if ($this->model->existsByName($nombre)) $errores[] = "Ya existe un producto con ese nombre.";

        if ($errores) {
            include "views/header.php";
            include "views/form.php";
            include "views/footer.php";
            return;
        }

        $this->model->create(compact('nombre','precio','categoria','stock'));
        header("Location: index.php");
    }

    public function edit($id) {
        $producto = $this->model->getById($id);
        include "views/header.php";
        include "views/form.php";
        include "views/footer.php";
    }

    public function update($id) {
        $nombre = trim($_POST['nombre']);
        $precio = $_POST['precio'];
        $categoria = $_POST['categoria'];
        $stock = $_POST['stock'];

        if ($this->model->existsByName($nombre, $id)) {
            echo "<p>Ya existe un producto con ese nombre. <a href='index.php'>Volver</a></p>";
            return;
        }

        $this->model->update($id, compact('nombre','precio','categoria','stock'));
        header("Location: index.php");
    }

    public function delete($id) {
        $this->model->delete($id);
        header("Location: index.php");
    }

    public function show($id) {
        $producto = $this->model->getById($id);
        include "views/header.php";
        include "views/detail.php";
        include "views/footer.php";
    }
}
