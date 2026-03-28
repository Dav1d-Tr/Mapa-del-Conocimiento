<?php
class AreaConocimiento {
    private int $id;
    private string $gran_area;
    private string $area;
    private string $disciplina;

    public function __construct($id=0,$gran_area='',$area='',$disciplina='') {
        $this->id = $id;
        $this->gran_area = $gran_area;
        $this->area = $area;
        $this->disciplina = $disciplina;
    }

    public function getId(): int { return $this->id; }
    public function getGranArea(): string { return $this->gran_area; }
    public function getArea(): string { return $this->area; }
    public function getDisciplina(): string { return $this->disciplina; }

    public function setId(int $id): void { $this->id = $id; }
    public function setGranArea(string $gran_area): void { $this->gran_area = $gran_area; }
    public function setArea(string $area): void { $this->area = $area; }
    public function setDisciplina(string $disciplina): void { $this->disciplina = $disciplina; }
}
?>