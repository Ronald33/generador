<?php
class Venta implements JsonSerializable
{
    private $id;
    private $fechaGuardado;
    private $anulado;
    private $editable;
    private $vendedor;
    private $terminal;

    public function getId() { return $this->id; }
    public function setId($id) { $this->id = $id; }
    public function getFechaGuardado() { return $this->fechaGuardado; }
    public function setFechaGuardado($fechaGuardado) { $this->fechaGuardado = $fechaGuardado; }
    public function getAnulado() { return $this->anulado; }
    public function setAnulado($anulado) { $this->anulado = $anulado; }
    public function getEditable() { return $this->editable; }
    public function setEditable($editable) { $this->editable = $editable; }
    public function getVendedor() { return $this->vendedor; }
    public function setVendedor($vendedor) { $this->vendedor = $vendedor; }
    public function getTerminal() { return $this->terminal; }
    public function setTerminal($terminal) { $this->terminal = $terminal; }

    public function jsonSerialize(): array { return array_merge(get_object_vars($this), ['__class' => get_class($this)]); }
}