<?php

namespace App\Entity;

use App\Repository\ClaseHorarioRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ClaseHorarioRepository::class)]
class ClaseHorario
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'claseHorarios')]
    private ?Curso $curso = null;

    #[ORM\ManyToOne(inversedBy: 'claseHorarios')]
    private ?Modalidad $modalidad = null;

    #[ORM\ManyToOne(inversedBy: 'claseHorarios')]
    #[ORM\JoinColumn(nullable: true)]
    private ?Horario $horario = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $fecha = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $hora_inicio_custom = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $hora_fin_custom = null;

    #[ORM\Column(nullable: true)]
    private ?bool $tipo = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $observacion = null;

    #[ORM\OneToMany(mappedBy: 'claseHorario', targetEntity: Asistencia::class)]
    private Collection $asistencias;

    public function __construct()
    {
        $this->asistencias = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCurso(): ?curso
    {
        return $this->curso;
    }

    public function setCurso(?curso $curso): static
    {
        $this->curso = $curso;

        return $this;
    }

    public function getModalidad(): ?modalidad
    {
        return $this->modalidad;
    }

    public function setModalidad(?modalidad $modalidad): static
    {
        $this->modalidad = $modalidad;

        return $this;
    }

    public function getHorario(): ?horario
    {
        return $this->horario;
    }

    public function setHorario(?horario $horario): static
    {
        $this->horario = $horario;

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

    public function getHoraInicioCustom(): ?\DateTimeInterface
    {
        return $this->hora_inicio_custom;
    }

    public function setHoraInicioCustom(?\DateTimeInterface $hora_inicio_custom): static
    {
        $this->hora_inicio_custom = $hora_inicio_custom;

        return $this;
    }

    public function getHoraFinCustom(): ?\DateTimeInterface
    {
        return $this->hora_fin_custom;
    }

    public function setHoraFinCustom(?\DateTimeInterface $hora_fin_custom): static
    {
        $this->hora_fin_custom = $hora_fin_custom;

        return $this;
    }

    public function isTipo(): ?bool
    {
        return $this->tipo;
    }

    public function setTipo(?bool $tipo): static
    {
        $this->tipo = $tipo;

        return $this;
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

    /**
     * @return Collection<int, Asistencia>
     */
    public function getAsistencias(): Collection
    {
        return $this->asistencias;
    }

    public function addAsistencia(Asistencia $asistencia): static
    {
        if (!$this->asistencias->contains($asistencia)) {
            $this->asistencias->add($asistencia);
            $asistencia->setClaseHorario($this);
        }

        return $this;
    }

    public function removeAsistencia(Asistencia $asistencia): static
    {
        if ($this->asistencias->removeElement($asistencia)) {
            // set the owning side to null (unless already changed)
            if ($asistencia->getClaseHorario() === $this) {
                $asistencia->setClaseHorario(null);
            }
        }

        return $this;
    }
}
