<?php
class VentaItem implements JsonSerializable
{
    private $id;
    private $cantidad;
    private $total;
    private $producto;
    private $venta;

    public function getId() { return $this->id; }
    public function setId($id) { $this->id = $id; }
    public function getCantidad() { return $this->cantidad; }
    public function setCantidad($cantidad) { $this->cantidad = $cantidad; }
    public function getTotal() { return $this->total; }
    public function setTotal($total) { $this->total = $total; }
    public function getProducto() { return $this->producto; }
    public function setProducto($producto) { $this->producto = $producto; }
    public function getVenta() { return $this->venta; }
    public function setVenta($venta) { $this->venta = $venta; }

    public function jsonSerialize(): array { return array_merge(get_object_vars($this), ['__class' => get_class($this)]); }
}