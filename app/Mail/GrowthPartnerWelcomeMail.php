<?php

namespace App\Mail;

use App\Models\User;
use App\Models\GrowthPartner;
use App\Models\Setting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class GrowthPartnerWelcomeMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $partner;
    public $plainPassword;
    public $attachAgreement;

    /**
     * Create a new message instance.
     *
     * @param User $user
     * @param GrowthPartner $partner
     * @param string|null $plainPassword
     * @param bool $attachAgreement
     */
    public function __construct(User $user, GrowthPartner $partner, ?string $plainPassword = null, bool $attachAgreement = true)
    {
        $this->user = $user;
        $this->partner = $partner;
        $this->plainPassword = $plainPassword;
        $this->attachAgreement = $attachAgreement;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        $siteName = Setting::get('site_name', 'SHNOUP');
        $replyEmail = Setting::get('support_email', 'support@shnoup.com');

        $mail = $this->subject("Welcome to {$siteName} Growth Partner Program - Account & Referral Details")
                     ->replyTo($replyEmail, "{$siteName} Support")
                     ->view('emails.partner_welcome');

        // Optionally attach the signed agreement PDF if uploaded and requested
        if ($this->attachAgreement && $this->partner && $this->partner->hasAgreement()) {
            $filePath = $this->partner->getAgreementFullPath();
            if ($filePath && file_exists($filePath)) {
                $mail->attach($filePath, [
                    'as'   => $this->partner->agreement_original_name ?: "SHNOUP_Partner_Agreement_{$this->partner->partner_code}.pdf",
                    'mime' => $this->partner->agreement_mime_type ?: 'application/pdf',
                ]);
            }
        }

        return $mail;
    }
}
