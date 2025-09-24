<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log; // <-- Import the Log facade

class ReportHealth extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    // 1. This is the unique name for our command
    protected $signature = 'report:health';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generates a simple daily health report.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // 2. This is our main logic. It will be executed when the task runs.
        
        // Let's create a simple message.
        $message = "App Health Check: Everything is running smoothly. Time: " . now();

        // We will write this message to the default log file.
        Log::info($message);

        // We can also output a message to the console when run manually.
        $this->info('Health report generated successfully!');
    }
}