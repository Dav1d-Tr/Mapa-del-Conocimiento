<?php
class Proyecto {
    private int $id;
    private string $titulo;
    private string $resumen;
    private float $presupuesto;
    private string $tipo_financiacion;
    private string $tipo_fondos;
    private string $fecha_inicio;
    private ?string $fecha_fin;

    public function __construct(
        $id=0,$titulo='',$resumen='',$presupuesto=0,
        $tipo_financiacion='',$tipo_fondos='',
        $fecha_inicio='',$fecha_fin=null
    ){
        $this->id = $id;
        $this->titulo = $titulo;
        $this->resumen = $resumen;
        $this->presupuesto = $presupuesto;
        $this->tipo_financiacion = $tipo_financiacion;
        $this->tipo_fondos = $tipo_fondos;
        $this->fecha_inicio = $fecha_inicio;
        $this->fecha_fin = $fecha_fin;
    }

    public function getId(): int { return $this->id; }
    public function getTitulo(): string { return $this->titulo; }
    public function getResumen(): string { return $this->resumen; }
    public function getPresupuesto(): float { return $this->presupuesto; }
    public function getTipoFinanciacion(): string { return $this->tipo_financiacion; }
    public function getTipoFondos(): string { return $this->tipo_fondos; }
    public function getFechaInicio(): string { return $this->fecha_inicio; }
    public function getFechaFin(): ?string { return $this->fecha_fin; }

    public function setId(int $id): void { $this->id = $id; }
    public function setTitulo(string $t): void { $this->titulo = $t; }
    public function setResumen(string $r): void { $this->resumen = $r; }
    public function setPresupuesto(float $p): void { $this->presupuesto = $p; }
    public function setTipoFinanciacion(string $t): void { $this->tipo_financiacion = $t; }
    public function setTipoFondos(string $t): void { $this->tipo_fondos = $t; }
    public function setFechaInicio(string $f): void { $this->fecha_inicio = $f; }
    public function setFechaFin(?string $f): void { $this->fecha_fin = $f; }
}
?>