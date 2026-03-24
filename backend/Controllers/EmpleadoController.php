<?php

class EmpleadoController extends Controller
{
    private EmpleadoService $empleadoService;

    public function __construct()
    {
        parent::__construct();
        $this->empleadoService = new EmpleadoService();
    }

    public function index(): void
    {
        try {
            $queryParams = $this->request->getQueryParams();

            $name = trim((string) ($queryParams['name'] ?? ''));
            $code = trim((string) ($queryParams['code'] ?? ''));

            $empleados = $this->empleadoService->getAll($name, $code);

            $this->success($empleados, 'Listado de empleados obtenido correctamente');
        } catch (Throwable $e) {
            $this->error('No fue posible obtener los empleados', [
                'exception' => $e->getMessage()
            ], 500);
        }
    }

    public function show(): void
    {
        try {
            $id = (int) ($this->request->getQueryParams()['id'] ?? 0);

            if ($id <= 0) {
                $this->error('El parámetro id es obligatorio y debe ser numérico.', [], 422);
            }

            $result = $this->empleadoService->getById($id);

            if (!$result['success']) {
                $this->error(
                    $result['message'],
                    $result['errors'] ?? [],
                    $result['status_code'] ?? 400
                );
            }

            $this->success(
                $result['data'] ?? null,
                $result['message'],
                $result['status_code'] ?? 200
            );
        } catch (Throwable $e) {
            $this->error('No fue posible obtener el empleado', [
                'exception' => $e->getMessage()
            ], 500);
        }
    }

    public function store(): void
    {
        try {
            $data = $this->request->getBody();
            $result = $this->empleadoService->create($data);

            if (!$result['success']) {
                $this->error(
                    $result['message'],
                    $result['errors'] ?? [],
                    $result['status_code'] ?? 400
                );
            }

            $this->success(
                $result['data'] ?? null,
                $result['message'],
                $result['status_code'] ?? 201
            );
        } catch (Throwable $e) {
            $this->error('No fue posible registrar el empleado', [
                'exception' => $e->getMessage()
            ], 500);
        }
    }

    public function update(): void
    {
        try {
            $data = $this->request->getBody();
            $result = $this->empleadoService->update($data);

            if (!$result['success']) {
                $this->error(
                    $result['message'],
                    $result['errors'] ?? [],
                    $result['status_code'] ?? 400
                );
            }

            $this->success(
                $result['data'] ?? null,
                $result['message'],
                $result['status_code'] ?? 200
            );
        } catch (Throwable $e) {
            $this->error('No fue posible actualizar el empleado', [
                'exception' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy(): void
    {
        try {
            $id = (int) ($this->request->getQueryParams()['id'] ?? 0);

            if ($id <= 0) {
                $this->error('El parámetro id es obligatorio y debe ser numérico.', [], 422);
            }

            $result = $this->empleadoService->delete($id);

            if (!$result['success']) {
                $this->error(
                    $result['message'],
                    $result['errors'] ?? [],
                    $result['status_code'] ?? 400
                );
            }

            $this->success(
                $result['data'] ?? null,
                $result['message'],
                $result['status_code'] ?? 200
            );
        } catch (Throwable $e) {
            $this->error('No fue posible eliminar el empleado', [
                'exception' => $e->getMessage()
            ], 500);
        }
    }

    public function approve(): void
    {
        try {
            $data = $this->request->getBody();
            $result = $this->empleadoService->updateApproval($data);

            if (!$result['success']) {
                $this->error(
                    $result['message'],
                    $result['errors'] ?? [],
                    $result['status_code'] ?? 400
                );
            }

            $this->success(
                $result['data'] ?? null,
                $result['message'],
                $result['status_code'] ?? 200
            );
        } catch (Throwable $e) {
            $this->error('No fue posible actualizar el estado de aprobación', [
                'exception' => $e->getMessage()
            ], 500);
        }
    }
}