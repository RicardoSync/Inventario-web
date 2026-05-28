<?php
class ProductoDTO {
    public $id;
    public $codigo;
    public $nombre;
    public $descripcion;
    public $precio;
    public $stock;
    public $stock_minimo;
    public $imagen1;
    public $imagen2;
    public $imagen3;

    public function __construct($id = null, $codigo = '', $nombre = '', $descripcion = '', $precio = 0.0, $stock = 0, $stock_minimo = 5, $imagen1 = null, $imagen2 = null, $imagen3 = null) {
        $this->id = $id;
        $this->codigo = $codigo;
        $this->nombre = $nombre;
        $this->descripcion = $descripcion;
        $this->precio = $precio;
        $this->stock = $stock;
        $this->stock_minimo = $stock_minimo;
        $this->imagen1 = $imagen1;
        $this->imagen2 = $imagen2;
        $this->imagen3 = $imagen3;
    }
}
?>
