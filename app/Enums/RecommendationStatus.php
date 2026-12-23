<?php

namespace App\Enums;

enum RecommendationStatus: string
{
    case Recommended = 'recommended';
    case InEvaluation = 'in_evaluation';
    case InProgress = 'in_progress';
    case Completed = 'completed';

    public function label(): string
    {
        return match ($this) {
            self::Recommended => 'Direkomendasikan',
            self::InEvaluation => 'Dalam Evaluasi',
            self::InProgress => 'Sedang Berjalan',
            self::Completed => 'Selesai',
        };
    }
}

