<?php

namespace App\Console\Commands;

use App\Models\Investment;
use Illuminate\Console\Command;

class CompleteInvestments extends Command
{
    protected $signature = 'investments:complete';

    protected $description = 'Complete investments that have reached their end date';

    public function handle()
    {
        $completed = Investment::completeDue();

        $this->info("Completed {$completed} investments");
    }
}
