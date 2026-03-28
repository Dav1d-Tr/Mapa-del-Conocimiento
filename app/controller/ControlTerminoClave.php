<?php
require_once __DIR__ . '/ControlConexionPdo.php';
require_once __DIR__ . '/../models/TerminoClave.php';

class ControlTerminoClave {
    private ControlConexionPdo $conexion;

    public function __construct() {
        $this->conexion = new ControlConexionPdo();
    }

    public function listar(): array {
        $this->conexion->abrirBd();
        $resultado = $this->conexion->ejecutarSelect("SELECT * FROM termino_clave");
        $this->conexion->cerrarBd();

        $items = [];
        foreach ($resultado as $fila) {
            $items[] = new TerminoClave($fila['termino'], $fila['termino_ingles']);
        }
        return $items;
    }

    public function buscarPorId(string $termino): ?TerminoClave {
        $this->conexion->abrirBd();
        $resultado = $this->conexion->ejecutarSelect(
            "SELECT * FROM termino_clave WHERE termino = ?",
            [$termino]
        );
        $this->conexion->cerrarBd();

        if (!empty($resultado)) {
            $f = $resultado[0];
            return new TerminoClave($f['termino'], $f['termino_ingles']);
        }
        return null;
    }

    public function guardar(TerminoClave $t): bool {
        $this->conexion->abrirBd();
        $ok = $this->conexion->ejecutarComandoSql(
            "INSERT INTO termino_clave (termino, termino_ingles) VALUES (?, ?)",
            [$t->getTermino(), $t->getTerminoIngles()]
        );
        $this->conexion->cerrarBd();
        return $ok;
    }

    public function modificar(string $terminoOriginal, TerminoClave $t): bool {
        $this->conexion->abrirBd();
        $ok = $this->conexion->ejecutarComandoSql(
            "UPDATE termino_clave SET termino_ingles = ? WHERE termino = ?",
            [$t->getTerminoIngles(), $terminoOriginal]
        );
        $this->conexion->cerrarBd();
        return $ok;
    }

    public function borrar(string $termino): bool {
        $this->conexion->abrirBd();
        $ok = $this->conexion->ejecutarComandoSql(
            "DELETE FROM termino_clave WHERE termino = ?",
            [$termino]
        );
        $this->conexion->cerrarBd();
        return $ok;
    }

    public function contar(): int {
        $this->conexion->abrirBd();
        $r = $this->conexion->ejecutarSelect("SELECT COUNT(*) as total FROM termino_clave");
        $this->conexion->cerrarBd();
        return (int)($r[0]['total'] ?? 0);
    }
}
?>