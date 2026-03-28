<?php
class Aliado {
    private int $nit;
    private string $razon_social;
    private string $nombre_contacto;
    private string $correo;
    private string $telefono;
    private string $ciudad;

    public function __construct($nit=0,$razon='',$contacto='',$correo='',$telefono='',$ciudad='') {
        $this->nit = $nit;
        $this->razon_social = $razon;
        $this->nombre_contacto = $contacto;
        $this->correo = $correo;
        $this->telefono = $telefono;
        $this->ciudad = $ciudad;
    }

    public function getNit(): int { return $this->nit; }
    public function getRazonSocial(): string { return $this->razon_social; }
    public function getNombreContacto(): string { return $this->nombre_contacto; }
    public function getCorreo(): string { return $this->correo; }
    public function getTelefono(): string { return $this->telefono; }
    public function getCiudad(): string { return $this->ciudad; }

    public function setNit(int $nit): void { $this->nit = $nit; }
    public function setRazonSocial(string $r): void { $this->razon_social = $r; }
    public function setNombreContacto(string $c): void { $this->nombre_contacto = $c; }
    public function setCorreo(string $correo): void { $this->correo = $correo; }
    public function setTelefono(string $tel): void { $this->telefono = $tel; }
    public function setCiudad(string $c): void { $this->ciudad = $c; }
}
?>