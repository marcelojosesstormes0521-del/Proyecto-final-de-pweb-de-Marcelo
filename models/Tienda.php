
<?php

class Tienda
{
    private PDO $conexion;
    private string $tabla = 'tiendas';

    public function __construct(PDO $db)
    {
        $this->conexion = $db;
    }

    public function obtenerTodas(): array
    {
        $sql = "SELECT * FROM {$this->tabla} ORDER BY nombre_tienda ASC";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute();

        return $consulta->fetchAll();
    }

    public function obtenerPorId(string $id): array|false
    {
        $sql = "SELECT * FROM {$this->tabla} WHERE id_tienda = :id";

        $consulta = $this->conexion->prepare($sql);
        $consulta->bindValue(':id', $id);
        $consulta->execute();

        return $consulta->fetch();
    }

    public function crear(array $datos): bool
    {
        $sql = "INSERT INTO {$this->tabla}
                (id_tienda, nombre_tienda, direcc_tienda, ciudad,
                 estado, pais, cod_postal, terminos)
                VALUES
                (:id, :nombre, :direccion, :ciudad,
                 :estado, :pais, :postal, :terminos)";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([
            ':id' => $datos['id_tienda'],
            ':nombre' => $datos['nombre_tienda'],
            ':direccion' => $datos['direcc_tienda'],
            ':ciudad' => $datos['ciudad'],
            ':estado' => $datos['estado'],
            ':pais' => $datos['pais'],
            ':postal' => $datos['cod_postal'],
            ':terminos' => $datos['terminos']
        ]);
    }

    public function actualizar(string $id, array $datos): bool
    {
        $sql = "UPDATE {$this->tabla} SET
                    nombre_tienda = :nombre,
                    direcc_tienda = :direccion,
                    ciudad = :ciudad,
                    estado = :estado,
                    pais = :pais,
                    cod_postal = :postal,
                    terminos = :terminos
                WHERE id_tienda = :id";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([
            ':nombre' => $datos['nombre_tienda'],
            ':direccion' => $datos['direcc_tienda'],
            ':ciudad' => $datos['ciudad'],
            ':estado' => $datos['estado'],
            ':pais' => $datos['pais'],
            ':postal' => $datos['cod_postal'],
            ':terminos' => $datos['terminos'],
            ':id' => $id
        ]);
    }

    public function eliminar(string $id): bool
    {
        $sql = "DELETE FROM {$this->tabla} WHERE id_tienda = :id";

        $consulta = $this->conexion->prepare($sql);
        $consulta->bindValue(':id', $id);
        $consulta->execute();

        return $consulta->rowCount() > 0;
    }
}
