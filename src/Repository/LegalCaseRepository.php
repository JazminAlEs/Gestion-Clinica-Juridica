<?php

namespace App\Repository;

use App\Entity\LegalCase;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<LegalCase>
 *
 * @method LegalCase|null find($id, $lockMode = null, $lockVersion = null)
 * @method LegalCase|null findOneBy(array $criteria, array $orderBy = null)
 * @method LegalCase[]    findAll()
 * @method LegalCase[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class LegalCaseRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, LegalCase::class);
    }

    public function countCasesByStatusAndMonth(string $statusName, \DateTimeImmutable $date): int
    {
        $start = $date->modify('first day of this month')->setTime(0, 0, 0);
        $end = $date->modify('last day of this month')->setTime(23, 59, 59);

        return $this->createQueryBuilder('lc')
            ->select('COUNT(lc.id)')
            ->leftJoin('lc.status', 'cs')
            ->andWhere('cs.name = :status')
            ->andWhere('lc.createdAt BETWEEN :start AND :end')
            ->setParameters([
                'status' => $statusName,
                'start' => $start,
                'end' => $end,
            ])
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function countCasesByStatus(string $statusName): int
    {
        return $this->createQueryBuilder('lc')
            ->select('COUNT(lc.id)')
            ->leftJoin('lc.status', 'cs')
            ->andWhere('cs.name = :status')
            ->setParameter('status', $statusName)
            ->getQuery()
            ->getSingleScalarResult();
    }
}
