<?php

namespace App\Controller\Admin;

use App\Entity\Users;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\Field;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\EmailField;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
class UsersCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Users::class;
    }
    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setSearchFields(['firstName', 'lastName', 'email', 'phone']);
    }
    
    public function configureFields(string $pageName): iterable
    {
        return [
            Field::new('id')->onlyOnDetail(),
            EmailField::new('email'),
            Field::new('firstName', 'Prénom'),
            Field::new('lastName', 'Nom'),
            Field::new('phone', 'Téléphone'),
            Field::new('createdAt', 'Créé le')->hideOnForm(),
            Field::new('updatedAt', 'Mis à jour le')->hideOnForm(),
            AssociationField::new('memberships', 'Adhésions'),
            AssociationField::new('teamMembers', 'Membres d\'équipe'),
            BooleanField::new('isActive', 'Actif')->hideOnForm(),
        ];
    }
}
