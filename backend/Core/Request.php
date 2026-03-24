<?php

class Request
{
    public function getMethod(): string
    {
        return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
    }

    public function getUri(): string
    {
        return $_SERVER['REQUEST_URI'] ?? '/';
    }

    public function getPath(): string
    {
        $uri = $this->getUri();
        $path = parse_url($uri, PHP_URL_PATH);

        return $path ?: '/';
    }

    public function getQueryParams(): array
    {
        return $_GET ?? [];
    }

    public function getBody(): array
    {
        $contentType = $_SERVER['CONTENT_TYPE'] ?? '';

        if (stripos($contentType, 'application/json') !== false) {
            $raw = file_get_contents('php://input');
            $data = json_decode($raw, true);

            return is_array($data) ? $data : [];
        }

        return $_POST ?? [];
    }

    public function getInput(string $key, mixed $default = null): mixed
    {
        $body = $this->getBody();

        return $body[$key] ?? $default;
    }

    public function getFile(string $key): ?array
    {
        return $_FILES[$key] ?? null;
    }
}