<?php

class Router
{
    private array $rutas = [];

    public function add(string $metodo, string $ruta, callable $accion): void
    {
        $this->rutas[] = [
            'metodo' => $metodo,
            'ruta' => $ruta,
            'accion' => $accion,
        ];
    }

    public function despachar(string $metodo, string $uri): void
    {
        $camino = parse_url($uri, PHP_URL_PATH);
        $partesCamino = explode('/', trim($camino, '/'));

        foreach ($this->rutas as $ruta) {
            $partesRuta = explode('/', trim($ruta['ruta'], '/'));
            $parametros = [];
            $coincide = count($partesRuta) === count($partesCamino);

            for ($i = 0; $i < count($partesRuta) && $coincide; $i++) {
                if (str_starts_with($partesRuta[$i], '{')) {
                    $parametros[] = $partesCamino[$i];
                } elseif ($partesRuta[$i] !== $partesCamino[$i]) {
                    $coincide = false;
                }
            }

            if ($coincide && $ruta['metodo'] === $metodo) {
                call_user_func_array($ruta['accion'], $parametros);
                return;
            }
        }

        Respuesta::enviar('error', 404, 'Ruta no encontrada', null);
    }
}