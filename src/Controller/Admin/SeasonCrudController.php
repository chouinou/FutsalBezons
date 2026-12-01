<?php

namespace App\Controller\Admin;

use App\Entity\Season;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\Field;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;

class SeasonCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Season::class;
    }

    
    public function configureFields(string $pageName): iterable
    {
        return [
            Field::new('id')->onlyOnDetail(),
            Field::new('name', 'Période'),
            DateField::new('startDate', 'Date de début'),
            DateField::new('endDate', 'Date de fin'),
            BooleanField::new('isActive', 'Active'),
            AssociationField::new('teams', 'Equipes'),
        ];
    }
    
}
