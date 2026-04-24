<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CheckData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:check-data';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $competenceCount = \App\Models\Competence::count();
        $utilisateurCount = \App\Models\Utilisateur::count();

        $this->info("Nombre de compétences : {$competenceCount}");
        $this->info("Nombre d'utilisateurs : {$utilisateurCount}");
    }
}
