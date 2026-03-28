<?php
require_once __DIR__ . '/ControlConexionPdo.php';
require_once __DIR__ . '/../models/AreaAplicacion.php';

class ControlAreaAplicacion {
    private ControlConexionPdo $conexion;

    public function __construct() {
        $this->conexion = new ControlConexionPdo();
    }

    public function listar(): array {
        $this->conexion->abrirBd();
        $resultado = $this->conexion->ejecutarSelect("SELECT * FROM area_aplicacion");
        $this->conexion->cerrarBd();

        $items = [];
        foreach ($resultado as $fila) {
            $items[] = new AreaAplicacion($fila['id'], $fila['nombre']);
        }
        return $items;
    }

    public function buscarPorId(int $id): ?AreaAplicacion {
        $this->conexion->abrirBd();
        $resultado = $this->conexion->ejecutarSelect(
            "SELECT * FROM area_aplicacion WHERE id = ?",
            [$id]
        );
        $this->conexion->cerrarBd();

        if (!empty($resultado)) {
            $f = $resultado[0];
            return new AreaAplicacion($f['id'], $f['nombre']);
        }
        return null;
    }

    public function guardar(AreaAplicacion $a): bool {
        $this->conexion->abrirBd();
        $ok = $this->conexion->ejecutarComandoSql(
            "INSERT INTO area_aplicacion (id, nombre) VALUES (?, ?)",
            [$a->getId(), $a->getNombre()]
        );
        $this->conexion->cerrarBd();
        return $ok;
    }

    public function modificar(int $idOriginal, AreaAplicacion $a): bool {
        $this->conexion->abrirBd();
        $ok = $this->conexion->ejecutarComandoSql(
            "UPDATE area_aplicacion SET nombre = ? WHERE id = ?",
            [$a->getNombre(), $idOriginal]
        );
        $this->conexion->cerrarBd();
        return $ok;
    }

    public function borrar(int $id): bool {
        $this->conexion->abrirBd();
        $ok = $this->conexion->ejecutarComandoSql(
            "DELETE FROM area_aplicacion WHERE id = ?",
            [$id]
        );
        $this->conexion->cerrarBd();
        return $ok;
    }

    public function contar(): int {
        $this->conexion->abrirBd();
        $r = $this->conexion->ejecutarSelect("SELECT COUNT(*) as total FROM area_aplicacion");
        $this->conexion->cerrarBd();
        return (int)($r[0]['total'] ?? 0);
    }
}
?>