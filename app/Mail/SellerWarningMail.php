<?php

namespace App\Mail;

use App\Models\User;
use App\Models\Setting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SellerWarningMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $warningMessage;

    public $companyName;
    public $companyAddress;
    public $companyEmail;
    public $companyPhone;

    public $customerName;
    public $customerEmail;

    public $logoUrl;

    public function __construct(User $user, string $warningMessage = '')
    {
        $this->user = $user;
        $this->warningMessage = $warningMessage;

        $this->companyEmail = Setting::get('mail_from_address', 'support@shnoup.com');
        $this->companyName = Setting::get('mail_from_name', 'SHNOUP Support');

        $this->companyAddress = Setting::get('invoice_company_address', '71–75 Shelton Street, Covent Garden, London, United Kingdom, WC2H 9JQ');
        $this->companyPhone = Setting::get('invoice_company_phone', '+44 20 1234 5678');
        $this->logoUrl = Setting::get('site_logo', '');

        $this->customerName = $this->user->name;
        $this->customerEmail = $this->user->email;
    }

    public function build()
    {
        return $this->subject('Official Warning Notice: SHNOUP Seller Account Policy Warning')
                    ->replyTo('support@shnoup.com', 'SHNOUP Support')
                    ->view('emails.seller_warning');
    }
}
