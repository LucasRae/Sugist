<?php

namespace App\Entity;

use App\Repository\ExamenFinalRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ExamenFinalRepository::class)]
class ExamenFinal
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $fecha = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Docente $presidente = null;

    #[ORM\ManyToOne]
    private ?Docente $vocal1 = null;

    #[ORM\ManyToOne]
    private ?Docente $vocal2 = null;

    // CORRECCIÓN: mappedBy debe apuntar al nombre exacto de la propiedad en ExamenAlumno
    #[ORM\OneToMany(mappedBy: 'examenFinal_id', targetEntity: ExamenAlumno::class)]
    private Collection $examenAlumnos;

    #[ORM\ManyToOne(inversedBy: 'examenFinales')]
    #[ORM\JoinColumn(nullable: true)]
    private ?Curso $curso = null;

    #[ORM\Column(length: 30)]
    private ?string $modalidadMesa = null;

    #[ORM\Column(length: 15)]
    private ?string $condicion = null;

    #[ORM\Column(length: 10)]
    private ?string $folio = null;

    #[ORM\Column(length: 10)]
    private ?string $tomo = null;

    public function __construct()
    {
        $this->examenAlumnos = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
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

    public function getPresidente(): ?Docente
    {
        return $this->presidente;
    }

    public function setPresidente(?Docente $presidente): static
    {
        $this->presidente = $presidente;
        return $this;
    }

    public function getVocal1(): ?Docente
    {
        return $this->vocal1;
    }

    public function setVocal1(?Docente $vocal1): static
    {
        $this->vocal1 = $vocal1;
        return $this;
    }

    public function getVocal2(): ?Docente
    {
        return $this->vocal2;
    }

    public function setVocal2(?Docente $vocal2): static
    {
        $this->vocal2 = $vocal2;
        return $this;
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
            // Usar getExamenFinalId() para verificar, setExamenFinalId() para asignar
            if ($examenAlumno->getExamenFinalId() !== $this) {
                $examenAlumno->setExamenFinalId($this);
            }
        }
        return $this;
    }

    public function removeExamenAlumno(ExamenAlumno $examenAlumno): static
    {
        if ($this->examenAlumnos->removeElement($examenAlumno)) {
            if ($examenAlumno->getExamenFinalId() === $this) {
                $examenAlumno->setExamenFinalId(null);
            }
        }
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

    public function getModalidadMesa(): ?string
    {
        return $this->modalidadMesa;
    }

    public function setModalidadMesa(string $modalidadMesa): static
    {
        $this->modalidadMesa = $modalidadMesa;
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

    public function getFolio(): ?string
    {
        return $this->folio;
    }

    public function setFolio(string $folio): static
    {
        $this->folio = $folio;
        return $this;
    }

    public function getTomo(): ?string
    {
        return $this->tomo;
    }

    public function setTomo(string $tomo): static
    {
        $this->tomo = $tomo;
        return $this;
    }

    public function __toString(): string
    {
        $curso = $this->getCurso();
        $asignatura = $curso?->getAsignatura();
        $tecnicatura = $asignatura?->getTecnicatura();

        $asignaturaNombre = $asignatura?->getNombre() ?? 'Sin asignatura';
        $tecnicaturaNombre = $tecnicatura?->getNombre() ?? 'Sin tecnicatura';
        $modalidad = $this->modalidadMesa ?? 'Sin modalidad';
        $fechaStr = $this->fecha ? $this->fecha->format('d/m/Y') : 'Sin fecha';

        return $tecnicaturaNombre . ' - ' . $asignaturaNombre . ' (' . $modalidad . ' ' . $fechaStr . ')';
    }
}