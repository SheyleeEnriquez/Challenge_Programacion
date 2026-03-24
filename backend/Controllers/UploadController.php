<?php

class UploadController extends Controller
{
    public function image(): void
    {
        try {
            $config = require __DIR__ . '/../Config/config.php';
            $uploadConfig = $config['uploads'];

            $file = $this->request->getFile('photo');

            if (!$file) {
                $this->error('No se recibió ningún archivo.', [], 422);
            }

            if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
                $this->error('Ocurrió un error al subir la imagen.', [], 400);
            }

            if (($file['size'] ?? 0) > $uploadConfig['max_size_bytes']) {
                $this->error('La imagen no puede superar 2 MB.', [], 422);
            }

            $tmpPath = $file['tmp_name'] ?? '';
            if (!$tmpPath || !is_uploaded_file($tmpPath)) {
                $this->error('El archivo recibido no es válido.', [], 400);
            }

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mimeType = $finfo->file($tmpPath);

            $allowedMimeMap = [
                'image/jpeg' => 'jpg',
                'image/png'  => 'png',
            ];

            if (!isset($allowedMimeMap[$mimeType])) {
                $this->error('Solo se permiten imágenes JPG o PNG.', [], 422);
            }

            $extension = $allowedMimeMap[$mimeType];

            $uploadDirectory = rtrim($uploadConfig['directory'], DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;

            if (!is_dir($uploadDirectory)) {
                if (!mkdir($uploadDirectory, 0777, true) && !is_dir($uploadDirectory)) {
                    $this->error('No fue posible crear el directorio de carga.', [], 500);
                }
            }

            $newFileName = 'emp_' . date('Ymd_His') . '_' . bin2hex(random_bytes(6)) . '.' . $extension;
            $destination = $uploadDirectory . $newFileName;

            if (!move_uploaded_file($tmpPath, $destination)) {
                $this->error('No fue posible guardar la imagen en el servidor.', [], 500);
            }

            $relativePath = 'uploads/' . $newFileName;

            $this->success([
                'path' => $relativePath,
                'filename' => $newFileName,
            ], 'Imagen subida correctamente.', 201);
        } catch (Throwable $e) {
            $this->error('No fue posible subir la imagen.', [
                'exception' => $e->getMessage()
            ], 500);
        }
    }
}