<?php

namespace App\Models;

class Project extends PortfolioItem
{
    protected function casts(): array
    {
        return ['tags' => 'array'];
    }
}
