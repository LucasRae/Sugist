<?php

namespace App\Repository;

use App\Entity\Alumno;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Alumno>
 *
 * @method Alumno|null find($id, $lockMode = null, $lockVersion = null)
 * @method Alumno|null findOneBy(array $criteria, array $orderBy = null)
 * @method Alumno[]    findAll()
 * @method Alumno[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class AlumnoRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Alumno::class);
    }

    public function save(Alumno $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Alumno $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function findByDniPasaporte($dniPasaporte)
    {
        return $this->createQueryBuilder('a')
            ->join('a.persona', 'p')
            ->where('p.dni_pasaporte = :dniPasaporte')
            ->setParameter('dniPasaporte', $dniPasaporte)
            ->getQuery()
            ->getOneOrNullResult();
    }

//    /**
//     * @return Alumno[] Returns an array of Alumno objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('a')
//            ->andWhere('a.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('a.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Alumno
//    {
//        return $this->createQueryBuilder('a')
//            ->andWhere('a.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }


public function buscarPorNombreApellidoDni(?string $nombre, ?string $apellido, ?string $dni)
{
    $qb = $this->createQueryBuilder('a')
        ->join('a.persona', 'p'); // unir con Persona

    if ($nombre) {
        $qb->andWhere('p.nombre LIKE :nombre')
           ->setParameter('nombre', '%'.$nombre.'%');
    }

    if ($apellido) {
        $qb->andWhere('p.apellido LIKE :apellido')
           ->setParameter('apellido', '%'.$apellido.'%');
    }

    if ($dni) {
        $qb->andWhere('p.dni_pasaporte LIKE :dni') // ⚡ aquí usamos dni_pasaporte
           ->setParameter('dni', '%'.$dni.'%');
    }

    return $qb->getQuery()->getResult();
}

}
