<?php
class TerminoClave {
    private string $termino;
    private ?string $termino_ingles;

    public function __construct($termino='',$termino_ingles=null) {
        $this->termino = $termino;
        $this->termino_ingles = $termino_ingles;
    }

    public function getTermino(): string { return $this->termino; }
    public function getTerminoIngles(): ?string { return $this->termino_ingles; }

    public function setTermino(string $termino): void { $this->termino = $termino; }
    public function setTerminoIngles(?string $termino_ingles): void { $this->termino_ingles = $termino_ingles; }
}
?>