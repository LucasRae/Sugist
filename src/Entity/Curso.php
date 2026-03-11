<?php

namespace App\Entity;

use App\Repository\CursoRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

#[ORM\Entity(repositoryClass: CursoRepository::class)]
class Curso
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Asignatura::class, inversedBy: 'cursos')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Asignatura $asignatura = null;

    #[ORM\ManyToOne(targetEntity: Comision::class, inversedBy: 'cursos')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Comision $comision = null;

    #[ORM\OneToMany(mappedBy: 'curso', targetEntity: Cursada::class)]
    private Collection $cursadas;

    #[ORM\OneToMany(mappedBy: 'curso', targetEntity: CursadaDocente::class)]
    private Collection $cursadaDocentes;

    #[ORM\Column(length: 30)]
    private ?string $CUPOF = null;

    #[ORM\OneToMany(mappedBy: 'curso', targetEntity: Horario::class, cascade: ['persist', 'remove'])]
    private Collection $horarios;

    #[ORM\OneToMany(mappedBy: 'curso', targetEntity: Evaluacion::class)]
    private Collection $evaluacions;

    #[ORM\OneToMany(mappedBy: 'curso', targetEntity: ClaseHorario::class)]
    private Collection $claseHorarios;

    #[ORM\OneToMany(mappedBy: 'curso', targetEntity: ExamenFinal::class)]
    private Collection $examenFinales;

    public function __construct()
    {
        $this->cursadas = new ArrayCollection();
        $this->cursadaDocentes = new ArrayCollection();
        $this->horarios = new ArrayCollection();
        $this->evaluacions = new ArrayCollection();
        $this->claseHorarios = new ArrayCollection();
        $this->examenFinales = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getAsignatura(): ?Asignatura
    {
        return $this->asignatura;
    }

    public function setAsignatura(?Asignatura $asignatura): self
    {
        $this->asignatura = $asignatura;

        return $this;
    }

    public function getComision(): ?Comision
    {
        return $this->comision;
    }

    public function setComision(?Comision $comision): self
    {
        $this->comision = $comision;

        return $this;
    }

    public function getCUPOF(): ?string
    {
        return $this->CUPOF;
    }

    public function setCUPOF(string $CUPOF): static
    {
        $this->CUPOF = $CUPOF;

        return $this;
    }

    /**
     * @return Collection<int, Cursada>
     */
    public function getCursadas(): Collection
    {
        return $this->cursadas;
    }

    public function addCursada(Cursada $cursada): static
    {
        if (!$this->cursadas->contains($cursada)) {
            $this->cursadas->add($cursada);
            $cursada->setCurso($this);
        }

        return $this;
    }

    public function removeCursada(Cursada $cursada): static
    {
        if ($this->cursadas->removeElement($cursada)) {
            if ($cursada->getCurso() === $this) {
                $cursada->setCurso(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, CursadaDocente>
     */
    public function getCursadaDocentes(): Collection
    {
        return $this->cursadaDocentes;
    }

    public function addCursadaDocente(CursadaDocente $cursadaDocente): static
    {
        if (!$this->cursadaDocentes->contains($cursadaDocente)) {
            $this->cursadaDocentes->add($cursadaDocente);
            $cursadaDocente->setCurso($this);
        }

        return $this;
    }

    public function removeCursadaDocente(CursadaDocente $cursadaDocente): static
    {
        if ($this->cursadaDocentes->removeElement($cursadaDocente)) {
            if ($cursadaDocente->getCurso() === $this) {
                $cursadaDocente->setCurso(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Horario>
     */
    public function getHorarios(): Collection
    {
        return $this->horarios;
    }

    public function addHorario(Horario $horario): static
    {
        if (!$this->horarios->contains($horario)) {
            $this->horarios->add($horario);
            $horario->setCurso($this);
        }

        return $this;
    }

    public function removeHorario(Horario $horario): static
    {
        if ($this->horarios->removeElement($horario)) {
            if ($horario->getCurso() === $this) {
                $horario->setCurso(null);
            }
        }

        return $this;
    }

 
    public function getNombresDocentes(): string
    {
        $nombres = [];
        foreach ($this->cursadaDocentes as $cursadaDocente) {
            $nombreDocente = (string) $cursadaDocente;
            if ($nombreDocente) {
                $nombres[] = $nombreDocente;
            }
        }
        return implode(', ', $nombres);
    }

   public function __toString(): string
{
    $asignaturaNombre = $this->asignatura ? $this->asignatura->getNombre() : 'Sin asignatura';
    $comisionNombre = $this->comision ? (string) $this->comision : 'Sin comisión';
    $cupof = $this->CUPOF ?? 'Sin CUPOF';

    return sprintf('%s - %s [CUPOF: %s]', $asignaturaNombre, $comisionNombre, $cupof);
}

   /**
    * @return Collection<int, Evaluacion>
    */
   public function getEvaluacions(): Collection
   {
       return $this->evaluacions;
   }

   public function addEvaluacion(Evaluacion $evaluacion): static
   {
       if (!$this->evaluacions->contains($evaluacion)) {
           $this->evaluacions->add($evaluacion);
           $evaluacion->setCurso($this);
       }

       return $this;
   }

   public function removeEvaluacion(Evaluacion $evaluacion): static
   {
       if ($this->evaluacions->removeElement($evaluacion)) {
           // set the owning side to null (unless already changed)
           if ($evaluacion->getCurso() === $this) {
               $evaluacion->setCurso(null);
           }
       }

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
           $claseHorario->setCurso($this);
       }

       return $this;
   }

   public function removeClaseHorario(ClaseHorario $claseHorario): static
   {
       if ($this->claseHorarios->removeElement($claseHorario)) {
           // set the owning side to null (unless already changed)
           if ($claseHorario->getCurso() === $this) {
               $claseHorario->setCurso(null);
           }
       }

       return $this;
   }


   // Curso.php

// ... demás métodos

/**
 * @return Collection<int, ExamenFinal>
 */
 public function getExamenFinales(): Collection
   {
       return $this->examenFinales;
   }

   public function addExamenFinale(ExamenFinal $examenFinale): static
   {
       if (!$this->examenFinales->contains($examenFinale)) {
           $this->examenFinales->add($examenFinale);
           $examenFinale->setCurso($this);
       }

       return $this;
   }

   public function removeExamenFinale(ExamenFinal $examenFinale): static
   {
       if ($this->examenFinales->removeElement($examenFinale)) {
           // set the owning side to null (unless already changed)
           if ($examenFinale->getCurso() === $this) {
               $examenFinale->setCurso(null);
           }
       }

       return $this;
   }
} // Cierre final de la clase
