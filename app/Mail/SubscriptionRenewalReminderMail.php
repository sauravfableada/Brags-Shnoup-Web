<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SubscriptionRenewalReminderMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $amount;

    public function __construct(User $user)
    {
        $this->user = $user;
        
        $package = \App\Models\SubscriptionPackage::where('name', $user->vendor_subscription_plan)->first();
        $this->amount = $package ? $package->price_incl_tax : 199.99;
    }

    public function build()
    {
        return $this->subject('Action Required: Your SHNOUP Business Subscription is Renewing Soon')
                    ->view('emails.subscription_renewal_reminder');
    }
}
