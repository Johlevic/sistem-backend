<?php

namespace App\Entity;

use App\Repository\ClientesRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ClientesRepository::class)]
class Clientes
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: "El estado no puede estar vacío.")]
    private ?string $estado = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: "El nombre no puede estar vacío.")]
    #[Assert\Length(max: 255, maxMessage: "El nombre no puede tener más de {{ limit }} caracteres.")]
    private ?string $nombre = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: "El correo no puede estar vacío.")]
    #[Assert\Email(message: "Por favor ingrese un correo electrónico válido.")]
    #[Assert\Length(max: 255, maxMessage: "El correo no puede tener más de {{ limit }} caracteres.")]
    private ?string $correo = null;

    #[ORM\Column(length: 20)]
    #[Assert\NotBlank(message: "El teléfono no puede estar vacío.")]
    #[Assert\Length(min: 9, max: 20, minMessage: "El teléfono debe tener al menos {{ limit }} caracteres.", maxMessage: "El teléfono no puede tener más de {{ limit }} caracteres.")]
    #[Assert\Regex(pattern: "/^\d{9}$/", message: "El teléfono debe tener 9 dígitos.")]
    private ?string $telefono = null;

    #[ORM\Column(length: 255)]
     #[Assert\Length(max: 255, maxMessage: "La dirección no puede tener más de {{ limit }} caracteres.")]
    private ?string $direccion = null;

    #[ORM\Column]
     #[Assert\Range(min: 0, minMessage: "Los puntos no pueden ser negativos.")]
    private ?int $puntos = null;

    #[ORM\Column]
    #[Assert\NotBlank(message: "La fecha de creación no puede estar vacía.")]
    #[Assert\Type("\DateTimeInterface", message: "La fecha de creación debe ser un objeto de tipo DateTime.")]
    private ?\DateTime $creado_en = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEstado(): ?string
    {
        return $this->estado;
    }

    public function setEstado(string $estado): static
    {
        $this->estado = $estado;

        return $this;
    }

    public function getNombre(): ?string
    {
        return $this->nombre;
    }

    public function setNombre(string $nombre): static
    {
        $this->nombre = $nombre;

        return $this;
    }

    public function getCorreo(): ?string
    {
        return $this->correo;
    }

    public function setCorreo(string $correo): static
    {
        $this->correo = $correo;

        return $this;
    }

    public function getTelefono(): ?string
    {
        return $this->telefono;
    }

    public function setTelefono(string $telefono): static
    {
        $this->telefono = $telefono;

        return $this;
    }

    public function getDireccion(): ?string
    {
        return $this->direccion;
    }

    public function setDireccion(string $direccion): static
    {
        $this->direccion = $direccion;

        return $this;
    }

    public function getPuntos(): ?int
    {
        return $this->puntos;
    }

    public function setPuntos(int $puntos): static
    {
        $this->puntos = $puntos;

        return $this;
    }

    public function getCreadoEn(): ?\DateTime
    {
        return $this->creado_en;
    }

    public function setCreadoEn(\DateTime $creado_en): static
    {
        $this->creado_en = $creado_en;

        return $this;
    }
}
