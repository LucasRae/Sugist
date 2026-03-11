<?php

namespace App\Entity;

use App\Repository\CursadaRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CursadaRepository::class)]
class Cursada
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null; 

    #[ORM\ManyToOne(inversedBy: 'cursada')]
    private ?Alumno $alumno = null;

    #[ORM\ManyToOne(inversedBy: 'cursada')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Modalidad $modalidad = null;

    #[ORM\Column(length: 15)]
    private ?string $condicion = null;

    #[ORM\ManyToOne(inversedBy: 'cursadas')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Curso $curso = null;

    #[ORM\OneToMany(mappedBy: 'cursada', targetEntity: Asistencia::class, cascade: ['persist', 'remove'])]
    private Collection $asistencias;

    #[ORM\OneToMany(mappedBy: 'cursada', targetEntity: Nota::class)]
    private Collection $notas;

    #[ORM\Column(length: 15, nullable: true)]
    private ?string $estado = null;

    #[ORM\OneToMany(mappedBy: 'cursada', targetEntity: ExamenAlumno::class)]
    private Collection $examenAlumnos;

    public function __construct()
    {
        $this->asistencias = new ArrayCollection();
        $this->notas = new ArrayCollection();
        $this->examenAlumnos = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getAlumno(): ?Alumno
    {
        return $this->alumno;
    }

    public function setAlumno(?Alumno $alumno): static
    {
        $this->alumno = $alumno;

        return $this;
    }

    public function getModalidad(): ?Modalidad
    {
        return $this->modalidad;
    }

    public function setModalidad(?Modalidad $modalidad): static
    {
        $this->modalidad = $modalidad;

        return $this;
    }

    public function getCondicion(): ?string
    {
        return $this->condicion;
    }

    public function setCondicion(string $condicion): static
    {
        $this->condicion = $condicion;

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
            $nota->setCursada($this);
        }

        return $this;
    }

    public function removeNota(Nota $nota): static
    {
        if ($this->notas->removeElement($nota)) {
            // set the owning side to null (unless already changed)
            if ($nota->getCursada() === $this) {
                $nota->setCursada(null);
            }
        }

        return $this;
    }

    public function getEstado(): ?string
    {
        return $this->estado;
    }

    public function setEstado(?string $estado): static
    {
        $this->estado = $estado;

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


    public function getAsistencias(): Collection
    {
        return $this->asistencias;
    }

    public function addAsistencia(Asistencia $asistencia): static
    {
        if (!$this->asistencias->contains($asistencia)) {
            $this->asistencias->add($asistencia);
            $asistencia->setCursada($this);
        }

        return $this;
    }

    public function removeAsistencia(Asistencia $asistencia): static
    {
        if ($this->asistencias->removeElement($asistencia)) {
            // set the owning side to null (unless already changed)
            if ($asistencia->getCursada() === $this) {
                $asistencia->setCursada(null);
            }
        }

        return $this;
    }

  

    public function __toString(): string
    {
        if ($this->alumno && $this->alumno->getPersona()) {
            $persona = $this->alumno->getPersona();
            $nombreCompleto = sprintf('%s, %s (%s)', $persona->getApellido(), $persona->getNombre(), $persona->getDniPasaporte());
        } else {
            $nombreCompleto = 'Sin Alumno';
        }
    
        return sprintf('%s  ', 
                       $nombreCompleto, 
                       );
    }

    /**
     * @return Collection<int, ExamenAlumno>
     */
    public function getExamenAlumnos(): Collection
    {
        return $this->examenAlumnos;
    }

    public function addExamenAlumno(ExamenAlumno $examenAlumno): static
    {
        if (!$this->examenAlumnos->contains($examenAlumno)) {
            $this->examenAlumnos->add($examenAlumno);
            $examenAlumno->setCursada($this);
        }

        return $this;
    }

    public function removeExamenAlumno(ExamenAlumno $examenAlumno): static
    {
        if ($this->examenAlumnos->removeElement($examenAlumno)) {
            // set the owning side to null (unless already changed)
            if ($examenAlumno->getCursada() === $this) {
                $examenAlumno->setCursada(null);
            }
        }

        return $this;
    }
    public function getPromedio(): string
{
    $notasValidas = [];

    foreach ($this->getNotas() as $nota) {
        $evaluacion = $nota->getEvaluacion();

        if (!$evaluacion) {
            continue;
        }

        // Si esta evaluación tiene un recuperatorio y ya existe nota de recuperatorio, saltamos esta nota
        $recup = $evaluacion->getRecuperatorio();
        if ($recup) {
            $notaRecup = null;
            foreach ($this->getNotas() as $n) {
                if ($n->getEvaluacion() && $n->getEvaluacion()->getId() === $recup->getId()) {
                    $notaRecup = $n->getCalificacion();
                    break;
                }
            }
            if ($notaRecup !== null) {
                continue; // ignoramos la nota original porque hay recuperatorio
            }
        }

        $valor = $nota->getCalificacion();

        if (is_numeric($valor)) {
            $notasValidas[] = (float) $valor;
        }
    }

    if (empty($notasValidas)) {
        return '-';
    }

    return round(array_sum($notasValidas) / count($notasValidas), 2);
}


}


