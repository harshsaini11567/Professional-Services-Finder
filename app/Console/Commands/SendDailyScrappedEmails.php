<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Domains\Core\Scrapped\Models\Scrapped;
use Illuminate\Support\Facades\Mail;
use App\Domains\Admin\Scrapped\Mail\ScrappedUserMail;
use Carbon\Carbon;  

class SendDailyScrappedEmails extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:send-daily-scrapped-emails';
    
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send daily emails to new scrapped users';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info("Starting daily scrapped email job...");

        $chunkSize = 1000; 

        $this->info('Processing scrapped users in chunks of ' . $chunkSize);
        $this->info('Started time: ' . now()->setTimezone('Asia/Kolkata')->toDateTimeString());
        
        Scrapped::where('is_mail_sent', 0)
            ->whereNotNull('email')
            ->limit(10000)
            ->chunkById($chunkSize, function ($scrappedUsers) {
                $this->info('Processing chunk of ' . $scrappedUsers->count() . ' users');

                foreach ($scrappedUsers as $scrappedUser) {
                    try {
                        $juste_ios_url     = route('track.ios', $scrappedUser->uuid); 
                        $juste_android_url = route('track.android', $scrappedUser->uuid); 

                        Mail::to($scrappedUser->email)
                            ->queue(new ScrappedUserMail($scrappedUser, $juste_ios_url, $juste_android_url));
// dd('worked');
                        $scrappedUser->update(['is_mail_sent' => true]); // Mark as sent
                        // $this->info("Mail sent to: {$scrappedUser->email}");
                    } catch (\Exception $e) {
                        $this->error("Failed to send mail to {$scrappedUser->email}. Error: " . $e->getMessage());
                    }
                }
            });

        $this->info("Daily email sending completed.");
        $this->info('Ended time: ' . now()->setTimezone('Asia/Kolkata')->toDateTimeString());

        return Command::SUCCESS;
    }

}
