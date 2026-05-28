<?php
class ProductoDTO {
    public $id;
    public $codigo;
    public $nombre;
    public $descripcion;
    public $precio;
    public $stock;
    public $stock_minimo;

    public function __construct($id = null, $codigo = '', $nombre = '', $descripcion = '', $precio = 0.0, $stock = 0, $stock_minimo = 5) {
        $this->id = $id;
        $this->codigo = $codigo;
        $this->nombre = $nombre;
        $this->descripcion = $descripcion;
        $this->precio = $precio;
        $this->stock = $stock;
        $this->stock_minimo = $stock_minimo;
    }
}
?>
