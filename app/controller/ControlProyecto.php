<?php
require_once __DIR__ . '/ControlConexionPdo.php';
require_once __DIR__ . '/../models/Proyecto.php';

class ControlProyecto {
    private ControlConexionPdo $conexion;

    public function __construct() {
        $this->conexion = new ControlConexionPdo();
    }

    public function listar(): array {
        $this->conexion->abrirBd();
        $resultado = $this->conexion->ejecutarSelect("SELECT * FROM proyecto");
        $this->conexion->cerrarBd();

        $items = [];
        foreach ($resultado as $fila) {
            $items[] = new Proyecto(
                $fila['id'],
                $fila['titulo'],
                $fila['resumen'],
                $fila['presupuesto'],
                $fila['tipo_financiacion'],
                $fila['tipo_fondos'],
                $fila['fecha_inicio'],
                $fila['fecha_fin']
            );
        }
        return $items;
    }

    public function buscarPorId(int $id): ?Proyecto {
        $this->conexion->abrirBd();
        $resultado = $this->conexion->ejecutarSelect(
            "SELECT * FROM proyecto WHERE id = ?",
            [$id]
        );
        $this->conexion->cerrarBd();

        if (!empty($resultado)) {
            $f = $resultado[0];
            return new Proyecto(
                $f['id'],
                $f['titulo'],
                $f['resumen'],
                $f['presupuesto'],
                $f['tipo_financiacion'],
                $f['tipo_fondos'],
                $f['fecha_inicio'],
                $f['fecha_fin']
            );
        }
        return null;
    }

    public function guardar(Proyecto $p): bool {
        $this->conexion->abrirBd();
        $ok = $this->conexion->ejecutarComandoSql(
            "INSERT INTO proyecto (id, titulo, resumen, presupuesto, tipo_financiacion, tipo_fondos, fecha_inicio, fecha_fin) VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
            [
                $p->getId(),
                $p->getTitulo(),
                $p->getResumen(),
                $p->getPresupuesto(),
                $p->getTipoFinanciacion(),
                $p->getTipoFondos(),
                $p->getFechaInicio(),
                $p->getFechaFin()
            ]
        );
        $this->conexion->cerrarBd();
        return $ok;
    }

    public function modificar(int $idOriginal, Proyecto $p): bool {
        $this->conexion->abrirBd();
        $ok = $this->conexion->ejecutarComandoSql(
            "UPDATE proyecto SET titulo = ?, resumen = ?, presupuesto = ?, tipo_financiacion = ?, tipo_fondos = ?, fecha_inicio = ?, fecha_fin = ? WHERE id = ?",
            [
                $p->getTitulo(),
                $p->getResumen(),
                $p->getPresupuesto(),
                $p->getTipoFinanciacion(),
                $p->getTipoFondos(),
                $p->getFechaInicio(),
                $p->getFechaFin(),
                $idOriginal
            ]
        );
        $this->conexion->cerrarBd();
        return $ok;
    }

    public function borrar(int $id): bool {
        $this->conexion->abrirBd();
        $ok = $this->conexion->ejecutarComandoSql(
            "DELETE FROM proyecto WHERE id = ?",
            [$id]
        );
        $this->conexion->cerrarBd();
        return $ok;
    }

    public function contar(): int {
        $this->conexion->abrirBd();
        $r = $this->conexion->ejecutarSelect("SELECT COUNT(*) as total FROM proyecto");
        $this->conexion->cerrarBd();
        return (int)($r[0]['total'] ?? 0);
    }
}
?> 