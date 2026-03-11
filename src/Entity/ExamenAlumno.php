<?php

namespace App\Entity;

use App\Repository\ExamenAlumnoRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ExamenAlumnoRepository::class)]
class ExamenAlumno
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 10, nullable: true)]
    private ?string $nota = null;

    // Se mantiene la propiedad original para no requerir migraciones
    #[ORM\ManyToOne(inversedBy: 'examenAlumnos')]
    private ?ExamenFinal $examenFinal_id = null;

    #[ORM\ManyToOne(inversedBy: 'examenAlumnos')]
    private ?Cursada $cursada = null;
    
    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $fecha_inscripcion = null;

    // Nuevos campos agregados
    #[ORM\Column(length: 15, nullable: true)]
    private ?string $condicion = null;

    #[ORM\Column(length: 10, nullable: true)]
    private ?string $tomo = null;

    #[ORM\Column(length: 10, nullable: true)]
    private ?string $folio = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $otroCampo = null;

    // ==================== GETTERS Y SETTERS ====================

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNota(): ?string
    {
        return $this->nota;
    }

    public function setNota(?string $nota): static
    {
        $this->nota = $nota;
        return $this;
    }
    
    // Métodos originales para la columna de la BD
    public function getExamenFinalId(): ?ExamenFinal
    {
        return $this->examenFinal_id;
    }

    public function setExamenFinalId(?ExamenFinal $examenFinal_id): static
    {
        $this->examenFinal_id = $examenFinal_id;
        return $this;
    }

    // Método virtual para compatibilidad con serialización
    public function getExamenFinal(): ?ExamenFinal
    {
        return $this->examenFinal_id;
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

    public function getFechaInscripcion(): ?\DateTimeInterface
    {
        return $this->fecha_inscripcion;
    }

    public function setFechaInscripcion(\DateTimeInterface $fecha_inscripcion): static
    {
        $this->fecha_inscripcion = $fecha_inscripcion;
        return $this;
    }

    // Nuevos getters y setters para los campos agregados
    public function getCondicion(): ?string
    {
        return $this->condicion;
    }

    public function setCondicion(?string $condicion): static
    {
        $this->condicion = $condicion;
        return $this;
    }

    public function getTomo(): ?string
    {
        return $this->tomo;
    }

    public function setTomo(?string $tomo): static
    {
        $this->tomo = $tomo;
        return $this;
    }

    public function getFolio(): ?string
    {
        return $this->folio;
    }

    public function setFolio(?string $folio): static
    {
        $this->folio = $folio;
        return $this;
    }

    public function getOtroCampo(): ?string
    {
        return $this->otroCampo;
    }

    public function setOtroCampo(?string $otroCampo): static
    {
        $this->otroCampo = $otroCampo;
        return $this;
    }

    // Método toString para debugging
    public function __toString(): string
    {
        $alumno = $this->cursada?->getAlumno();
        $persona = $alumno?->getPersona();
        $nombre = $persona ? $persona->getApellido() . ', ' . $persona->getNombre() : 'Sin alumno';
        
        return $nombre . ' - Nota: ' . ($this->nota ?? 'Sin nota');
    }
}