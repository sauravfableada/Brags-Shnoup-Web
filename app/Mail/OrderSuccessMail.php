<?php

namespace App\Mail;

use App\Models\Order;
use App\Models\Setting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderSuccessMail extends Mailable
{
    use Queueable, SerializesModels;

    public $order;
    public $user;
    
    // Company properties
    public $companyName;
    public $companyAddress;
    public $companyEmail;
    public $companyPhone;
    public $companyGSTIN;

    // Customer properties
    public $customerName;
    public $customerPhone;
    public $customerEmail;
    public $customerGSTIN;

    public $logoUrl;

    /**
     * Create a new message instance.
     */
    public function __construct(Order $order)
    {
        $this->order = $order;
        $this->user = $order->user;
        
        // Dynamic Company Settings
        // Always use mail_username as the from email — SMTP server (Hostinger) requires the
        // authenticated user as the sender. Any other address causes a 553 rejection.
        $this->companyEmail = Setting::get('mail_from_address', 'support@shnoup.com');
        $this->companyName = Setting::get('mail_from_name', 'SHNOUP Support');

        $this->companyAddress = Setting::get('invoice_company_address', '71–75 Shelton Street, Covent Garden, London, United Kingdom, WC2H 9JQ');
        $this->companyPhone = Setting::get('invoice_company_phone', '+44 20 1234 5678');
        $this->companyGSTIN = Setting::get('invoice_vat_number', 'GB489190935');
        $this->logoUrl = Setting::get('site_logo', '');

        // Dynamic Customer Info
        $this->customerName = $this->user ? $this->user->name : 'Customer';
        $this->customerEmail = $this->user ? $this->user->email : '';
        $this->customerPhone = ($this->user && $this->user->phone) ? $this->user->phone : '';
        $this->customerGSTIN = Setting::get('customer_vat_number', '');
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Thank you for your order! #' . str_pad($this->order->id, 6, '0', STR_PAD_LEFT))
                    ->replyTo('support@shnoup.com', 'SHNOUP Support')
                    ->view('emails.order_success');
    }
}
