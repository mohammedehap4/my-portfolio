<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address; // أضف هذا السطر
use Illuminate\Mail\Mailables\Envelope; // أضف هذا السطر
use Illuminate\Mail\Mailables\Content;
use Illuminate\Queue\SerializesModels;

class ContactNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $data; // هذا المتغير سيحمل بيانات الفورم

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function build()
    {
        return $this->subject('رسالة جديدة من الموقع')
                    ->html("<h3>لديك رسالة جديدة:</h3>
                            <p><b>الاسم:</b> {$this->data['name']}</p>
                            <p><b>الإيميل:</b> {$this->data['email']}</p>
                            <p><b>الخدمة:</b> {$this->data['service']}</p>
                            <p><b>الرسالة:</b> {$this->data['message']}</p>");
    } 
    public function envelope(): Envelope
{
    return new Envelope(
        from: new Address('mohammedehap977@gmail.com', 'My Laravel Site'),
        subject: 'Contact Notification',
    );
}
}