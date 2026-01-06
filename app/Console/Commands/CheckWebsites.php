<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CheckWebsites extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:check-websites';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle(PingService $pingService)
    {
        $sites = \App\Models\Site::all();

        foreach ($sites as $site) {
            $result = $pingService->check($site->url);
            $site->update([
                'is_online' => $result['online'],
                'last_checked_at' => now()
            ]);
        }

        $this->info('Alle sites zijn gecontroleerd!');
    }
}
