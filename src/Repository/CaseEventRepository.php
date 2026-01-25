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

    public function findUpcomingEvents(int $limit = 5): array
    {
        return $this->createQueryBuilder('e')
            ->andWhere('e.startAt >= :now')
            ->setParameter('now', new \DateTimeImmutable())
            ->orderBy('e.startAt', 'ASC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

}
