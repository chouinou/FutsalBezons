<?php

namespace App\Controller\Admin;

use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use Symfony\Component\HttpFoundation\Response;
use App\Repository\EventsRepository;
use App\Repository\MembershipRepository;
use App\Repository\PaymentRepository;
use App\Repository\SeasonRepository;
use App\Repository\UsersRepository;

#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
class DashboardController extends AbstractDashboardController
{
    public function __construct(
    private readonly UsersRepository $users,
    private readonly MembershipRepository $memberships,
    private readonly PaymentRepository $payments,
    private readonly EventsRepository $events,
    private readonly SeasonRepository $seasons,
    ) {
    }

public function index(): Response
    {
        $upcoming = $this->events->createQueryBuilder('e')
            ->andWhere('e.start_date >= :now')
            ->andWhere('e.status != :abandoned')
            ->setParameter('now', new \DateTimeImmutable())
            ->setParameter('abandoned', 'Abandonné')
            ->orderBy('e.start_date', 'ASC')
            ->setMaxResults(5)
            ->getQuery()
            ->getResult();

        $stats = null;

        if ($this->isGranted('ROLE_ADMIN')) {
            $season = $this->seasons->findOneBy(['is_active' => true]);
            $members = 0;
            $collected = 0;

            if (null !== $season) {
                $members = $this->memberships->count(['season_id' => $season, 'status' => 'Terminé']);

                $collected = $this->payments->createQueryBuilder('p')
                    ->select('SUM(p.amount)')
                    ->join('p.membership_id', 'm')
                    ->andWhere('m.season_id = :season')
                    ->andWhere('p.status = :done')
                    ->setParameter('season', $season)
                    ->setParameter('done', 'Terminé')
                    ->getQuery()
                    ->getSingleScalarResult() ?? 0;
            }

            $stats = [
                'season' => $season?->getName(),
                'members' => $members,
                'collected' => (float) $collected,
                'pendingUsers' => $this->users->count(['isActive' => false]),
                'pendingMemberships' => $this->memberships->count(['status' => 'En cours']),
                'pendingPayments' => $this->payments->count(['status' => 'En cours']),
            ];
        }

        return $this->render('admin/dashboard.html.twig', [
            'stats' => $stats,
            'events' => $upcoming,
        ]);
    }
    
    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('Futsal Bezons');
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard('Dashboard', 'fa fa-home');
        yield MenuItem::section('En attente');
        yield MenuItem::linkTo(PendingUsersCrudController::class, 'Inscriptions en attente', 'fa fa-check');
        yield MenuItem::linkTo(PendingMembershipCrudController::class, 'Adhésions en attente', 'fa fa-user-clock');
        yield MenuItem::linkTo(PendingPaymentCrudController::class, 'Paiements en attente', 'fa fa-clock');
        yield MenuItem::section('Administration');
        yield MenuItem::linkto(UsersCrudController::class, 'Utilisateurs', 'fas fa-user');
        yield MenuItem::linkto(MembershipCrudController::class, 'Adhésions', 'fa fa-id-card-o');
        yield MenuItem::linkto(PaymentCrudController::class, 'Paiements', 'fa fa-money');
        yield MenuItem::section('Club');
        yield MenuItem::linkto(TeamCrudController::class, 'Equipes', 'fas fa-users');
        yield MenuItem::linkto(TeamMemberCrudController::class, 'Membres d\'équipe', 'fa fa-futbol-o');
        yield MenuItem::linkto(MembershipCrudController::class, 'Adhésions', 'fa fa-id-card-o');
        yield MenuItem::linkto(SeasonCrudController::class, 'Saison', 'fas fa-trophy');
        yield MenuItem::linkto(EventsCrudController::class, 'Evenements', 'fa fa-calendar-o');
        yield MenuItem::linkto(LocationCrudController::class, 'Lieux', 'fa fa-map-marker');
    }
}
