<?php

namespace App\Controller\Admin;

use App\Entity\Events;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\Field;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
class EventsCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Events::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setSearchFields(['status', 'user_id.firstName', 'user_id.lastName', 'user_id.email', 'season_id.name']);
    }

    
    public function configureFields(string $pageName): iterable
    {
        return [
            Field::new('id')->onlyOnDetail(),
            Field::new('type', 'Type'),
            TextEditorField::new('description', 'Description'),
            Field::new('start_date', 'Date de début'),
            Field::new('end_date', 'Date de fin'),
            Field::new('status', 'Statut'),
            AssociationField::new('team_id', 'Équipe'),
            AssociationField::new('location_id', 'Lieu'),
            Field::new('createdAt', 'Créé le')->onlyOnDetail(),
            Field::new('updatedAt', 'Mis à jour le')->onlyOnDetail(),
        ];
    }
    
}
