<?php

namespace App\Repository;

use App\Entity\Curso;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Curso>
 *
 * @method Curso|null find($id, $lockMode = null, $lockVersion = null)
 * @method Curso|null findOneBy(array $criteria, array $orderBy = null)
 * @method Curso[]    findAll()
 * @method Curso[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class CursoRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Curso::class);
    }

    public function save(Curso $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Curso $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }
    // src/Repository/CursoRepository.php

  public function findByCicloLectivo(string $cicloLectivo): array
    {
        return $this->createQueryBuilder('c')
            ->join('c.comision', 'com')
            // AGREGAR: LEFT JOIN FETCH para cargar la colección 'examenFinales' de inmediato
            ->leftJoin('c.examenFinales', 'ef') 
            ->addSelect('ef')
            // FIN DEL CAMBIO
            ->andWhere('com.ciclo_lectivo = :ciclo')
            ->setParameter('ciclo', $cicloLectivo)
            ->getQuery()
            ->getResult();
    }



}
