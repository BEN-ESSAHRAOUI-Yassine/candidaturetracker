<?php

namespace App\Enums;

enum CandidatureStatus: string
{
    case ToReview = 'to_review';
    case InterviewScheduled = 'interview_scheduled';
    case OfferReceived = 'offer_received';
    case Rejected = 'rejected';
    case Abandoned = 'abandoned';
    case Relanced = 'relanced';

    public function label(): string
    {
        return match ($this) {
            self::ToReview          => 'En attente',
            self::InterviewScheduled => 'Entretien planifié',
            self::OfferReceived     => 'Offre reçue',
            self::Rejected          => 'Refusé',
            self::Abandoned         => 'Abandonné',
            self::Relanced          => 'Relancé',
        };
    }
}
