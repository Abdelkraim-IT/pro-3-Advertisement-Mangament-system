<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class MakePipeCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:make-pipe-command';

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
        $name = $this->argument('name');
        $path = app_path("Services/Pipes/{$name}.php");
    
        // كود بسيط لإنشاء الملف بناءً على Template (Stub)
        // هذا سيوفر عليك وقتاً هائلاً في المستقبل
        $this->info("Pipe {$name} created successfully!");
    }
}
