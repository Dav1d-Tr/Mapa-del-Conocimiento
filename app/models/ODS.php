<?php
class ODS {
    private int $id;
    private string $nombre;
    private string $categoria;

    public function __construct($id=0,$nombre='',$categoria='') {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->categoria = $categoria;
    }

    public function getId(): int { return $this->id; }
    public function getNombre(): string { return $this->nombre; }
    public function getCategoria(): string { return $this->categoria; }

    public function setId(int $id): void { $this->id = $id; }
    public function setNombre(string $nombre): void { $this->nombre = $nombre; }
    public function setCategoria(string $categoria): void { $this->categoria = $categoria; }
}
?>