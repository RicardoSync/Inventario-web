<?php
require_once __DIR__ . '/../DTO/ProductoDTO.php';

class ProductoDAO {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAll() {
        $stmt = $this->pdo->query("SELECT * FROM productos");
        $productos = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $productos[] = new ProductoDTO($row['id'], $row['codigo'], $row['nombre'], $row['descripcion'], $row['precio'], $row['stock'], $row['stock_minimo'], $row['imagen1'], $row['imagen2'], $row['imagen3']);
        }
        return $productos;
    }

    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM productos WHERE id = ?");
        $stmt->execute([$id]);
        if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            return new ProductoDTO($row['id'], $row['codigo'], $row['nombre'], $row['descripcion'], $row['precio'], $row['stock'], $row['stock_minimo'], $row['imagen1'], $row['imagen2'], $row['imagen3']);
        }
        return null;
    }

    public function create(ProductoDTO $producto) {
        $stmt = $this->pdo->prepare("INSERT INTO productos (codigo, nombre, descripcion, precio, stock, stock_minimo, imagen1, imagen2, imagen3) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        return $stmt->execute([$producto->codigo, $producto->nombre, $producto->descripcion, $producto->precio, $producto->stock, $producto->stock_minimo, $producto->imagen1, $producto->imagen2, $producto->imagen3]);
    }

    public function update(ProductoDTO $producto) {
        $stmt = $this->pdo->prepare("UPDATE productos SET codigo = ?, nombre = ?, descripcion = ?, precio = ?, stock = ?, stock_minimo = ?, imagen1 = ?, imagen2 = ?, imagen3 = ? WHERE id = ?");
        return $stmt->execute([$producto->codigo, $producto->nombre, $producto->descripcion, $producto->precio, $producto->stock, $producto->stock_minimo, $producto->imagen1, $producto->imagen2, $producto->imagen3, $producto->id]);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM productos WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function addStock($id, $cantidad) {
        $stmt = $this->pdo->prepare("UPDATE productos SET stock = stock + ? WHERE id = ?");
        return $stmt->execute([$cantidad, $id]);
    }

    public function countTotal() {
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM productos");
        return $stmt->fetchColumn();
    }

    public function countLowStock() {
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM productos WHERE stock <= stock_minimo");
        return $stmt->fetchColumn();
    }

    public function removeStock($id, $cantidad) {
        $stmt = $this->pdo->prepare("UPDATE productos SET stock = stock - ? WHERE id = ?");
        return $stmt->execute([$cantidad, $id]);
    }

    public function getLowStockProducts() {
        $stmt = $this->pdo->query("SELECT * FROM productos WHERE stock <= stock_minimo");
        $productos = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $productos[] = new ProductoDTO($row['id'], $row['codigo'], $row['nombre'], $row['descripcion'], $row['precio'], $row['stock'], $row['stock_minimo'], $row['imagen1'], $row['imagen2'], $row['imagen3']);
        }
        return $productos;
    }
}
?>
