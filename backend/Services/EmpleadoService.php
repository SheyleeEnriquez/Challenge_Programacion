<?php

class EmpleadoService
{
    private Empleado $empleadoModel;
    private EmpleadoValidator $validator;

    public function __construct()
    {
        $this->empleadoModel = new Empleado();
        $this->validator = new EmpleadoValidator();
    }

    public function getAll(string $name = '', string $code = ''): array
    {
        return $this->empleadoModel->getAll($name, $code);
    }

    public function getById(int $id): array
    {
        $employee = $this->empleadoModel->findById($id);

        if (!$employee) {
            return [
                'success' => false,
                'message' => 'Empleado no encontrado.',
                'errors' => [],
                'status_code' => 404,
            ];
        }

        return [
            'success' => true,
            'message' => 'Empleado obtenido correctamente.',
            'data' => $employee,
            'status_code' => 200,
        ];
    }

    public function create(array $data): array
    {
        $errors = $this->validator->validateCreate($data);

        if (!empty($errors)) {
            return [
                'success' => false,
                'message' => 'Existen errores de validación.',
                'errors' => $errors,
                'status_code' => 422,
            ];
        }

        if ($this->empleadoModel->existsByCedula($data['cedula'])) {
            return [
                'success' => false,
                'message' => 'La cédula ya se encuentra registrada.',
                'errors' => [
                    'cedula' => 'La cédula ya se encuentra registrada.'
                ],
                'status_code' => 409,
            ];
        }

        if ($this->empleadoModel->existsByEmail($data['email'])) {
            return [
                'success' => false,
                'message' => 'El correo electrónico ya se encuentra registrado.',
                'errors' => [
                    'email' => 'El correo electrónico ya se encuentra registrado.'
                ],
                'status_code' => 409,
            ];
        }

        $deletedByCedula = $this->empleadoModel->findDeletedByCedula($data['cedula']);
        $deletedByEmail = $this->empleadoModel->findDeletedByEmail($data['email']);

        if (
            $deletedByCedula &&
            $deletedByEmail &&
            (int) $deletedByCedula['id_empleado'] !== (int) $deletedByEmail['id_empleado']
        ) {
            return [
                'success' => false,
                'message' => 'Existe inconsistencia entre registros eliminados con la misma cédula o correo.',
                'errors' => [
                    'general' => 'Revise los registros eliminados antes de continuar.'
                ],
                'status_code' => 409,
            ];
        }

        if ($deletedByCedula || $deletedByEmail) {
            $employeeId = (int) (($deletedByCedula ?: $deletedByEmail)['id_empleado']);
            $this->empleadoModel->restoreFromDeleted($employeeId, $data);
            $employee = $this->empleadoModel->findById($employeeId);

            return [
                'success' => true,
                'message' => 'El empleado existía como eliminado lógico y fue restaurado correctamente.',
                'data' => $employee,
                'status_code' => 200,
            ];
        }

        $employeeId = $this->empleadoModel->create($data);
        $employee = $this->empleadoModel->findById($employeeId);

        return [
            'success' => true,
            'message' => 'Empleado registrado correctamente.',
            'data' => $employee,
            'status_code' => 201,
        ];
    }

    public function update(array $data): array
    {
        $errors = $this->validator->validateUpdate($data);

        if (!empty($errors)) {
            return [
                'success' => false,
                'message' => 'Existen errores de validación.',
                'errors' => $errors,
                'status_code' => 422,
            ];
        }

        $employeeId = (int) $data['id_empleado'];
        $existing = $this->empleadoModel->findById($employeeId);

        if (!$existing) {
            return [
                'success' => false,
                'message' => 'Empleado no encontrado.',
                'errors' => [],
                'status_code' => 404,
            ];
        }

        if ($this->empleadoModel->existsByCedula($data['cedula'], $employeeId)) {
            return [
                'success' => false,
                'message' => 'La cédula ya se encuentra registrada en otro empleado.',
                'errors' => [
                    'cedula' => 'La cédula ya se encuentra registrada en otro empleado.'
                ],
                'status_code' => 409,
            ];
        }

        if ($this->empleadoModel->existsByEmail($data['email'], $employeeId)) {
            return [
                'success' => false,
                'message' => 'El correo electrónico ya se encuentra registrado en otro empleado.',
                'errors' => [
                    'email' => 'El correo electrónico ya se encuentra registrado en otro empleado.'
                ],
                'status_code' => 409,
            ];
        }

        $this->empleadoModel->update($employeeId, $data);
        $employee = $this->empleadoModel->findById($employeeId);

        return [
            'success' => true,
            'message' => 'Empleado actualizado correctamente.',
            'data' => $employee,
            'status_code' => 200,
        ];
    }

    public function delete(int $id): array
    {
        $existing = $this->empleadoModel->findById($id);

        if (!$existing) {
            return [
                'success' => false,
                'message' => 'Empleado no encontrado.',
                'errors' => [],
                'status_code' => 404,
            ];
        }

        $this->empleadoModel->softDelete($id);

        return [
            'success' => true,
            'message' => 'Empleado eliminado lógicamente correctamente.',
            'data' => null,
            'status_code' => 200,
        ];
    }

    public function updateApproval(array $data): array
    {
        $errors = $this->validator->validateApproval($data);

        if (!empty($errors)) {
            return [
                'success' => false,
                'message' => 'Existen errores de validación.',
                'errors' => $errors,
                'status_code' => 422,
            ];
        }

        $employeeId = (int) $data['id_empleado'];
        $existing = $this->empleadoModel->findById($employeeId);

        if (!$existing) {
            return [
                'success' => false,
                'message' => 'Empleado no encontrado.',
                'errors' => [],
                'status_code' => 404,
            ];
        }

        $status = (string) $data['estado_aprobacion'];
        $observation = $data['observacion_aprobacion'] ?? null;

        $this->empleadoModel->updateApprovalStatus($employeeId, $status, $observation);
        $employee = $this->empleadoModel->findById($employeeId);

        return [
            'success' => true,
            'message' => 'Estado de aprobación actualizado correctamente.',
            'data' => $employee,
            'status_code' => 200,
        ];
    }
}