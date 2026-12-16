<?php

// Acceso a datos: lee y escribe los paquetes en el fichero CSV
class PaqueteDataHandler
{
    private string $ruta;

    // Guarda la ruta del fichero CSV
    public function __construct()
    {
        $this->ruta = __DIR__ . '/paquetes.csv';
    }

    // Lee el CSV y devuelve un array de objetos Paquete
    public function obtenerTodos(): array
    {
        $paquetes = [];
        $fichero = fopen($this->ruta, 'r');
        $cabecera = fgetcsv($fichero, 0, ',', '"', '');

        while (($fila = fgetcsv($fichero, 0, ',', '"', '')) !== false) {
            $paquetes[] = new Paquete(array_combine($cabecera, $fila));
        }

        fclose($fichero);
        return $paquetes;
    }

    // Busca un paquete por su id; devuelve null si no existe
    public function obtenerPorId(string $id): ?Paquete
    {
        $paquetes = $this->obtenerTodos();
        $encontrado = null;

        foreach ($paquetes as $paquete) {
            if ($paquete->getId() === $id) {
                $encontrado = $paquete;
            }
        }

        return $encontrado;
    }

    // Escribe todos los paquetes en el CSV (sobrescribe el fichero)
    private function guardarTodos(array $paquetes): void
    {
        $cabecera = ['id', 'tipo', 'tienda', 'descripcion', 'transportista', 'codigoSeguimiento', 'puntoEntrega', 'fechaEntrega', 'franjaHoraria', 'fechaLimiteDevolucion', 'importe', 'reembolsado', 'estado'];
        $fichero = fopen($this->ruta, 'w');
        fputcsv($fichero, $cabecera, ',', '"', '');

        foreach ($paquetes as $paquete) {
            fputcsv($fichero, $paquete->toArray(), ',', '"', '');
        }

        fclose($fichero);
    }

    // Crea un paquete nuevo con el siguiente id libre
    public function crear(array $datos): Paquete
    {
        $paquetes = $this->obtenerTodos();
        $mayorId = 0;

        foreach ($paquetes as $paquete) {
            if ((int) $paquete->getId() > $mayorId) {
                $mayorId = (int) $paquete->getId();
            }
        }

        $datos['id'] = (string) ($mayorId + 1);
        $nuevo = new Paquete($datos);

        $paquetes[] = $nuevo;
        $this->guardarTodos($paquetes);

        return $nuevo;
    }

    // Modifica los datos recibidos de un paquete; devuelve null si no existe
    public function actualizar(string $id, array $datos): ?Paquete
    {
        $paquetes = $this->obtenerTodos();
        $actualizado = null;

        foreach ($paquetes as $indice => $paquete) {
            if ($paquete->getId() === $id) {
                $datosActuales = $paquete->toArray();
                foreach ($datosActuales as $campo => $valor) {
                    if ($campo !== 'id' && array_key_exists($campo, $datos)) {
                        $datosActuales[$campo] = $datos[$campo];
                    }
                }
                $actualizado = new Paquete($datosActuales);
                $paquetes[$indice] = $actualizado;
            }
        }

        if ($actualizado !== null) {
            $this->guardarTodos($paquetes);
        }

        return $actualizado;
    }

    // Borra un paquete por su id; devuelve true si lo ha borrado
    public function borrar(string $id): bool
    {
        $paquetes = $this->obtenerTodos();
        $quedan = [];
        $borrado = false;

        foreach ($paquetes as $paquete) {
            if ($paquete->getId() === $id) {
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