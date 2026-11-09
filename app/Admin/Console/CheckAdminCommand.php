<?php

namespace App\Admin\Console;

use App\Admin\AdminAccounts;
use Illuminate\Console\Command;

/**
 * Appelée par deploy.sh avant la mise en ligne : refuse des comptes admin absents ou faibles.
 */
class CheckAdminCommand extends Command
{
    protected $signature = 'admin:check';

    protected $description = 'Vérifie les comptes admin définis dans le .env (ADMIN_*, CLIENT_*)';

    public function handle(): int
    {
        $problems = AdminAccounts::problems(app()->environment('production'));

        if ($problems === []) {
            $this->info('Comptes admin valides.');

            return self::SUCCESS;
        }

        $this->error('Comptes admin invalides :');
        foreach ($problems as $problem) {
            $this->line("  - {$problem}");
        }

        return self::FAILURE;
    }
}
