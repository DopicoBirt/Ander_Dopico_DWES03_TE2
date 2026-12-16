<?php

class PaqueteController
{
    private PaqueteDataHandler $handler;

    public function __construct()
    {
        $this->handler = new PaqueteDataHandler();
    }

    public function obtenerTodos(): void
    {
        $paquetes = $this->handler->obtenerTodos();
        Respuesta::enviar('success', 200, 'Paquetes obtenidos correctamente', $paquetes);
    }

    public function obtenerPorId(string $id): void
    {
        $paquete = $this->handler->obtenerPorId($id);

        if ($paquete === null) {
            Respuesta::enviar('error', 404, 'Paquete no encontrado', null);
        } else {
            Respuesta::enviar('success', 200, 'Paquete obtenido correctamente', $paquete);
        }
    }

    public function crear(): void
    {
        $datos = json_decode(file_get_contents('php://input'), true);

        if (!is_array($datos)) {
            Respuesta::enviar('error', 400, 'El JSON enviado no es válido', null);
        } else {
            $nuevo = $this->handler->crear($datos);
            Respuesta::enviar('success', 201, 'Paquete creado correctamente', $nuevo);
        }
    }

    public function actualizar(string $id): void
    {
        $datos = json_decode(file_get_contents('php://input'), true);

        if (!is_array($datos)) {
            Respuesta::enviar('error', 400, 'El JSON enviado no es válido', null);
        } else {
            $actualizado = $this->handler->actualizar($id, $datos);

            if ($actualizado === null) {
                Respuesta::enviar('error', 404, 'Paquete no encontrado', null);
            } else {
                Respuesta::enviar('success', 200, 'Paquete actualizado correctamente', $actualizado);
            }
        }
    }

    public function borrar(string $id): void
    {
        $borrado = $this->handler->borrar($id);

        if ($borrado) {
            Respuesta::enviar('success', 204, 'Paquete borrado correctamente', null);
        } else {
            Respuesta::enviar('error', 404, 'Paquete no encontrado', null);
        }
    }
}