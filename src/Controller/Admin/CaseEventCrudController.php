<?php

namespace App\Controller\Admin;

use App\Entity\CaseEvent;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class CaseEventCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return CaseEvent::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('case_event.singular')
            ->setEntityLabelInPlural('case_event.plural')
            ->setPageTitle(Crud::PAGE_INDEX, 'case_event.plural')
            ->setPageTitle(Crud::PAGE_NEW, 'case_event.addEvent')
            ->setPageTitle(Crud::PAGE_EDIT, 'case_event.modifyEvent')
            ->setPageTitle(Crud::PAGE_DETAIL, 'case_event.detailEvent')
            ->setDefaultSort(['startAt' => 'DESC']);
    }

    public function configureFields(string $pageName): iterable
    {
        $id = IdField::new('ID')->hideOnForm();
        $title = TextField::new('title', 'case_event.title');
        $description = TextEditorField::new('description', 'case_event.description');
        $startAt = DateTimeField::new('startAt', 'case_event.startDate');
        $endAt = DateTimeField::new('endAt', 'case_event.endDate');

        if ($pageName === Crud::PAGE_INDEX) {
            return [$id, $title, $startAt, $endAt];
        } elseif ($pageName === Crud::PAGE_DETAIL) {
            return [$id, $title, $description, $startAt, $endAt];
        } elseif ($pageName === Crud::PAGE_NEW || $pageName === Crud::PAGE_EDIT) {
            return [$title, $description, $startAt, $endAt];
        }

        return [];
    }
}
