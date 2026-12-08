
<?php

class Titulo
{
    private PDO $conexion;

    public function __construct(PDO $db)
    {
        $this->conexion = $db;
    }

    public function obtenerTodas(): array
    {
        $sql = "SELECT t.*, p.nombre_pub
                FROM titulos t
                LEFT JOIN publicadores p
                ON t.id_pub = p.id_pub
                ORDER BY t.titulo ASC";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute();

        return $consulta->fetchAll();
    }

    public function obtenerPorId(string $id): array|false
    {
        $sql = "SELECT * FROM titulos
                WHERE id_titulo = :id";

        $consulta = $this->conexion->prepare($sql);
        $consulta->bindValue(':id', $id);
        $consulta->execute();

        return $consulta->fetch();
    }

    public function obtenerPublicadores(): array
    {
        $sql = "SELECT * FROM publicadores
                ORDER BY nombre_pub ASC";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute();

        return $consulta->fetchAll();
    }

    public function crear(array $datos): bool
    {
        $sql = "INSERT INTO titulos
                (id_titulo, titulo, tipo, id_pub, precio,
                 avance, total_ventas, notas, fecha_pub, contrato)
                VALUES
                (:id, :titulo, :tipo, :publicador, :precio,
                 :avance, :ventas, :notas, :fecha, :contrato)";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([
            ':id' => $datos['id_titulo'],
            ':titulo' => $datos['titulo'],
            ':tipo' => $datos['tipo'],
            ':publicador' => $datos['id_pub'],
            ':precio' => $datos['precio'],
            ':avance' => $datos['avance'],
            ':ventas' => $datos['total_ventas'],
            ':notas' => $datos['notas'],
            ':fecha' => $datos['fecha_pub'],
            ':contrato' => $datos['contrato']
        ]);
    }

    public function actualizar(string $id, array $datos): bool
    {
        $sql = "UPDATE titulos SET
                    titulo = :titulo,
                    tipo = :tipo,
                    id_pub = :publicador,
                    precio = :precio,
                    avance = :avance,
                    total_ventas = :ventas,
                    notas = :notas,
                    fecha_pub = :fecha,
                    contrato = :contrato
                WHERE id_titulo = :id";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([
            ':titulo' => $datos['titulo'],
            ':tipo' => $datos['tipo'],
            ':publicador' => $datos['id_pub'],
            ':precio' => $datos['precio'],
            ':avance' => $datos['avance'],
            ':ventas' => $datos['total_ventas'],
            ':notas' => $datos['notas'],
            ':fecha' => $datos['fecha_pub'],
            ':contrato' => $datos['contrato'],
            ':id' => $id
        ]);
    }

    public function eliminar(string $id): bool
    {
        $sql = "DELETE FROM titulos
                WHERE id_titulo = :id";

        $consulta = $this->conexion->prepare($sql);
        $consulta->bindValue(':id', $id);
        $consulta->execute();

        return $consulta->rowCount() > 0;
    }
}
