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
            $productos[] = new ProductoDTO($row['id'], $row['codigo'], $row['nombre'], $row['descripcion'], $row['precio'], $row['stock'], $row['stock_minimo']);
        }
        return $productos;
    }

    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM productos WHERE id = ?");
        $stmt->execute([$id]);
        if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            return new ProductoDTO($row['id'], $row['codigo'], $row['nombre'], $row['descripcion'], $row['precio'], $row['stock'], $row['stock_minimo']);
        }
        return null;
    }

    public function create(ProductoDTO $producto) {
        $stmt = $this->pdo->prepare("INSERT INTO productos (codigo, nombre, descripcion, precio, stock, stock_minimo) VALUES (?, ?, ?, ?, ?, ?)");
        return $stmt->execute([$producto->codigo, $producto->nombre, $producto->descripcion, $producto->precio, $producto->stock, $producto->stock_minimo]);
    }

    public function update(ProductoDTO $producto) {
        $stmt = $this->pdo->prepare("UPDATE productos SET codigo = ?, nombre = ?, descripcion = ?, precio = ?, stock = ?, stock_minimo = ? WHERE id = ?");
        return $stmt->execute([$producto->codigo, $producto->nombre, $producto->descripcion, $producto->precio, $producto->stock, $producto->stock_minimo, $producto->id]);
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
}
?>
