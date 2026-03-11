<?php

namespace App\Entity;

use App\Repository\DocenteRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DocenteRepository::class)]
class Docente
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\OneToOne(cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(nullable: false)]
    private ?Persona $persona = null;

    #[ORM\OneToMany(mappedBy: 'docente', targetEntity: Habilitante::class)]
    private Collection $habilitantes;

    #[ORM\OneToMany(mappedBy: 'docente', targetEntity: CursadaDocente::class)]
    private Collection $cursadas;

    #[ORM\Column(length: 15)]
    private ?string $foja = null;

    #[ORM\OneToMany(mappedBy: 'docente', targetEntity: Revista::class)]
    private Collection $revistas;

    public function __construct()
    {
        $this->habilitantes = new ArrayCollection();
        $this->cursadas = new ArrayCollection();
        $this->revistas = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPersona(): ?Persona
    {
        return $this->persona;
    }

    public function setPersona(Persona $persona): static
    {
        $this->persona = $persona;
        return $this;
    }

    /**
     * @return Collection<int, Habilitante>
     */
    public function getHabilitantes(): Collection
    {
        return $this->habilitantes;
    }

    public function addHabilitante(Habilitante $habilitante): static
    {
        if (!$this->habilitantes->contains($habilitante)) {
            $this->habilitantes->add($habilitante);
            $habilitante->setDocente($this);
        }
        return $this;
    }

    public function removeHabilitante(Habilitante $habilitante): static
    {
        if ($this->habilitantes->removeElement($habilitante)) {
            if ($habilitante->getDocente() === $this) {
                $habilitante->setDocente(null);
            }
        }
        return $this;
    }

    /**
     * @return Collection<int, CursadaDocente>
     */
    public function getCursadas(): Collection
    {
        return $this->cursadas;
    }

    public function addCursada(CursadaDocente $cursada): static
    {
        if (!$this->cursadas->contains($cursada)) {
            $this->cursadas->add($cursada);
            $cursada->setDocente($this);
        }
        return $this;
    }

    public function removeCursada(CursadaDocente $cursada): static
    {
        if ($this->cursadas->removeElement($cursada)) {
            if ($cursada->getDocente() === $this) {
                $cursada->setDocente(null);
            }
        }
        return $this;
    }

    public function getFoja(): ?string
    {
        return $this->foja;
    }

    public function setFoja(string $foja): static
    {
        $this->foja = $foja;
        return $this;
    }

    public function __toString(): string
    {
        if ($this->persona) {
            return sprintf('%s %s (%s)', $this->persona->getApellido(), $this->persona->getNombre(), $this->persona->getDniPasaporte());
        } else {
            return 'Sin información de persona';
        }
    }

    /**
     * @return Collection<int, Revista>
     */
    public function getRevistas(): Collection
    {
        return $this->revistas;
    }

    public function addRevista(Revista $revista): static
    {
        if (!$this->revistas->contains($revista)) {
            $this->revistas->add($revista);
            $revista->setDocente($this);
        }

        return $this;
    }

    public function removeRevista(Revista $revista): static
    {
        if ($this->revistas->removeElement($revista)) {
            // set the owning side to null (unless already changed)
            if ($revista->getDocente() === $this) {
                $revista->setDocente(null);
            }
        }

        return $this;
    }
}
