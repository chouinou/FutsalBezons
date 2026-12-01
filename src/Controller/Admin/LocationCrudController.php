<?php

namespace App\Controller\Admin;

use App\Entity\Location;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\Field;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
class LocationCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Location::class;
    }
    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setSearchFields(['name', 'adress', 'city']);
    }
    
    public function configureFields(string $pageName): iterable
    {
        return [
            Field::new('id')->onlyOnDetail(),
            Field::new('name', 'Nom'),
            Field::new('adress', 'Adresse'),
            Field::new('city', 'Ville'),
        ];
    }
    
}
