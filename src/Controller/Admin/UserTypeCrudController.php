<?php

namespace App\Controller\Admin;

use App\Entity\UserType;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class UserTypeCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return UserType::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Tipo de usuario')
            ->setEntityLabelInPlural('Tipos de usuario')
            ->setDefaultSort(['id' => 'ASC']);
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')
                ->onlyOnIndex(),

            TextField::new('name')
                ->setLabel('Nombre')
                ->setRequired(true),
        ];
    }
}
