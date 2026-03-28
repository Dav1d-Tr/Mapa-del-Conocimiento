<?php
require_once __DIR__ . '/ControlConexionPdo.php';
require_once __DIR__ . '/../models/ODS.php';

class ControlODS {
    private ControlConexionPdo $conexion;

    public function __construct() {
        $this->conexion = new ControlConexionPdo();
    }

    public function listar(): array {
        $this->conexion->abrirBd();
        $resultado = $this->conexion->ejecutarSelect("SELECT * FROM objetivo_desarrollo_sostenible");
        $this->conexion->cerrarBd();

        $items = [];
        foreach ($resultado as $fila) {
            $items[] = new ODS($fila['id'], $fila['nombre'], $fila['categoria']);
        }
        return $items;
    }

    public function buscarPorId(int $id): ?ODS {
        $this->conexion->abrirBd();
        $resultado = $this->conexion->ejecutarSelect(
            "SELECT * FROM objetivo_desarrollo_sostenible WHERE id = ?",
            [$id]
        );
        $this->conexion->cerrarBd();

        if (!empty($resultado)) {
            $f = $resultado[0];
            return new ODS($f['id'], $f['nombre'], $f['categoria']);
        }
        return null;
    }

    public function guardar(ODS $o): bool {
        $this->conexion->abrirBd();
        $ok = $this->conexion->ejecutarComandoSql(
            "INSERT INTO objetivo_desarrollo_sostenible (id, nombre, categoria) VALUES (?, ?, ?)",
            [$o->getId(), $o->getNombre(), $o->getCategoria()]
        );
        $this->conexion->cerrarBd();
        return $ok;
    }

    public function modificar(int $idOriginal, ODS $o): bool {
        $this->conexion->abrirBd();
        $ok = $this->conexion->ejecutarComandoSql(
            "UPDATE objetivo_desarrollo_sostenible SET nombre = ?, categoria = ? WHERE id = ?",
            [$o->getNombre(), $o->getCategoria(), $idOriginal]
        );
        $this->conexion->cerrarBd();
        return $ok;
    }

    public function borrar(int $id): bool {
        $this->conexion->abrirBd();
        $ok = $this->conexion->ejecutarComandoSql(
            "DELETE FROM objetivo_desarrollo_sostenible WHERE id = ?",
            [$id]
        );
        $this->conexion->cerrarBd();
        return $ok;
    }

    public function contar(): int {
        $this->conexion->abrirBd();
        $r = $this->conexion->ejecutarSelect("SELECT COUNT(*) as total FROM objetivo_desarrollo_sostenible");
        $this->conexion->cerrarBd();
        return (int)($r[0]['total'] ?? 0);
    }
}
?>