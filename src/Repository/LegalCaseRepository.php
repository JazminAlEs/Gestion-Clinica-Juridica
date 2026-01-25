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

    public function countTotalCases(): int
    {
        return $this->createQueryBuilder('lc')
            ->select('COUNT(lc.id)')
            ->leftJoin('lc.status', 'cs')
            ->andWhere('cs.id NOT IN (:archived)')
            ->setParameter('archived', ['119'])
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function countCasesByCategory(string $category, ?\DateTimeImmutable $month = null): int
    {
        $statusMap = [
            'abiertos' => ['113', '114', '117'], // Sin empezar, En progreso, Expediente en progreso
            'pendientes' => ['115', '116'],       // Pendiente documentación, Pendiente respuesta
            'cerrados' => ['118'],             // Cerrado
        ];

        if (!isset($statusMap[$category])) {
            throw new \InvalidArgumentException("Categoría desconocida: $category");
        }

        $qb = $this->createQueryBuilder('lc')
            ->select('COUNT(lc.id)')
            ->leftJoin('lc.status', 'cs')
            ->andWhere('cs.id IN (:statuses)')
            ->setParameter('statuses', $statusMap[$category]);

        // Si nos pasan un mes, filtramos por rango de fechas
        if ($month) {
            $start = $month->modify('first day of this month')->setTime(0, 0, 0);
            $end = $month->modify('last day of this month')->setTime(23, 59, 59);
            $qb->andWhere('lc.createdAt BETWEEN :start AND :end')
                ->setParameter('start', $start)
                ->setParameter('end', $end);
        }

        return (int)$qb->getQuery()->getSingleScalarResult();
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
