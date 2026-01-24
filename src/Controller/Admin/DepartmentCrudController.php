<?php

namespace App\Controller\Admin;

use App\Entity\Department;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\FormField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;

class DepartmentCrudController extends AbstractCrudController
{
    private AdminUrlGenerator $adminUrlGenerator;

    public function __construct(AdminUrlGenerator $adminUrlGenerator)
    {
        $this->adminUrlGenerator = $adminUrlGenerator;
    }

    public static function getEntityFqcn(): string
    {
        return Department::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('department.singular')
            ->setEntityLabelInPlural('department.plural')
            ->setDefaultSort(['id' => 'DESC']);
    }

    public function configureActions(Actions $actions): Actions
    {
        return $actions
            ->add(Crud::PAGE_INDEX, Action::DETAIL)
            ->disable(Action::DELETE, Action::BATCH_DELETE);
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
            TextField::new('name')->setLabel('department.name'),
            TextEditorField::new('description')->setLabel('department.description'),
            BooleanField::new('active')->setLabel('common.active'),
        ];
    }

    public function configureNewFields(): iterable
    {
        return [
            FormField::addTab('common.general'),
            FormField::addPanel('common.basic_data')->setColumns(6),
            TextField::new('name')->setLabel('department.name'),
            TextEditorField::new('description')->setLabel('department.description'),
            BooleanField::new('active')->setLabel('common.active'),

            FormField::addTab('common.registry'),
            FormField::addPanel('common.timestamps')->setColumns(6),
            DateTimeField::new('createdAt')->setLabel('common.created_at')->setDisabled(true),
            DateTimeField::new('updatedAt')->setLabel('common.updated_at')->setDisabled(true),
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
            FormField::addPanel('common.basic_data')->setColumns(6),
            IdField::new('id')->setLabel('common.id'),
            TextField::new('name')->setLabel('department.name'),
            TextEditorField::new('description')->setLabel('department.description'),
            BooleanField::new('active')->setLabel('common.active')->setTemplatePath('admin/field/boolean_switch.html.twig'),

            FormField::addTab('common.registry'),
            FormField::addPanel('common.timestamps')->setColumns(6),
            DateTimeField::new('createdAt')->setLabel('common.created_at'),
            DateTimeField::new('updatedAt')->setLabel('common.updated_at'),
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
