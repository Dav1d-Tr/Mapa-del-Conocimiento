<?php
require_once __DIR__ . '/ControlConexionPdo.php';
require_once __DIR__ . '/../models/AreaConocimiento.php';

class ControlAreaConocimiento {
    private ControlConexionPdo $conexion;

    public function __construct() {
        $this->conexion = new ControlConexionPdo();
    }

    public function listar(): array {
        $this->conexion->abrirBd();
        $resultado = $this->conexion->ejecutarSelect("SELECT * FROM area_conocimiento");
        $this->conexion->cerrarBd();

        $items = [];
        foreach ($resultado as $fila) {
            $items[] = new AreaConocimiento(
                $fila['id'],
                $fila['gran_area'],
                $fila['area'],
                $fila['disciplina']
            );
        }
        return $items;
    }

    public function buscarPorId(int $id): ?AreaConocimiento {
        $this->conexion->abrirBd();
        $resultado = $this->conexion->ejecutarSelect(
            "SELECT * FROM area_conocimiento WHERE id = ?",
            [$id]
        );
        $this->conexion->cerrarBd();

        if (!empty($resultado)) {
            $f = $resultado[0];
            return new AreaConocimiento($f['id'], $f['gran_area'], $f['area'], $f['disciplina']);
        }
        return null;
    }

    public function guardar(AreaConocimiento $a): bool {
        $this->conexion->abrirBd();
        $ok = $this->conexion->ejecutarComandoSql(
            "INSERT INTO area_conocimiento (id, gran_area, area, disciplina) VALUES (?, ?, ?, ?)",
            [$a->getId(), $a->getGranArea(), $a->getArea(), $a->getDisciplina()]
        );
        $this->conexion->cerrarBd();
        return $ok;
    }

    public function modificar(int $idOriginal, AreaConocimiento $a): bool {
        $this->conexion->abrirBd();
        $ok = $this->conexion->ejecutarComandoSql(
            "UPDATE area_conocimiento SET gran_area = ?, area = ?, disciplina = ? WHERE id = ?",
            [$a->getGranArea(), $a->getArea(), $a->getDisciplina(), $idOriginal]
        );
        $this->conexion->cerrarBd();
        return $ok;
    }

    public function borrar(int $id): bool {
        $this->conexion->abrirBd();
        $ok = $this->conexion->ejecutarComandoSql(
            "DELETE FROM area_conocimiento WHERE id = ?",
            [$id]
        );
        $this->conexion->cerrarBd();
        return $ok;
    }

    public function contar(): int {
        $this->conexion->abrirBd();
        $r = $this->conexion->ejecutarSelect("SELECT COUNT(*) as total FROM area_conocimiento");
        $this->conexion->cerrarBd();
        return (int)($r[0]['total'] ?? 0);
    }
}
?>