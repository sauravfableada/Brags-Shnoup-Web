<?php

namespace App\Mail;

use App\Models\Order;
use App\Models\Setting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SubscriptionSuccessMail extends Mailable
{
    use Queueable, SerializesModels;

    public $order;
    public $user;
    
    // Company properties
    public $companyName;
    public $companyAddress;
    public $companyEmail;
    public $companyPhone;

    // Customer properties
    public $customerName;
    public $customerEmail;

    public $logoUrl;

    /**
     * Create a new message instance.
     */
    public function __construct(Order $order)
    {
        $this->order = $order;
        $this->user = $order->user;
        
        $smtpUser = Setting::get('mail_username');
        $this->companyEmail = !empty($smtpUser) ? $smtpUser : Setting::get('mail_from_address', 'support@shnoup.com');

        $this->companyName = Setting::get('mail_from_name');
        if (empty($this->companyName)) {
            $this->companyName = Setting::get('invoice_company_name', 'SHNOUP LTD.');
        }

        $this->companyAddress = Setting::get('invoice_company_address', 'London, UK');
        $this->companyPhone = Setting::get('invoice_company_phone', '+91 98765 43210');
        $this->logoUrl = Setting::get('site_logo', '');

        $this->customerName = $this->user ? $this->user->name : 'Seller';
        $this->customerEmail = $this->user ? $this->user->email : '';
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->from($this->companyEmail, $this->companyName)
                    ->subject('Your Seller Subscription is Active! #' . str_pad($this->order->id, 6, '0', STR_PAD_LEFT))
                    ->view('emails.subscription_success');
    }
}
