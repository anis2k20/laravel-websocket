<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('send:pulse')]
#[Description('Command description')]
class SendPulse extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Sending pulse...');
        event(new \App\Events\ServerPulse(rand(0, 100)));
    }
}
