<?php

namespace App\Controller\Admin;

use App\Entity\Beneficiary;
use EasyCorp\Bundle\EasyAdminBundle\Config\Filters;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Filter\BooleanFilter;
use EasyCorp\Bundle\EasyAdminBundle\Filter\DateFilter;
use EasyCorp\Bundle\EasyAdminBundle\Filter\TextFilter;

class BeneficiaryCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Beneficiary::class;
    }

    /*
    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id'),
            TextField::new('title'),
            TextEditorField::new('description'),
        ];
    }
    */

    public function configureFilters(Filters $filters): Filters
    {
        return $filters
            ->add(TextFilter::new('firstName', 'Nombre'))
            ->add(TextFilter::new('lastName', 'Apellidos'))
            ->add(BooleanFilter::new('active', 'Activo'));
    }
}
