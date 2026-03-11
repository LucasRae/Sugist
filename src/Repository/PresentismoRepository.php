<?php

namespace App\Repository;

use App\Entity\Presentismo;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Presentismo>
 *
 * @method Presentismo|null find($id, $lockMode = null, $lockVersion = null)
 * @method Presentismo|null findOneBy(array $criteria, array $orderBy = null)
 * @method Presentismo[]    findAll()
 * @method Presentismo[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class PresentismoRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Presentismo::class);
    }

//    /**
//     * @return Presentismo[] Returns an array of Presentismo objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('p')
//            ->andWhere('p.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('p.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Presentismo
//    {
//        return $this->createQueryBuilder('p')
//            ->andWhere('p.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
