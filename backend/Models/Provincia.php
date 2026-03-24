<?php

class Provincia
{
    private PDO $connection;

    public function __construct()
    {
        $this->connection = Database::getConnection();
    }

    public function getAll(): array
    {
        $sql = "
            SELECT
                p.id_provincia,
                p.nombre_provincia,
                p.capital_provincia,
                p.descripcion_provincia,
                p.poblacion_provincia,
                p.superficie_provincia,
                p.latitud_provincia,
                p.longitud_provincia,
                p.id_region,
                r.nombre_region
            FROM provincia p
            INNER JOIN region r
                ON r.id_region = p.id_region
            ORDER BY p.nombre_provincia ASC
        ";

        $stmt = $this->connection->query($sql);

        return $stmt->fetchAll();
    }

    public function findById(int $id): array|false
    {
        $sql = "
            SELECT
                p.id_provincia,
                p.nombre_provincia,
                p.capital_provincia,
                p.descripcion_provincia,
                p.poblacion_provincia,
                p.superficie_provincia,
                p.latitud_provincia,
                p.longitud_provincia,
                p.id_region,
                r.nombre_region
            FROM provincia p
            INNER JOIN region r
                ON r.id_region = p.id_region
            WHERE p.id_provincia = :id_provincia
            LIMIT 1
        ";

        $stmt = $this->connection->prepare($sql);
        $stmt->bindValue(':id_provincia', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch();
    }
}