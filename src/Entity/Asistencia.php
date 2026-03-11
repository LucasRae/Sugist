<?php

namespace App\Entity;

use App\Repository\AsistenciaRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AsistenciaRepository::class)]
class Asistencia
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $observacion = null;

    #[ORM\ManyToOne(targetEntity: Cursada::class, inversedBy: 'asistencias')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Cursada $cursada = null;

    #[ORM\ManyToOne(inversedBy: 'asistencia')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Presentismo $presentismo = null;

    #[ORM\ManyToOne(inversedBy: 'asistencias')]
    private ?ClaseHorario $claseHorario = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getObservacion(): ?string
    {
        return $this->observacion;
    }

    public function setObservacion(?string $observacion): static
    {
        $this->observacion = $observacion;

        return $this;
    }

    public function getCursada(): ?Cursada
    {
        return $this->cursada;
    }

    public function setCursada(?Cursada $cursada): static
    {
        $this->cursada = $cursada;

        return $this;
    }

    public function getPresentismo(): ?Presentismo
    {
        return $this->presentismo;
    }

    public function setPresentismo(?Presentismo $presentismo): static
    {
        $this->presentismo = $presentismo;

        return $this;
    }

    public function getClaseHorario(): ?ClaseHorario
    {
        return $this->claseHorario;
    }

    public function setClaseHorario(?ClaseHorario $claseHorario): static
    {
        $this->claseHorario = $claseHorario;

        return $this;
    }
}
