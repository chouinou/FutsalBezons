<?php

namespace App\Controller;

use App\Entity\Membership;
use App\Entity\Users;
use App\Repository\MembershipRepository;
use App\Repository\SeasonRepository;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Validator\Constraints\IsTrue;

#[IsGranted('ROLE_USER')]
class MembershipController extends AbstractController
{
    #[Route('/adhesion', name: 'app_membership', methods: ['GET', 'POST'])]
    public function request(
        Request $request,
        #[CurrentUser] Users $user,
        SeasonRepository $seasons,
        MembershipRepository $memberships,
        EntityManagerInterface $em,
    ): Response {
        $season = $seasons->findOneBy(['is_active' => true]);
        $membership = null === $season ? null : $memberships->findOneBy([
            'user_id' => $user,
            'season_id' => $season,
        ]);
        $form = null;

        if (null !== $season && null === $membership) {
            $form = $this->createFormBuilder()
                ->add('confirm', CheckboxType::class, [
                    'label' => 'Je confirme mes informations et je demande mon adhésion.',
                    'constraints' => [new IsTrue(message: 'Veuillez confirmer votre demande.')],
                ])
                ->getForm();
            $form->handleRequest($request);

            if ($form->isSubmitted() && $form->isValid()) {
                // Tout est fixé côté serveur : rien ne vient du visiteur
                $new = (new Membership())
                    ->setUserId($user)
                    ->setSeasonId($season)
                    ->setStatus('En cours');

                try {
                    $em->persist($new);
                    $em->flush();
                    $this->addFlash('success', 'Votre demande d’adhésion est enregistrée.');
                } catch (UniqueConstraintViolationException) {
                    $this->addFlash('warning', 'Une demande existe déjà pour cette saison.');
                }

                return $this->redirectToRoute('app_profile');
            }
        }

        return $this->render('membership/request.html.twig', [
            'season' => $season,
            'membership' => $membership,
            'form' => $form?->createView(),
        ]);
    }
}