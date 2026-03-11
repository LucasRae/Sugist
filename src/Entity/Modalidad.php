<?php

namespace App\Entity;

use App\Repository\ModalidadRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ModalidadRepository::class)]
class Modalidad
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 20)]
    private ?string $descripcion = null;

    #[ORM\OneToMany(mappedBy: 'modalidad', targetEntity: Cursada::class)]
    private Collection $cursada;

    #[ORM\OneToMany(mappedBy: 'modalidad', targetEntity: ClaseHorario::class)]
    private Collection $claseHorarios;

    public function __construct()
    {
        $this->cursada = new ArrayCollection();
        $this->claseHorarios = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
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

    /**
     * @return Collection<int, Cursada>
     */
    public function getCursada(): Collection
    {
        return $this->cursada;
    }

    public function addCursada(Cursada $cursada): static
    {
        if (!$this->cursada->contains($cursada)) {
            $this->cursada->add($cursada);
            $cursada->setModalidad($this);
        }

        return $this;
    }

    public function removeCursada(Cursada $cursada): static
    {
        if ($this->cursada->removeElement($cursada)) {
            // set the owning side to null (unless already changed)
            if ($cursada->getModalidad() === $this) {
                $cursada->setModalidad(null);
            }
        }

        return $this;
    }
    public function __toString(): string
    {
        return $this->descripcion ;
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
            $claseHorario->setModalidad($this);
        }

        return $this;
    }

    public function removeClaseHorario(ClaseHorario $claseHorario): static
    {
        if ($this->claseHorarios->removeElement($claseHorario)) {
            // set the owning side to null (unless already changed)
            if ($claseHorario->getModalidad() === $this) {
                $claseHorario->setModalidad(null);
            }
        }

        return $this;
    }
}
