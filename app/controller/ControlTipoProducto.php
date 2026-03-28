<?php
require_once __DIR__ . '/ControlConexionPdo.php';
require_once __DIR__ . '/../models/TipoProducto.php';

class ControlTipoProducto {
    private ControlConexionPdo $conexion;

    public function __construct() {
        $this->conexion = new ControlConexionPdo();
    }

    public function listar(): array {
        $this->conexion->abrirBd();
        $resultado = $this->conexion->ejecutarSelect("SELECT * FROM tipo_producto");
        $this->conexion->cerrarBd();

        $items = [];
        foreach ($resultado as $fila) {
            $items[] = new TipoProducto(
                $fila['id'],
                $fila['categoria'],
                $fila['clase'],
                $fila['nombre'],
                $fila['tipologia']
            );
        }
        return $items;
    }

    public function buscarPorId(int $id): ?TipoProducto {
        $this->conexion->abrirBd();
        $resultado = $this->conexion->ejecutarSelect(
            "SELECT * FROM tipo_producto WHERE id = ?",
            [$id]
        );
        $this->conexion->cerrarBd();

        if (!empty($resultado)) {
            $f = $resultado[0];
            return new TipoProducto($f['id'], $f['categoria'], $f['clase'], $f['nombre'], $f['tipologia']);
        }
        return null;
    }

    public function guardar(TipoProducto $t): bool {
        $this->conexion->abrirBd();
        $ok = $this->conexion->ejecutarComandoSql(
            "INSERT INTO tipo_producto (id, categoria, clase, nombre, tipologia) VALUES (?, ?, ?, ?, ?)",
            [$t->getId(), $t->getCategoria(), $t->getClase(), $t->getNombre(), $t->getTipologia()]
        );
        $this->conexion->cerrarBd();
        return $ok;
    }

    public function modificar(int $idOriginal, TipoProducto $t): bool {
        $this->conexion->abrirBd();
        $ok = $this->conexion->ejecutarComandoSql(
            "UPDATE tipo_producto SET categoria = ?, clase = ?, nombre = ?, tipologia = ? WHERE id = ?",
            [$t->getCategoria(), $t->getClase(), $t->getNombre(), $t->getTipologia(), $idOriginal]
        );
        $this->conexion->cerrarBd();
        return $ok;
    }

    public function borrar(int $id): bool {
        $this->conexion->abrirBd();
        $ok = $this->conexion->ejecutarComandoSql(
            "DELETE FROM tipo_producto WHERE id = ?",
            [$id]
        );
        $this->conexion->cerrarBd();
        return $ok;
    }

    public function contar(): int {
        $this->conexion->abrirBd();
        $r = $this->conexion->ejecutarSelect("SELECT COUNT(*) as total FROM tipo_producto");
        $this->conexion->cerrarBd();
        return (int)($r[0]['total'] ?? 0);
    }
}
?>