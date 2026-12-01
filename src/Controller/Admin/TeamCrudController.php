<?php

namespace App\Controller\Admin;

use App\Entity\Team;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\Field;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
class TeamCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Team::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setSearchFields(['name', 'category', 'season_id.name']);
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            Field::new('id')->onlyOnDetail(),
            Field::new('name', 'Nom'),
            Field::new('category', 'Catégorie'),
            AssociationField::new('season_id', 'Saison'),
            AssociationField::new('teamMembers', 'Membres'),
        ];
    }
}
