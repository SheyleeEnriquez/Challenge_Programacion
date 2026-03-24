<?php

class Empleado
{
    private PDO $connection;

    public function __construct()
    {
        $this->connection = Database::getConnection();
    }

    public function getAll(string $name = '', string $code = ''): array
{
    $sql = "
        SELECT
            id_empleado,
            codigo_empleado,
            nombres,
            apellidos,
            nombre_completo,
            cedula,
            email,
            telefono,
            fecha_nacimiento,
            provincia_personal,
            region_personal,
            fecha_ingreso,
            cargo,
            departamento,
            provincia_laboral,
            region_laboral,
            sueldo,
            jornada_parcial,
            jornada_parcial_texto,
            estado_laboral,
            estado_laboral_texto,
            estado_aprobacion,
            created_at,
            updated_at
        FROM v_empleados
        WHERE 1 = 1
    ";

    $params = [];

    if ($name !== '') {
        $sql .= "
            AND (
                nombres COLLATE utf8mb4_unicode_ci LIKE :name_nombres
                OR apellidos COLLATE utf8mb4_unicode_ci LIKE :name_apellidos
                OR nombre_completo COLLATE utf8mb4_unicode_ci LIKE :name_completo
            )
        ";

        $searchName = '%' . $name . '%';
        $params[':name_nombres'] = $searchName;
        $params[':name_apellidos'] = $searchName;
        $params[':name_completo'] = $searchName;
    }

    if ($code !== '') {
        $sql .= " AND codigo_empleado COLLATE utf8mb4_unicode_ci LIKE :code ";
        $params[':code'] = '%' . $code . '%';
    }

    $sql .= " ORDER BY id_empleado DESC";

    $stmt = $this->connection->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll();
}
    public function findById(int $id): array|false
    {
        $sql = "
            SELECT
                e.*
            FROM empleado e
            WHERE e.id_empleado = :id_empleado
              AND e.deleted_at IS NULL
            LIMIT 1
        ";

        $stmt = $this->connection->prepare($sql);
        $stmt->bindValue(':id_empleado', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch();
    }
    public function findDeletedByCedula(string $cedula): array|false
    {
        $sql = "
            SELECT *
            FROM empleado
            WHERE cedula = :cedula
            AND deleted_at IS NOT NULL
            LIMIT 1
        ";

        $stmt = $this->connection->prepare($sql);
        $stmt->execute([
            ':cedula' => $cedula
        ]);

        return $stmt->fetch();
    }

    public function findDeletedByEmail(string $email): array|false
    {
        $sql = "
            SELECT *
            FROM empleado
            WHERE email = :email
            AND deleted_at IS NOT NULL
            LIMIT 1
        ";

        $stmt = $this->connection->prepare($sql);
        $stmt->execute([
            ':email' => $email
        ]);

        return $stmt->fetch();
    }

    public function restoreFromDeleted(int $id, array $data): bool
    {
        $sql = "
            UPDATE empleado
            SET
                nombres = :nombres,
                apellidos = :apellidos,
                cedula = :cedula,
                email = :email,
                telefono = :telefono,
                id_provincia = :id_provincia,
                fecha_nacimiento = :fecha_nacimiento,
                direccion = :direccion,
                observaciones = :observaciones,
                foto = :foto,
                fecha_ingreso = :fecha_ingreso,
                cargo = :cargo,
                departamento = :departamento,
                id_provincia_laboral = :id_provincia_laboral,
                sueldo = :sueldo,
                jornada_parcial = :jornada_parcial,
                observaciones_laborales = :observaciones_laborales,
                estado_laboral = 1,
                estado_aprobacion = 'PENDIENTE',
                fecha_aprobacion = NULL,
                observacion_aprobacion = NULL,
                deleted_at = NULL
            WHERE id_empleado = :id_empleado
        ";

        $stmt = $this->connection->prepare($sql);

        return $stmt->execute([
            ':nombres' => $data['nombres'],
            ':apellidos' => $data['apellidos'],
            ':cedula' => $data['cedula'],
            ':email' => $data['email'],
            ':telefono' => $data['telefono'],
            ':id_provincia' => (int) $data['id_provincia'],
            ':fecha_nacimiento' => $data['fecha_nacimiento'],
            ':direccion' => $data['direccion'] ?? null,
            ':observaciones' => $data['observaciones'] ?? null,
            ':foto' => $data['foto'] ?? null,
            ':fecha_ingreso' => $data['fecha_ingreso'],
            ':cargo' => $data['cargo'],
            ':departamento' => $data['departamento'],
            ':id_provincia_laboral' => (int) $data['id_provincia_laboral'],
            ':sueldo' => $data['sueldo'],
            ':jornada_parcial' => !empty($data['jornada_parcial']) ? 1 : 0,
            ':observaciones_laborales' => $data['observaciones_laborales'] ?? null,
            ':id_empleado' => $id,
        ]);
    }
    public function existsByCedula(string $cedula, ?int $ignoreId = null): bool
    {
        $sql = "
            SELECT COUNT(*) AS total
            FROM empleado
            WHERE cedula = :cedula
              AND deleted_at IS NULL
        ";

        $params = [':cedula' => $cedula];

        if ($ignoreId !== null) {
            $sql .= " AND id_empleado <> :ignore_id";
            $params[':ignore_id'] = $ignoreId;
        }

        $stmt = $this->connection->prepare($sql);
        $stmt->execute($params);

        $result = $stmt->fetch();

        return (int) ($result['total'] ?? 0) > 0;
    }

    public function existsByEmail(string $email, ?int $ignoreId = null): bool
    {
        $sql = "
            SELECT COUNT(*) AS total
            FROM empleado
            WHERE email = :email
              AND deleted_at IS NULL
        ";

        $params = [':email' => $email];

        if ($ignoreId !== null) {
            $sql .= " AND id_empleado <> :ignore_id";
            $params[':ignore_id'] = $ignoreId;
        }

        $stmt = $this->connection->prepare($sql);
        $stmt->execute($params);

        $result = $stmt->fetch();

        return (int) ($result['total'] ?? 0) > 0;
    }

    public function create(array $data): int
    {
        $sql = "
            INSERT INTO empleado (
                nombres,
                apellidos,
                cedula,
                email,
                telefono,
                id_provincia,
                fecha_nacimiento,
                direccion,
                observaciones,
                foto,
                fecha_ingreso,
                cargo,
                departamento,
                id_provincia_laboral,
                sueldo,
                jornada_parcial,
                observaciones_laborales,
                estado_laboral,
                estado_aprobacion
            ) VALUES (
                :nombres,
                :apellidos,
                :cedula,
                :email,
                :telefono,
                :id_provincia,
                :fecha_nacimiento,
                :direccion,
                :observaciones,
                :foto,
                :fecha_ingreso,
                :cargo,
                :departamento,
                :id_provincia_laboral,
                :sueldo,
                :jornada_parcial,
                :observaciones_laborales,
                :estado_laboral,
                :estado_aprobacion
            )
        ";

        $stmt = $this->connection->prepare($sql);

        $stmt->execute([
            ':nombres' => $data['nombres'],
            ':apellidos' => $data['apellidos'],
            ':cedula' => $data['cedula'],
            ':email' => $data['email'],
            ':telefono' => $data['telefono'],
            ':id_provincia' => (int) $data['id_provincia'],
            ':fecha_nacimiento' => $data['fecha_nacimiento'],
            ':direccion' => $data['direccion'] ?? null,
            ':observaciones' => $data['observaciones'] ?? null,
            ':foto' => $data['foto'] ?? null,
            ':fecha_ingreso' => $data['fecha_ingreso'],
            ':cargo' => $data['cargo'],
            ':departamento' => $data['departamento'],
            ':id_provincia_laboral' => (int) $data['id_provincia_laboral'],
            ':sueldo' => $data['sueldo'],
            ':jornada_parcial' => !empty($data['jornada_parcial']) ? 1 : 0,
            ':observaciones_laborales' => $data['observaciones_laborales'] ?? null,
            ':estado_laboral' => 1,
            ':estado_aprobacion' => 'PENDIENTE',
        ]);

        return (int) $this->connection->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $sql = "
            UPDATE empleado
            SET
                nombres = :nombres,
                apellidos = :apellidos,
                cedula = :cedula,
                email = :email,
                telefono = :telefono,
                id_provincia = :id_provincia,
                fecha_nacimiento = :fecha_nacimiento,
                direccion = :direccion,
                observaciones = :observaciones,
                foto = :foto,
                fecha_ingreso = :fecha_ingreso,
                cargo = :cargo,
                departamento = :departamento,
                id_provincia_laboral = :id_provincia_laboral,
                sueldo = :sueldo,
                jornada_parcial = :jornada_parcial,
                observaciones_laborales = :observaciones_laborales,
                estado_laboral = :estado_laboral
            WHERE id_empleado = :id_empleado
              AND deleted_at IS NULL
        ";

        $stmt = $this->connection->prepare($sql);

        return $stmt->execute([
            ':nombres' => $data['nombres'],
            ':apellidos' => $data['apellidos'],
            ':cedula' => $data['cedula'],
            ':email' => $data['email'],
            ':telefono' => $data['telefono'],
            ':id_provincia' => (int) $data['id_provincia'],
            ':fecha_nacimiento' => $data['fecha_nacimiento'],
            ':direccion' => $data['direccion'] ?? null,
            ':observaciones' => $data['observaciones'] ?? null,
            ':foto' => $data['foto'] ?? null,
            ':fecha_ingreso' => $data['fecha_ingreso'],
            ':cargo' => $data['cargo'],
            ':departamento' => $data['departamento'],
            ':id_provincia_laboral' => (int) $data['id_provincia_laboral'],
            ':sueldo' => $data['sueldo'],
            ':jornada_parcial' => !empty($data['jornada_parcial']) ? 1 : 0,
            ':observaciones_laborales' => $data['observaciones_laborales'] ?? null,
            ':estado_laboral' => (int) ($data['estado_laboral'] ?? 1),
            ':id_empleado' => $id,
        ]);
    }

    public function softDelete(int $id): bool
    {
        $sql = "
            UPDATE empleado
            SET deleted_at = NOW()
            WHERE id_empleado = :id_empleado
              AND deleted_at IS NULL
        ";

        $stmt = $this->connection->prepare($sql);
        return $stmt->execute([
            ':id_empleado' => $id,
        ]);
    }

    public function updateApprovalStatus(int $id, string $status, ?string $observation = null): bool
    {
        $fechaAprobacion = in_array($status, ['APROBADO', 'RECHAZADO'], true)
            ? date('Y-m-d H:i:s')
            : null;

        $sql = "
            UPDATE empleado
            SET
                estado_aprobacion = :estado_aprobacion,
                fecha_aprobacion = :fecha_aprobacion,
                observacion_aprobacion = :observacion_aprobacion
            WHERE id_empleado = :id_empleado
            AND deleted_at IS NULL
        ";

        $stmt = $this->connection->prepare($sql);

        return $stmt->execute([
            ':estado_aprobacion' => $status,
            ':fecha_aprobacion' => $fechaAprobacion,
            ':observacion_aprobacion' => $observation,
            ':id_empleado' => $id,
        ]);
    }
}