<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Mail\SubscriptionRenewalReminderMail;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class SendSubscriptionRenewalReminders extends Command
{
    protected $signature = 'subscriptions:send-renewal-reminders';

    protected $description = 'Send a reminder email to sellers whose subscription is renewing in exactly 7 days';

    public function handle()
    {
        // 7 days from now, start and end of day
        $startOfTargetDay = Carbon::now()->addDays(7)->startOfDay();
        $endOfTargetDay = Carbon::now()->addDays(7)->endOfDay();

        $users = User::where('role', 'seller')
            ->whereNotNull('vendor_subscription_expiry')
            ->whereBetween('vendor_subscription_expiry', [$startOfTargetDay, $endOfTargetDay])
            ->get();

        $count = 0;
        foreach ($users as $user) {
            Mail::to($user->email)->send(new SubscriptionRenewalReminderMail($user));
            $count++;
        }

        $this->info("Sent {$count} subscription renewal reminder(s).");
    }
}
