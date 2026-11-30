<?php

namespace App\Controller;

use App\Entity\Users;
use App\Repository\MembershipRepository;
use App\Repository\SeasonRepository;
use App\Service\MembershipPaymentTracker;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
class ProfileController extends AbstractController
{
    // Pas d'identifiant dans l'adresse : chacun ne voit que son propre profil
    #[Route('/profil', name: 'app_profile', methods: ['GET'])]
    public function index(
        #[CurrentUser] Users $user,
        SeasonRepository $seasons,
        MembershipRepository $memberships,
        MembershipPaymentTracker $tracker,
    ): Response {
        $season = $seasons->findOneBy(['is_active' => true]);
        $hasCurrent = false;
        $rows = [];

        foreach ($memberships->findBy(['user_id' => $user], ['id' => 'DESC']) as $membership) {
            $isCurrent = null !== $season && $membership->getSeasonId() === $season;
            $hasCurrent = $hasCurrent || $isCurrent;

            // La saison active, et les anciens dossiers encore en cours
            if ($isCurrent || 'En cours' === $membership->getStatus()) {
                $rows[] = [
                    'membership' => $membership,
                    'paid' => $tracker->getPaid($membership),
                    'remaining' => $tracker->getRemaining($membership),
                ];
            }
        }

        return $this->render('profile/index.html.twig', [
            'season' => $season,
            'hasCurrent' => $hasCurrent,
            'rows' => $rows,
        ]);
    }
}