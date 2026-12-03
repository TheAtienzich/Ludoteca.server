<?php
declare(strict_types=1);

class Juego
{
    public function __construct(
        private string $titulo,
        private string $descripcion,
        private int $categoriaId,
        private int $usuarioId,
        private ?string $categoriaNombre = null,
        private ?string $fechaPublicacion = null,
        private ?string $imagen = null,
        private ?int $id = null,
        private ?int $prestamoId = null,
        private ?int $prestadoAUsuarioId = null,
        private ?string $prestadoANombre = null
    ) {
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitulo(): string
    {
        return $this->titulo;
    }

    public function getDescripcion(): string
    {
        return $this->descripcion;
    }

    public function getCategoriaId(): int
    {
        return $this->categoriaId;
    }

    public function getUsuarioId(): int
    {
        return $this->usuarioId;
    }

    public function getCategoriaNombre(): ?string
    {
        return $this->categoriaNombre;
    }

    public function getFechaPublicacion(): ?string
    {
        return $this->fechaPublicacion;
    }

    public function getImagen(): ?string
    {
        return $this->imagen;
    }

    public function getPrestamoId(): ?int
    {
        return $this->prestamoId;
    }

    public function getPrestadoAUsuarioId(): ?int
    {
        return $this->prestadoAUsuarioId;
    }

    public function getPrestadoANombre(): ?string
    {
        return $this->prestadoANombre;
    }
}