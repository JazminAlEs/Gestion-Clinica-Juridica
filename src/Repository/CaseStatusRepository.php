<?php

namespace App\Repository;

use App\Entity\CaseStatus;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<CaseStatus>
 *
 * @method CaseStatus|null find($id, $lockMode = null, $lockVersion = null)
 * @method CaseStatus|null findOneBy(array $criteria, array $orderBy = null)
 * @method CaseStatus[]    findAll()
 * @method CaseStatus[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class CaseStatusRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, CaseStatus::class);
    }

//    /**
//     * @return CaseStatus[] Returns an array of CaseStatus objects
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

//    public function findOneBySomeField($value): ?CaseStatus
//    {
//        return $this->createQueryBuilder('c')
//            ->andWhere('c.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
