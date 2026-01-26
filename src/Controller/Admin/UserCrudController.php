<?php

namespace App\Controller\Admin;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Filters;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\ArrayField;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\FormField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserCrudController extends AbstractCrudController
{
    private UserPasswordHasherInterface $hasher;
    private AdminUrlGenerator $adminUrlGenerator;

    public function __construct(UserPasswordHasherInterface $hasher, AdminUrlGenerator $adminUrlGenerator)
    {
        $this->hasher = $hasher;
        $this->adminUrlGenerator = $adminUrlGenerator;
    }

    public static function getEntityFqcn(): string
    {
        return User::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('user.singular')
            ->setEntityLabelInPlural('user.plural')
            ->setDefaultSort(['id' => 'DESC']);
    }

    public function configureActions(Actions $actions): Actions
    {
        return $actions
            ->add(Crud::PAGE_INDEX, Action::DETAIL)
            ->disable(Action::DELETE, Action::BATCH_DELETE);
    }

    public function configureFilters(Filters $filters): Filters
    {
        return $filters
            ->add('email')
            ->add('type')
            ->add('roles')
            ->add('active')
            ->add('createdAt')
            ->add('updatedAt');
    }

    public function configureFields(string $pageName): iterable
    {
        //LIST
        if ($pageName === Crud::PAGE_INDEX) {
            return [
                IdField::new('id')->setLabel('ID')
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
                TextField::new('email')->setLabel('user.email'),
                AssociationField::new('type')
                    ->setLabel('user.type')
                    ->setCrudController(UserTypeCrudController::class)
                    ->setRequired(false),
                ArrayField::new('roles')->setLabel('user.roles'),
                BooleanField::new('active')->setLabel('user.active'),
            ];
        }

        //EDIT
        if ($pageName === Crud::PAGE_EDIT) {
            return [
                FormField::addTab('common.general'),

                FormField::addPanel('common.basic_data')->setColumns(6),
                IdField::new('id')->setLabel('common.id')->setDisabled(true),
                TextField::new('email')->setLabel('user.email'),
                TextField::new('plainPassword')
                    ->setLabel('user.password')
                    ->setFormType(PasswordType::class)
                    ->setRequired(false)
                    ->onlyOnForms(),
                AssociationField::new('type')
                    ->setLabel('user.type')
                    ->setCrudController(UserTypeCrudController::class)
                    ->setRequired(false)
                    ->autocomplete(),

                FormField::addPanel('common.security')->setColumns(6),
                ChoiceField::new('roles')
                    ->setLabel('user.roles')
                    ->allowMultipleChoices()
                    ->setChoices([
                        'Admin' => 'ROLE_ADMIN',
                        'Student' => 'ROLE_STUDENT',
                        'Professor' => 'ROLE_PROFESSOR',
                        'Collaborator' => 'ROLE_COLLABORATOR',
                        'Organization' => 'ROLE_ORGANIZATION',
                        'Beneficiary' => 'ROLE_BENEFICIARY',
                    ]),
                BooleanField::new('active')
                    ->setTemplatePath('admin/field/boolean_switch_edit.html.twig')
                    ->setLabel('user.active'),

                FormField::addTab('common.registry'),

                FormField::addPanel('common.timestamps')->setColumns(6),
                DateTimeField::new('createdAt')->setLabel('common.created_at')->setDisabled(true),
                DateTimeField::new('updatedAt')->setLabel('common.updated_at')->setDisabled(true),

                FormField::addPanel('common.audit')->setColumns(6),
                TextField::new('createdBy')->setLabel('common.created_by')->setDisabled(true),
                TextField::new('updatedBy')->setLabel('common.updated_by')->setDisabled(true),
            ];
        }

        //NEW
        if ($pageName === Crud::PAGE_NEW) {
            return [
                FormField::addTab('common.general'),

                FormField::addPanel('common.basic_data')->setColumns(6),
                TextField::new('email')->setLabel('user.email'),
                TextField::new('plainPassword')
                    ->setLabel('user.password')
                    ->setFormType(PasswordType::class)
                    ->setRequired(true)
                    ->onlyOnForms(),
                AssociationField::new('type')
                    ->setLabel('user.type')
                    ->setCrudController(UserTypeCrudController::class)
                    ->setRequired(false)
                    ->autocomplete(),

                FormField::addPanel('common.security')->setColumns(6),
                ChoiceField::new('roles')
                    ->setLabel('user.roles')
                    ->allowMultipleChoices()
                    ->setChoices([
                        'Admin' => 'ROLE_ADMIN',
                        'Student' => 'ROLE_STUDENT',
                        'Professor' => 'ROLE_PROFESSOR',
                        'Collaborator' => 'ROLE_COLLABORATOR',
                        'Organization' => 'ROLE_ORGANIZATION',
                        'Beneficiary' => 'ROLE_BENEFICIARY',
                    ]),
                BooleanField::new('active')
                    ->setTemplatePath('admin/field/boolean_switch_edit.html.twig')
                    ->setLabel('user.active'),

                FormField::addTab('common.registry'),

                FormField::addPanel('common.timestamps')->setColumns(6),
                DateTimeField::new('createdAt')->setLabel('common.created_at')->setDisabled(true),
                DateTimeField::new('updatedAt')->setLabel('common.updated_at')->setDisabled(true),

                FormField::addPanel('common.audit')->setColumns(6),
                TextField::new('createdBy')->setLabel('common.created_by')->setDisabled(true),
                TextField::new('updatedBy')->setLabel('common.updated_by')->setDisabled(true),
            ];
        }

        //SHOW
        if ($pageName === Crud::PAGE_DETAIL) {
            return [
                FormField::addTab('common.general'),

                FormField::addPanel('common.basic_data')->setColumns(6),
                IdField::new('id')->setLabel('common.id'),
                TextField::new('email')->setLabel('user.email'),
                AssociationField::new('type')
                    ->setLabel('user.type')
                    ->setCrudController(UserTypeCrudController::class),

                FormField::addPanel('common.security')->setColumns(6),
                ArrayField::new('roles')->setLabel('user.roles'),
                BooleanField::new('active')->setLabel('user.active')
                    ->renderAsSwitch(false)
                    ->setTemplatePath('admin/field/boolean_switch.html.twig'),

                FormField::addTab('common.registry'),

                FormField::addPanel('common.timestamps')->setColumns(6),
                DateTimeField::new('createdAt')->setLabel('common.created_at'),
                DateTimeField::new('updatedAt')->setLabel('common.updated_at'),

                FormField::addPanel('common.audit')->setColumns(6),
                TextField::new('createdBy')->setLabel('common.created_by'),
                TextField::new('updatedBy')->setLabel('common.updated_by'),
            ];
        }

        return [];
    }

    public function updateEntity(EntityManagerInterface $entityManager, $entityInstance): void
    {
        if (!$entityInstance instanceof User) {
            return;
        }

        if ($entityInstance->getPlainPassword()) {
            $hashedPassword = $this->hasher->hashPassword(
                $entityInstance,
                $entityInstance->getPlainPassword()
            );

            $entityInstance->setPassword($hashedPassword);
        }

        parent::updateEntity($entityManager, $entityInstance);
    }

    public function persistEntity(EntityManagerInterface $entityManager, $entityInstance): void
    {
        if (!$entityInstance instanceof User) {
            return;
        }

        if ($entityInstance->getPlainPassword()) {
            $hashedPassword = $this->hasher->hashPassword(
                $entityInstance,
                $entityInstance->getPlainPassword()
            );
            $entityInstance->setPassword($hashedPassword);
        }

        parent::persistEntity($entityManager, $entityInstance);
    }

}
