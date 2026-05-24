<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Domains\Core\Booking\Models\Booking;
use Carbon\Carbon;

class SendReviewReminderNotifications extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:send-review-reminder-notifications';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send push notifications to customers to review their booking after certain durations.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $now = Carbon::now();

        // Durations after booking end time (in hours)
        $intervals = [
            1    => ['label' => 'after_1_hour', 'message_key' => 'review_reminder_1_hour'],
            24   => ['label' => 'after_24_hours', 'message_key' => 'review_reminder_24_hours'],
            72   => ['label' => 'after_3_days', 'message_key' => 'review_reminder_3_days'],
            168  => ['label' => 'after_7_days', 'message_key' => 'review_reminder_7_days'],
        ];

        foreach ($intervals as $hours => $data) {
            $label = $data['label'];
            $messageKey = $data['message_key'];
            $targetTime = $now->copy()->subHours($hours);

            // Find bookings whose end time matches this interval
           $bookings = Booking::where('status', 'confirmed')
                ->get()
                ->filter(function ($booking) use ($targetTime) {
                    // Example time_slot: "02:00 - 03:00"
                    [$start, $end] = explode('-', $booking->time_slot);
                    $end = trim($end);
                    // Combine booking date + end time
                    $bookingDate = Carbon::parse($booking->booking_date)->format('Y-m-d');
                    $endDateTime = Carbon::parse("$bookingDate $end");
                    // Check if end time is within 1-hour window of target
                    return $endDateTime->between(
                        $targetTime->copy()->subHour(),
                        $targetTime
                    );
                });

            foreach ($bookings as $booking) {
                $customer = $booking->customer; // assuming ->customer() relation

                if (!$customer) {
                    continue;
                }

                // Use your helper function
                sendUserNotification(
                    $customer->id,
                    'review_reminder_title',   
                    $messageKey,
                    // 'review_reminder_message',
                    'review',
                    null,
                    false,
                    [
                        // 'interval' => str_replace('_', ' ', $label),
                        'booking_id' => $booking->id,
                    ]
                );

                $this->info("Sent reminder ({$label}) for booking {$booking->id}");
            }
        }

        return Command::SUCCESS;
    }
}
