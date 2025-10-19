<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Person;
use App\Mail\PopularPersonAlertMail;
use Illuminate\Support\Facades\Mail;

class NotifyPopularPersons extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'notify:popular';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Notify admin when a person like_count exceeds threshold';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $threshold = (int) (env('POPULAR_THRESHOLD', 50));
        $adminEmail = env('ADMIN_EMAIL', 'admin@example.com');

        $people = Person::where('like_count', '>', $threshold)
            ->where('notified', false)
            ->get();

        foreach ($people as $person) {
            Mail::to($adminEmail)->send(new PopularPersonAlertMail($person));
            $person->notified = true;
            $person->save();
            $this->info("Notified for person ID {$person->id} ({$person->name})");
        }

        if ($people->isEmpty()) {
            $this->info('No persons exceeded the threshold.');
        }

        return self::SUCCESS;
    }
}
