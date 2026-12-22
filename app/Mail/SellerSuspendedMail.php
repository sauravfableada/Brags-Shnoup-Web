<?php

namespace App\Mail;

use App\Models\User;
use App\Models\Setting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SellerSuspendedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $reason;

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
    public function __construct(User $user, string $reason = '')
    {
        $this->user = $user;
        $this->reason = $reason;

        $this->companyEmail = Setting::get('mail_from_address', 'support@shnoup.com');
        $this->companyName = Setting::get('mail_from_name', 'SHNOUP Support');

        $this->companyAddress = Setting::get('invoice_company_address', '71–75 Shelton Street, Covent Garden, London, United Kingdom, WC2H 9JQ');
        $this->companyPhone = Setting::get('invoice_company_phone', '+44 20 1234 5678');
        $this->logoUrl = Setting::get('site_logo', '');

        $this->customerName = $this->user->name;
        $this->customerEmail = $this->user->email;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Important Notice: Your SHNOUP Seller Account Has Been Suspended')
                    ->replyTo('support@shnoup.com', 'SHNOUP Support')
                    ->view('emails.seller_suspended');
    }
}
