<?php

namespace App\Controller\Admin;

use App\Entity\Payment;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\Field;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
class PaymentCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Payment::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setSearchFields(['method', 'status', 'reference', 'membership_id.user_id.firstName', 'membership_id.user_id.lastName']);
    }
    
    public function configureFields(string $pageName): iterable
    {
        return [
            Field::new('id')->onlyOnDetail(),
            Field::new('amount', 'Montant'),
            Field::new('date', 'Date'),
            Field::new('method', 'Méthode'),
            Field::new('status', 'Statut'),
            Field::new('reference', 'Référence'),
            AssociationField::new('membership_id', 'Adhésion'),

        ];
    }
    
}
