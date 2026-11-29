<?php

namespace App\Controller\Admin;

use App\Entity\Users;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\QueryBuilder;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminRoute;
use EasyCorp\Bundle\EasyAdminBundle\Collection\FieldCollection;
use EasyCorp\Bundle\EasyAdminBundle\Collection\FilterCollection;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Dto\EntityDto;
use EasyCorp\Bundle\EasyAdminBundle\Dto\SearchDto;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\EmailField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
class PendingUsersCrudController extends UsersCrudController
{
    public function configureCrud(Crud $crud): Crud
    {
        return parent::configureCrud($crud)
            ->setPageTitle(Crud::PAGE_INDEX, 'Comptes à valider')
            ->setDefaultSort(['createdAt' => 'ASC']);
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            TextField::new('firstName', 'Prénom'),
            TextField::new('lastName', 'Nom'),
            EmailField::new('email', 'Email'),
            TextField::new('phone', 'Téléphone'),
            DateTimeField::new('createdAt', 'Inscrit le'),
        ];
    }

    public function configureActions(Actions $actions): Actions
    {
        $activate = Action::new('activate', 'Activer', 'fa fa-check')
            ->linkToCrudAction('activate');

        return parent::configureActions($actions)
            ->disable(Action::NEW, Action::EDIT, Action::DELETE, Action::BATCH_DELETE)
            ->add(Crud::PAGE_INDEX, $activate)
            ->setPermission('activate', 'ROLE_ADMIN');
    }

    public function createIndexQueryBuilder(
        SearchDto $searchDto,
        EntityDto $entityDto,
        FieldCollection $fields,
        FilterCollection $filters,
    ): QueryBuilder {
        $qb = parent::createIndexQueryBuilder($searchDto, $entityDto, $fields, $filters);
        $alias = $qb->getRootAliases()[0];

        return $qb->andWhere("$alias.isActive = :active")->setParameter('active', false);
    }

    #[AdminRoute('/{id}/activate', name: 'activate', options: ['methods' => ['GET', 'POST']])]
    public function activate(Users $id, Request $request, EntityManagerInterface $em): Response
    {
        $user = $id;

        if ($request->isMethod('POST')) {
            $token = $request->getPayload()->getString('_token');
            if (!$this->isCsrfTokenValid('activate'.$user->getId(), $token)) {
                throw $this->createAccessDeniedException('Jeton CSRF invalide.');
            }

            if (!$user->isActive()) {
                $user->setIsActive(true)->setUpdatedAt(new \DateTimeImmutable());
                $em->flush();
                $this->addFlash('success', 'Compte activé.');
            }

            return $this->redirectToRoute('admin_pending_users_index');
        }

        return $this->render('admin/activate_user.html.twig', ['account' => $user]);
    }
}