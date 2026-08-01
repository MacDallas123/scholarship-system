<?php
// app/Console/Commands/CleanExpiredSessions.php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CleanExpiredSessions extends Command
{
    protected $signature = 'session:clean';
    protected $description = 'Clean expired sessions from the database';

    public function handle()
    {
        if (Schema::hasTable('sessions')) {
            $expired = DB::table('sessions')
                ->where('last_activity', '<', time() - (config('session.lifetime') * 60))
                ->delete();

            $this->info("Cleaned {$expired} expired sessions.");
        }

        // Also clear user session_ids
        DB::table('users')->update(['session_id' => null]);

        $this->info('Session cleanup completed.');
    }
}