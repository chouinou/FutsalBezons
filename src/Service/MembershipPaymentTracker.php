<?php

namespace App\Service;

use App\Entity\Membership;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

class MembershipPaymentTracker
{
    // Les calculs sont faits en centimes (entiers) pour éviter les erreurs d'arrondi
    public function __construct(
        #[Autowire('%app.membership_fee_cents%')]
        private readonly int $feeCents,
    ) {
    }

    public function getFee(): int
    {
        return $this->feeCents;
    }

    /** Montant réellement encaissé */
    public function getPaid(Membership $membership): int
    {
        return $this->sum($membership, ['Terminé']);
    }

    /** Montant attendu, par exemple un chèque pas encore encaissé */
    public function getPending(Membership $membership): int
    {
        return $this->sum($membership, ['En cours']);
    }

    public function getRemaining(Membership $membership): int
    {
        return max(0, $this->feeCents - $this->getPaid($membership));
    }

    /** Montant qu'on peut encore enregistrer sans dépasser la cotisation */
    public function getAvailable(Membership $membership): int
    {
        return max(0, $this->getRemaining($membership) - $this->getPending($membership));
    }

    public function canBeValidated(Membership $membership): bool
    {
        return 'En cours' === $membership->getStatus()
            && true === $membership->isMedicalCheck()
            && 0 === $this->getRemaining($membership);
    }

    /** @param list<string> $statuses */
    private function sum(Membership $membership, array $statuses): int
    {
        $total = 0;
        foreach ($membership->getPayments() as $payment) {
            if (in_array($payment->getStatus(), $statuses, true)) {
                $total += (int) round((float) $payment->getAmount() * 100);
            }
        }

        return $total;
    }
}