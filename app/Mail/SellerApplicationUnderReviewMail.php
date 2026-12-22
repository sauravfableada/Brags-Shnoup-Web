<?php

namespace App\Mail;

use App\Models\Order;
use App\Models\Setting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SellerApplicationUnderReviewMail extends Mailable
{
    use Queueable, SerializesModels;

    public $order;
    public $user;
    public $companyName;
    public $companyAddress;
    public $companyEmail;
    public $companyPhone;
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
        
        $this->companyEmail = Setting::get('mail_from_address', 'support@shnoup.com');
        $this->companyName = Setting::get('mail_from_name', 'SHNOUP Support');

        $this->companyAddress = Setting::get('invoice_company_address', 'London, UK');
        $this->companyPhone = Setting::get('invoice_company_phone', '+44 20 1234 5678');
        $this->logoUrl = Setting::get('site_logo', '');

        $this->customerName = $this->user ? $this->user->name : 'Seller';
        $this->customerEmail = $this->user ? $this->user->email : '';
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Your SHNOUP Business Application is Under Review')
                    ->replyTo('support@shnoup.com', 'SHNOUP Support')
                    ->view('emails.business_under_review');
    }
}
