<?php

namespace App\Entity;

use App\Repository\NotaRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: NotaRepository::class)]
class Nota
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'notas')]
    private ?Evaluacion $evaluacion = null;

    #[ORM\ManyToOne(inversedBy: 'notas')]
    private ?Cursada $cursada = null;

    // Cambiado de float a string (máximo 2 caracteres: ej "10", "A", "9.5")
    #[ORM\Column(length: 2, nullable: true)]
    private ?string $calificacion = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEvaluacion(): ?Evaluacion
    {
        return $this->evaluacion;
    }

    public function setEvaluacion(?Evaluacion $evaluacion): static
    {
        $this->evaluacion = $evaluacion;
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

    public function getCalificacion(): ?string
    {
        return $this->calificacion;
    }

    public function setCalificacion(?string $calificacion): static
    {
        $this->calificacion = $calificacion;
        return $this;
    }

    public function __toString(): string
    {
        $evalStr = $this->evaluacion ? (string) $this->evaluacion : 'Evaluación N/A';
        $cursadaStr = $this->cursada ? (string) $this->cursada : 'Cursada N/A';
        $califStr = $this->calificacion !== null ? $this->calificacion : 'Sin calificación';

        return sprintf(
            'Nota: %s | %s | %s',
            $califStr,
            $evalStr,
            $cursadaStr
        );
    }
}
