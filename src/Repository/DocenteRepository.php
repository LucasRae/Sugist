<?php

namespace App\Repository;

use App\Entity\Docente;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Docente>
 *
 * @method Docente|null find($id, $lockMode = null, $lockVersion = null)
 * @method Docente|null findOneBy(array $criteria, array $orderBy = null)
 * @method Docente[]    findAll()
 * @method Docente[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class DocenteRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Docente::class);
    }

    public function save(Docente $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Docente $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }
    
    public function findDocentesLibres(): array
    {
        $qb = $this->createQueryBuilder('d')
            ->leftJoin(
                'App\Entity\ExamenFinal',
                'e',
                'WITH',
                '(e.presidente = d OR e.vocal1 = d OR e.vocal2 = d) AND e.estado = false' //verdadero y verdadero
            )
            ->where('e.id IS NULL');

        return $qb->getQuery()->getResult();
    }

    public function isDocenteDisponible(\App\Entity\Docente $docente, \DateTimeInterface $fecha): bool
    {
        // Rango de tiempo: una hora antes y una hora después
        $fechaMinima = (clone $fecha)->modify('-1 hour');
        $fechaMaxima = (clone $fecha)->modify('+1 hour');

        $qb = $this->getEntityManager()->createQueryBuilder();
        
        // Buscar cualquier ExamenFinal donde el docente sea presidente, vocal1 o vocal2
        $examen = $qb->select('e')
            ->from('App\Entity\ExamenFinal', 'e')
            ->where(
                $qb->expr()->orX(
                    'e.presidente = :docente',
                    'e.vocal1 = :docente',
                    'e.vocal2 = :docente'
                )
            )
            // Y la fecha de ese examen esté dentro del rango de 2 horas
            ->andWhere('e.fecha BETWEEN :fechaMinima AND :fechaMaxima')
            ->setParameter('docente', $docente)
            ->setParameter('fechaMinima', $fechaMinima)
            ->setParameter('fechaMaxima', $fechaMaxima)
            ->getQuery()
            ->getOneOrNullResult();

        // Si $examen es null, el docente está disponible (retorna true).
        // Si se encuentra un examen dentro del rango, el docente NO está disponible (retorna false).
        return $examen === null;
    }
}
