<?php

namespace App\Entity;

use App\Repository\HorarioRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: HorarioRepository::class)]
class Horario
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 30)]
    private ?string $dia = null;

    #[ORM\Column(length: 40)]
    private ?string $horarioInicio = null;

    #[ORM\Column(length: 40)]
    private ?string $horarioFin = null;

    #[ORM\ManyToOne(inversedBy: 'horarios')]
    private ?Curso $curso = null;

    #[ORM\OneToMany(mappedBy: 'horario', targetEntity: ClaseHorario::class)]
    private Collection $claseHorarios;

    public function __construct()
    {
        $this->claseHorarios = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDia(): ?string
    {
        return $this->dia;
    }

    public function setDia(string $dia): static
    {
        $this->dia = $dia;

        return $this;
    }

    public function getHorarioInicio(): ?string
    {
        return $this->horarioInicio;
    }

    public function setHorarioInicio(string $horarioInicio): static
    {
        $this->horarioInicio = $horarioInicio;

        return $this;
    }

    public function getHorarioFin(): ?string
    {
        return $this->horarioFin;
    }

    public function setHorarioFin(string $horarioFin): static
    {
        $this->horarioFin = $horarioFin;

        return $this;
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

    /**
     * @return Collection<int, ClaseHorario>
     */
    public function getClaseHorarios(): Collection
    {
        return $this->claseHorarios;
    }

    public function addClaseHorario(ClaseHorario $claseHorario): static
    {
        if (!$this->claseHorarios->contains($claseHorario)) {
            $this->claseHorarios->add($claseHorario);
            $claseHorario->setHorario($this);
        }

        return $this;
    }

    public function removeClaseHorario(ClaseHorario $claseHorario): static
    {
        if ($this->claseHorarios->removeElement($claseHorario)) {
            // set the owning side to null (unless already changed)
            if ($claseHorario->getHorario() === $this) {
                $claseHorario->setHorario(null);
            }
        }

        return $this;
    }
}
