<?php

class PaqueteDataHandler
{
    private string $ruta;

    public function __construct()
    {
        $this->ruta = __DIR__ . '/paquetes.csv';
    }

    public function obtenerTodos(): array
    {
        $paquetes = [];
        $fichero = fopen($this->ruta, 'r');
        $cabecera = fgetcsv($fichero, 0, ',', '"', '');

        while (($fila = fgetcsv($fichero, 0, ',', '"', '')) !== false) {
            $paquetes[] = array_combine($cabecera, $fila);
        }

        fclose($fichero);
        return $paquetes;
    }

    public function obtenerPorId(string $id): ?array
    {
        $paquetes = $this->obtenerTodos();
        $encontrado = null;

        foreach ($paquetes as $paquete) {
            if ($paquete['id'] === $id) {
                $encontrado = $paquete;
            }
        }

        return $encontrado;
    }

    private function guardarTodos(array $paquetes): void
    {
        $cabecera = ['id', 'tipo', 'tienda', 'descripcion', 'transportista', 'codigoSeguimiento', 'puntoEntrega', 'fechaEntrega', 'franjaHoraria', 'fechaLimiteDevolucion', 'importe', 'reembolsado', 'estado'];
        $fichero = fopen($this->ruta, 'w');
        fputcsv($fichero, $cabecera, ',', '"', '');

        foreach ($paquetes as $paquete) {
            fputcsv($fichero, $paquete, ',', '"', '');
        }

        fclose($fichero);
    }

    public function crear(array $datos): array
    {
        $paquetes = $this->obtenerTodos();
        $mayorId = 0;

        foreach ($paquetes as $paquete) {
            if ((int) $paquete['id'] > $mayorId) {
                $mayorId = (int) $paquete['id'];
            }
        }

        $nuevo = ['id' => (string) ($mayorId + 1)];

        foreach (['tipo', 'tienda', 'descripcion', 'transportista', 'codigoSeguimiento', 'puntoEntrega', 'fechaEntrega', 'franjaHoraria', 'fechaLimiteDevolucion', 'importe', 'reembolsado', 'estado'] as $campo) {
            $nuevo[$campo] = $datos[$campo] ?? '';
        }

        $paquetes[] = $nuevo;
        $this->guardarTodos($paquetes);

        return $nuevo;
    }

    public function actualizar(string $id, array $datos): ?array
    {
        $paquetes = $this->obtenerTodos();
        $actualizado = null;

        foreach ($paquetes as $indice => $paquete) {
            if ($paquete['id'] === $id) {
                foreach (['tipo', 'tienda', 'descripcion', 'transportista', 'codigoSeguimiento', 'puntoEntrega', 'fechaEntrega', 'franjaHoraria', 'fechaLimiteDevolucion', 'importe', 'reembolsado', 'estado'] as $campo) {
                    if (array_key_exists($campo, $datos)) {
                        $paquetes[$indice][$campo] = $datos[$campo];
                    }
                }
                $actualizado = $paquetes[$indice];
            }
        }

        if ($actualizado !== null) {
            $this->guardarTodos($paquetes);
        }

        return $actualizado;
    }

    public function borrar(string $id): bool
    {
        $paquetes = $this->obtenerTodos();
        $quedan = [];
        $borrado = false;

        foreach ($paquetes as $paquete) {
            if ($paquete['id'] === $id) {
                $borrado = true;
            } else {
                $quedan[] = $paquete;
            }
        }

        if ($borrado) {
            $this->guardarTodos($quedan);
        }

        return $borrado;
    }
}