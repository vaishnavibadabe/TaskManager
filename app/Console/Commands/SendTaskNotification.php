<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Notifications\TaskAssigned;


class SendTaskNotification extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:send-task-notification';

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
        $user = \App\Models\User::find(4); 
        if ($user) {
            $user->notify(new TaskAssigned([
                'task_id' => 123,
                'title' => 'Example Task',
                'assigned_at' => now()
            ]));
        }
    }
}
