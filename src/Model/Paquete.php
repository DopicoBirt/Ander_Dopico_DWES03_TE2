<?php

// Clase modelo: representa un paquete con sus 13 datos
class Paquete implements JsonSerializable
{
    private string $id;
    private string $tipo;
    private string $tienda;
    private string $descripcion;
    private string $transportista;
    private string $codigoSeguimiento;
    private string $puntoEntrega;
    private string $fechaEntrega;
    private string $franjaHoraria;
    private string $fechaLimiteDevolucion;
    private string $importe;
    private string $reembolsado;
    private string $estado;

    // Crea el paquete a partir de un array asociativo (una fila del CSV o el JSON recibido)
    public function __construct(array $datos)
    {
        $this->id = $datos['id'] ?? '';
        $this->tipo = $datos['tipo'] ?? '';
        $this->tienda = $datos['tienda'] ?? '';
        $this->descripcion = $datos['descripcion'] ?? '';
        $this->transportista = $datos['transportista'] ?? '';
        $this->codigoSeguimiento = $datos['codigoSeguimiento'] ?? '';
        $this->puntoEntrega = $datos['puntoEntrega'] ?? '';
        $this->fechaEntrega = $datos['fechaEntrega'] ?? '';
        $this->franjaHoraria = $datos['franjaHoraria'] ?? '';
        $this->fechaLimiteDevolucion = $datos['fechaLimiteDevolucion'] ?? '';
        $this->importe = $datos['importe'] ?? '';
        $this->reembolsado = $datos['reembolsado'] ?? '';
        $this->estado = $datos['estado'] ?? '';
    }

    // Devuelve el id del paquete
    public function getId(): string
    {
        return $this->id;
    }

    // Devuelve el paquete como array, en el mismo orden que las columnas del CSV
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'tipo' => $this->tipo,
            'tienda' => $this->tienda,
            'descripcion' => $this->descripcion,
            'transportista' => $this->transportista,
            'codigoSeguimiento' => $this->codigoSeguimiento,
            'puntoEntrega' => $this->puntoEntrega,
            'fechaEntrega' => $this->fechaEntrega,
            'franjaHoraria' => $this->franjaHoraria,
            'fechaLimiteDevolucion' => $this->fechaLimiteDevolucion,
            'importe' => $this->importe,
            'reembolsado' => $this->reembolsado,
            'estado' => $this->estado
        ];
    }

    // Dice qué datos salen cuando el objeto se convierte a JSON
    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}