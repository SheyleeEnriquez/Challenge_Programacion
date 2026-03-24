<?php

class EmpleadoValidator
{
    public function validateCreate(array $data): array
    {
        return $this->validateCommon($data, false);
    }

    public function validateUpdate(array $data): array
    {
        $errors = $this->validateCommon($data, true);

        if (!isset($data['id_empleado']) || !$this->isPositiveInteger($data['id_empleado'])) {
            $errors['id_empleado'] = 'El id del empleado es obligatorio y debe ser numérico.';
        }

        if (
            isset($data['estado_laboral']) &&
            !$this->isAllowedEstadoLaboral($data['estado_laboral'])
        ) {
            $errors['estado_laboral'] = 'El estado laboral no es válido.';
        }

        return $errors;
    }

    public function validateApproval(array $data): array
    {
        $errors = [];

        if (!isset($data['id_empleado']) || !$this->isPositiveInteger($data['id_empleado'])) {
            $errors['id_empleado'] = 'El id del empleado es obligatorio y debe ser numérico.';
        }

        if (
            !isset($data['estado_aprobacion']) ||
            !$this->isAllowedEstadoAprobacion((string) $data['estado_aprobacion'])
        ) {
            $errors['estado_aprobacion'] = 'El estado de aprobación no es válido.';
        }

        return $errors;
    }

    private function validateCommon(array $data, bool $isUpdate): array
    {
        $errors = [];

        $requiredFields = [
            'nombres' => 'Los nombres son obligatorios.',
            'apellidos' => 'Los apellidos son obligatorios.',
            'cedula' => 'La cédula es obligatoria.',
            'email' => 'El correo electrónico es obligatorio.',
            'telefono' => 'El teléfono es obligatorio.',
            'id_provincia' => 'La provincia personal es obligatoria.',
            'fecha_nacimiento' => 'La fecha de nacimiento es obligatoria.',
            'fecha_ingreso' => 'La fecha de ingreso es obligatoria.',
            'cargo' => 'El cargo es obligatorio.',
            'departamento' => 'El departamento es obligatorio.',
            'id_provincia_laboral' => 'La provincia laboral es obligatoria.',
            'sueldo' => 'El sueldo es obligatorio.',
        ];
        if (!isset($errors['nombres']) && !$this->isOnlyLetters((string) $data['nombres'])) {
            $errors['nombres'] = 'Los nombres no deben contener números ni caracteres especiales.';
        }

        if (!isset($errors['apellidos']) && !$this->isOnlyLetters((string) $data['apellidos'])) {
            $errors['apellidos'] = 'Los apellidos no deben contener números ni caracteres especiales.';
        }
        foreach ($requiredFields as $field => $message) {
            if (!isset($data[$field]) || trim((string) $data[$field]) === '') {
                $errors[$field] = $message;
            }
        }

        if (!isset($errors['cedula']) && !$this->isValidCedulaEcuador((string) $data['cedula'])) {
            $errors['cedula'] = 'La cédula no es válida.';
        }

        if (!isset($errors['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'El correo electrónico no tiene un formato válido.';
        }

        if (!isset($errors['telefono']) && !$this->isDigitsOnly((string) $data['telefono'])) {
            $errors['telefono'] = 'El teléfono debe contener solo números.';
        }

        if (!isset($errors['telefono']) && strlen((string) $data['telefono']) < 7) {
            $errors['telefono'] = 'El teléfono debe tener al menos 7 dígitos.';
        }

        if (!isset($errors['id_provincia']) && !$this->isPositiveInteger($data['id_provincia'])) {
            $errors['id_provincia'] = 'La provincia personal no es válida.';
        }

        if (!isset($errors['id_provincia_laboral']) && !$this->isPositiveInteger($data['id_provincia_laboral'])) {
            $errors['id_provincia_laboral'] = 'La provincia laboral no es válida.';
        }

        if (!isset($errors['fecha_nacimiento']) && !$this->isValidDate((string) $data['fecha_nacimiento'])) {
            $errors['fecha_nacimiento'] = 'La fecha de nacimiento no es válida.';
        }

        if (!isset($errors['fecha_nacimiento']) && !$this->isAdult((string) $data['fecha_nacimiento'])) {
            $errors['fecha_nacimiento'] = 'El empleado debe tener al menos 18 años.';
        }

        if (!isset($errors['fecha_ingreso']) && !$this->isValidDate((string) $data['fecha_ingreso'])) {
            $errors['fecha_ingreso'] = 'La fecha de ingreso no es válida.';
        }

        if (
            !isset($errors['fecha_nacimiento']) &&
            !isset($errors['fecha_ingreso']) &&
            strtotime($data['fecha_ingreso']) < strtotime($data['fecha_nacimiento'])
        ) {
            $errors['fecha_ingreso'] = 'La fecha de ingreso no puede ser anterior a la fecha de nacimiento.';
        }

        if (!isset($errors['sueldo']) && !$this->isValidDecimal($data['sueldo'])) {
            $errors['sueldo'] = 'El sueldo debe ser un valor numérico válido.';
        }

        if (!isset($errors['sueldo']) && (float) $data['sueldo'] < 0) {
            $errors['sueldo'] = 'El sueldo no puede ser negativo.';
        }

        if ($isUpdate && isset($data['estado_laboral']) && !$this->isAllowedEstadoLaboral($data['estado_laboral'])) {
            $errors['estado_laboral'] = 'El estado laboral no es válido.';
        }

        return $errors;
    }

    private function isDigitsOnly(string $value): bool
    {
        return preg_match('/^\d+$/', $value) === 1;
    }

    private function isPositiveInteger(mixed $value): bool
    {
        return filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) !== false;
    }

    private function isValidDate(string $value): bool
    {
        $date = DateTime::createFromFormat('Y-m-d', $value);

        return $date && $date->format('Y-m-d') === $value;
    }

    private function isAdult(string $birthDate): bool
    {
        $date = DateTime::createFromFormat('Y-m-d', $birthDate);

        if (!$date || $date->format('Y-m-d') !== $birthDate) {
            return false;
        }

        $today = new DateTime();
        $age = $today->diff($date)->y;

        return $age >= 18;
    }

    private function isOnlyLetters(string $value): bool
    {
        return preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚüÜñÑ\s]+$/u', $value) === 1;
    }

    private function isValidDecimal(mixed $value): bool
    {
        return is_numeric($value);
    }

    private function isAllowedEstadoLaboral(mixed $value): bool
    {
        return in_array((int) $value, [1, 9], true);
    }

    private function isAllowedEstadoAprobacion(string $value): bool
    {
        return in_array($value, ['PENDIENTE', 'APROBADO', 'RECHAZADO'], true);
    }

    private function isValidCedulaEcuador(string $cedula): bool
    {
        if (!preg_match('/^\d{10}$/', $cedula)) {
            return false;
        }

        $provinceCode = (int) substr($cedula, 0, 2);
        if ($provinceCode < 1 || $provinceCode > 24) {
            return false;
        }

        $thirdDigit = (int) $cedula[2];
        if ($thirdDigit >= 6) {
            return false;
        }

        $coefficients = [2, 1, 2, 1, 2, 1, 2, 1, 2];
        $sum = 0;

        for ($i = 0; $i < 9; $i++) {
            $value = ((int) $cedula[$i]) * $coefficients[$i];
            if ($value >= 10) {
                $value -= 9;
            }
            $sum += $value;
        }

        $verifier = (10 - ($sum % 10)) % 10;

        return $verifier === (int) $cedula[9];
    }
}