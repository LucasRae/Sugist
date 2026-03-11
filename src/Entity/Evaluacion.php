<?php

namespace App\Entity;

use App\Repository\EvaluacionRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EvaluacionRepository::class)]
class Evaluacion
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'evaluacions')]
    private ?Curso $curso = null;


    #[ORM\Column(length: 100)]
    private ?string $descripcion = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $fecha = null;

    #[ORM\OneToMany(mappedBy: 'evaluacion', targetEntity: Nota::class)]
    private Collection $notas;

    #[ORM\Column(length: 15, nullable: true)]
    private ?string $cuatrimestre = null;

    #[ORM\OneToOne(targetEntity: self::class, cascade: ['persist', 'remove'])]
    private ?self $recuperatorio = null;

    #[ORM\Column(length: 20)]
    private ?string $tipo = null;

    public function __construct()
    {
        $this->notas = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCurso(): ?Curso
    {
        return $this->curso;
    }

    public function setCurso(?Curso $curso): static
    {
        $this->curso = $curso;

        return $this;
    }
    public function getCuatrimestre(): ?string
    {
        return $this->cuatrimestre;
    }

    public function setCuatrimestre(?string $cuatrimestre): static
    {
        $this->cuatrimestre = $cuatrimestre;

        return $this;
    }

    public function getRecuperatorio(): ?self
    {
        return $this->recuperatorio;
    }

    public function setRecuperatorio(?self $recuperatorio): static
    {
        $this->recuperatorio = $recuperatorio;

        return $this;
    }

    public function getTipo(): ?string
    {
        return $this->tipo;
    }

    public function setTipo(string $tipo): static
    {
        $this->tipo = $tipo;

        return $this;
    }

    public function getDescripcion(): ?string
    {
        return $this->descripcion;
    }

    public function setDescripcion(string $descripcion): static
    {
        $this->descripcion = $descripcion;

        return $this;
    }

    public function getFecha(): ?\DateTimeInterface
    {
        return $this->fecha;
    }

    public function setFecha(\DateTimeInterface $fecha): static
    {
        $this->fecha = $fecha;

        return $this;
    }

    /**
     * @return Collection<int, Nota>
     */
    public function getNotas(): Collection
    {
        return $this->notas;
    }

    public function addNota(Nota $nota): static
    {
        if (!$this->notas->contains($nota)) {
            $this->notas->add($nota);
            $nota->setEvaluacion($this);
        }

        return $this;
    }

    public function removeNota(Nota $nota): static
    {
        if ($this->notas->removeElement($nota)) {
            // set the owning side to null (unless already changed)
            if ($nota->getEvaluacion() === $this) {
                $nota->setEvaluacion(null);
            }
        }

        return $this;
    }

    public function __toString(): string
{
    $fechaStr = $this->fecha ? $this->fecha->format('Y-m-d') : '—';
    $cursoStr = $this->curso ? (string) $this->curso : 'N/A';
    $tipoStr = $this->tipo ?: '—';
    $desc = $this->descripcion ?: '—';

    return sprintf(
        '%s - Fecha: %s - Curso: %s - Tipo: %s',
        $desc,
        $fechaStr,
        $cursoStr,
        $tipoStr
    );
} 

}