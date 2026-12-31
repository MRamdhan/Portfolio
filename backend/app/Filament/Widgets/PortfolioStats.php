<?php

namespace App\Filament\Widgets;

use App\Models\{Project, Skill, Experience};
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PortfolioStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $stats = [];
        foreach (['Projects' => Project::class, 'Skills' => Skill::class, 'Experiences' => Experience::class] as $label => $model) {
            $stats[] = Stat::make($label, $model::count())->description($model::published()->count().' published');
        }
        return $stats;
    }
}
