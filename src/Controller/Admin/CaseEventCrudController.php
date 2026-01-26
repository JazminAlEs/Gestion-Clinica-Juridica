<?php

namespace App\Controller\Admin;

use App\Entity\CaseEvent;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Filters;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\FormField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;

class CaseEventCrudController extends AbstractCrudController
{
    private AdminUrlGenerator $adminUrlGenerator;

    public function __construct(AdminUrlGenerator $adminUrlGenerator)
    {
        $this->adminUrlGenerator = $adminUrlGenerator;
    }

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

    public function configureActions(Actions $actions): Actions
    {
        return $actions
            ->add(Crud::PAGE_INDEX, Action::DETAIL);
    }

    public function configureFilters(Filters $filters): Filters
    {
        return $filters
            ->add('title')
            ->add('description')
            ->add('startAt')
            ->add('endAt');
    }

    public function configureIndexFields(): iterable
    {
        return [
            IdField::new('id')->setLabel('common.id')
                ->formatValue(function ($value, $entity) {
                    return sprintf(
                        '<a href="%s">%d</a>',
                        $this->adminUrlGenerator
                            ->setAction(Crud::PAGE_DETAIL)
                            ->setEntityId($entity->getId())
                            ->generateUrl(),
                        $value
                    );
                }),
            TextField::new('title')->setLabel('case_event.title'),
            DateTimeField::new('startAt')->setLabel('case_event.startDate'),
            DateTimeField::new('endAt')->setLabel('case_event.endDate'),
        ];
    }

    public function configureNewFields(): iterable
    {
        return [
            FormField::addTab('common.general'),
            FormField::addPanel('common.basic_data')->setColumns(6),
            TextField::new('title')->setLabel('case_event.title'),
            TextEditorField::new('description')->setLabel('case_event.description'),
            DateTimeField::new('startAt')->setLabel('case_event.startDate'),
            DateTimeField::new('endAt')->setLabel('case_event.endDate'),
        ];
    }

    public function configureEditFields(): iterable
    {
        return $this->configureNewFields();
    }

    public function configureDetailFields(): iterable
    {
        return [
            FormField::addTab('common.general'),
            IdField::new('id')->setLabel('common.id'),
            TextField::new('title')->setLabel('case_event.title'),
            TextField::new('description')->setLabel('case_event.description')->renderAsHtml(),
            DateTimeField::new('startAt')->setLabel('case_event.startDate'),
            DateTimeField::new('endAt')->setLabel('case_event.endDate'),
        ];
    }

    public function configureFields(string $pageName): iterable
    {
        return match ($pageName) {
            Crud::PAGE_INDEX => $this->configureIndexFields(),
            Crud::PAGE_NEW => $this->configureNewFields(),
            Crud::PAGE_EDIT => $this->configureEditFields(),
            Crud::PAGE_DETAIL => $this->configureDetailFields(),
            default => [],
        };
    }
}
