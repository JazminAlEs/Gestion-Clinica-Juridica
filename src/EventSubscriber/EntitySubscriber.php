<?php

namespace App\EventSubscriber;

use App\Entity\Traits\TimestampableTrait;
use Doctrine\Common\EventSubscriber;
use Doctrine\ORM\Event\LifecycleEventArgs;
use Doctrine\ORM\Events;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;

class EntitySubscriber implements EventSubscriber
{
    private TokenStorageInterface $tokenStorage;

    public function __construct(TokenStorageInterface $tokenStorage)
    {

        $this->tokenStorage = $tokenStorage;
    }

    public function getSubscribedEvents(): array
    {
        return [
            Events::prePersist,
            Events::preUpdate,
        ];
    }

    public function prePersist(LifecycleEventArgs $args): void
    {
        $entity = $args->getObject();

        if (!in_array(TimestampableTrait::class, class_uses($entity))) {
            return;
        }

        $user = $this->getUserIdentifier();

        if (!$user) {
            return;
        }

        $entity->setCreatedBy($user);
    }

    public function preUpdate(LifecycleEventArgs $args): void
    {
        $entity = $args->getObject();

        if (!in_array(TimestampableTrait::class, class_uses($entity))) {
            return;
        }

        $user = $this->getUserIdentifier();

        if (!$user) {
            return;
        }

        $entity->setUpdatedBy($user);

        $em = $args->getObjectManager();
        $meta = $em->getClassMetadata($entity::class);
        $em->getUnitOfWork()->recomputeSingleEntityChangeSet($meta, $entity);
    }

    private function getUserIdentifier(): ?string
    {
        $token = $this->tokenStorage->getToken();

        if (!$token) {
            return null;
        }

        $user = $token->getUser();

        if (!is_object($user)) {
            return null;
        }

        return method_exists($user, 'getUserIdentifier')
            ? $user->getUserIdentifier()
            : (method_exists($user, 'getUsername') ? $user->getUsername() : null);
    }
}
