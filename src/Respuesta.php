<?php

class Respuesta
{
    public static function enviar(string $status, int $code, string $message, mixed $data): void
    {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');

        if ($code !== 204) {
            echo json_encode([
                'status' => $status,
                'code' => $code,
                'message' => $message,
                'data' => $data,
            ], JSON_UNESCAPED_UNICODE);
        }
    }
}