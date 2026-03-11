<?php

namespace App\Repository;

use App\Entity\ClaseHorario;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ClaseHorario>
 *
 * @method ClaseHorario|null find($id, $lockMode = null, $lockVersion = null)
 * @method ClaseHorario|null findOneBy(array $criteria, array $orderBy = null)
 * @method ClaseHorario[]    findAll()
 * @method ClaseHorario[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class ClaseHorarioRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ClaseHorario::class);
    }

    public function findFechasByCurso($cursoId)
    {
        return $this->createQueryBuilder('c')
            ->select('c.id, c.fecha') // ✅ correcto
            ->where('c.curso = :cursoId')
            ->setParameter('cursoId', $cursoId)
            ->getQuery()
            ->getResult();
    }


//    /**
//     * @return ClaseHorario[] Returns an array of ClaseHorario objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('c')
//            ->andWhere('c.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('c.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

    

}
