<?php

namespace App\Entity;

use App\Repository\PresentismoRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PresentismoRepository::class)]
class Presentismo
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 30)]
    private ?string $descripcion = null;

    #[ORM\OneToMany(mappedBy: 'presentismo', targetEntity: asistencia::class)]
    private Collection $asistencia;

    public function __construct()
    {
        $this->asistencia = new ArrayCollection();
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
     * @return Collection<int, asistencia>
     */
    public function getAsistencia(): Collection
    {
        return $this->asistencia;
    }

    public function addAsistencium(asistencia $asistencium): static
    {
        if (!$this->asistencia->contains($asistencium)) {
            $this->asistencia->add($asistencium);
            $asistencium->setPresentismo($this);
        }

        return $this;
    }

    public function removeAsistencium(asistencia $asistencium): static
    {
        if ($this->asistencia->removeElement($asistencium)) {
            // set the owning side to null (unless already changed)
            if ($asistencium->getPresentismo() === $this) {
                $asistencium->setPresentismo(null);
            }
        }

        return $this;
    }
}
