<?php
require_once __DIR__ . '/ControlConexionPdo.php';
require_once __DIR__ . '/../models/LineaInvestigacion.php';

class ControlLineaInvestigacion {
    private ControlConexionPdo $conexion;

    public function __construct() {
        $this->conexion = new ControlConexionPdo();
    }

    public function listar(): array {
        $this->conexion->abrirBd();
        $resultado = $this->conexion->ejecutarSelect("SELECT * FROM linea_investigacion");
        $this->conexion->cerrarBd();

        $items = [];
        foreach ($resultado as $fila) {
            $items[] = new LineaInvestigacion($fila['id'], $fila['nombre'], $fila['descripcion']);
        }
        return $items;
    }

    public function buscarPorId(int $id): ?LineaInvestigacion {
        $this->conexion->abrirBd();
        $resultado = $this->conexion->ejecutarSelect(
            "SELECT * FROM linea_investigacion WHERE id = ?",
            [$id]
        );
        $this->conexion->cerrarBd();

        if (!empty($resultado)) {
            $f = $resultado[0];
            return new LineaInvestigacion($f['id'], $f['nombre'], $f['descripcion']);
        }
        return null;
    }

    public function guardar(LineaInvestigacion $l): bool {
        $this->conexion->abrirBd();
        $ok = $this->conexion->ejecutarComandoSql(
            "INSERT INTO linea_investigacion (nombre, descripcion) VALUES (?, ?)",
            [$l->getNombre(), $l->getDescripcion()]
        );
        $this->conexion->cerrarBd();
        return $ok;
    }

    public function modificar(int $idOriginal, LineaInvestigacion $l): bool {
        $this->conexion->abrirBd();
        $ok = $this->conexion->ejecutarComandoSql(
            "UPDATE linea_investigacion SET nombre = ?, descripcion = ? WHERE id = ?",
            [$l->getNombre(), $l->getDescripcion(), $idOriginal]
        );
        $this->conexion->cerrarBd();
        return $ok;
    }

    public function borrar(int $id): bool {
        $this->conexion->abrirBd();
        $ok = $this->conexion->ejecutarComandoSql(
            "DELETE FROM linea_investigacion WHERE id = ?",
            [$id]
        );
        $this->conexion->cerrarBd();
        return $ok;
    }

    public function contar(): int {
        $this->conexion->abrirBd();
        $r = $this->conexion->ejecutarSelect("SELECT COUNT(*) as total FROM linea_investigacion");
        $this->conexion->cerrarBd();
        return (int)($r[0]['total'] ?? 0);
    }
}
?>