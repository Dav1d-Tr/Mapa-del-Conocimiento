<?php
class TipoProducto {
    private int $id;
    private string $categoria;
    private string $clase;
    private string $nombre;
    private string $tipologia;

    public function __construct($id=0,$cat='',$clase='',$nombre='',$tipologia='') {
        $this->id = $id;
        $this->categoria = $cat;
        $this->clase = $clase;
        $this->nombre = $nombre;
        $this->tipologia = $tipologia;
    }

    public function getId(): int { return $this->id; }
    public function getCategoria(): string { return $this->categoria; }
    public function getClase(): string { return $this->clase; }
    public function getNombre(): string { return $this->nombre; }
    public function getTipologia(): string { return $this->tipologia; }

    public function setId(int $id): void { $this->id = $id; }
    public function setCategoria(string $c): void { $this->categoria = $c; }
    public function setClase(string $c): void { $this->clase = $c; }
    public function setNombre(string $n): void { $this->nombre = $n; }
    public function setTipologia(string $t): void { $this->tipologia = $t; }
}
?>