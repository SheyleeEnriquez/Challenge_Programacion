<?php

class ProvinciaController extends Controller
{
    private Provincia $provinciaModel;

    public function __construct()
    {
        parent::__construct();
        $this->provinciaModel = new Provincia();
    }

    public function index(): void
    {
        try {
            $provincias = $this->provinciaModel->getAll();

            $this->success($provincias, 'Listado de provincias obtenido correctamente');
        } catch (Throwable $e) {
            $this->error('No fue posible obtener las provincias', [
                'exception' => $e->getMessage()
            ], 500);
        }
    }

    public function show(): void
    {
        try {
            $id = (int) ($this->request->getQueryParams()['id'] ?? 0);

            if ($id <= 0) {
                $this->error('El parámetro id es obligatorio y debe ser numérico', [], 422);
            }

            $provincia = $this->provinciaModel->findById($id);

            if (!$provincia) {
                $this->error('Provincia no encontrada', [], 404);
            }

            $this->success($provincia, 'Provincia obtenida correctamente');
        } catch (Throwable $e) {
            $this->error('No fue posible obtener la provincia', [
                'exception' => $e->getMessage()
            ], 500);
        }
    }
}