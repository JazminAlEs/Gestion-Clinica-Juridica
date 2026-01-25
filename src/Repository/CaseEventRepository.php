<?php

namespace App\Repository;

use App\Entity\CaseEvent;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<CaseEvent>
 *
 * @method CaseEvent|null find($id, $lockMode = null, $lockVersion = null)
 * @method CaseEvent|null findOneBy(array $criteria, array $orderBy = null)
 * @method CaseEvent[]    findAll()
 * @method CaseEvent[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class CaseEventRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, CaseEvent::class);
    }

//    /**
//     * @return CaseEvent[] Returns an array of CaseEvent objects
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

//    public function findOneBySomeField($value): ?CaseEvent
//    {
//        return $this->createQueryBuilder('c')
//            ->andWhere('c.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
