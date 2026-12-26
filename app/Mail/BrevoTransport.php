<?php

namespace App\Mail;

use Illuminate\Support\Facades\Http;
use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\MessageConverter;

/**
 * Mengirim email lewat API Brevo (HTTPS), karena hosting seperti Railway menutup jalur SMTP.
 */
class BrevoTransport extends AbstractTransport
{
    public function __construct(private readonly ?string $key)
    {
        parent::__construct();
    }

    protected function doSend(SentMessage $message): void
    {
        $email = MessageConverter::toEmail($message->getOriginalMessage());
        $sender = $email->getFrom()[0];

        $response = Http::timeout(10)
            ->withHeaders(['api-key' => (string) $this->key])
            ->post('https://api.brevo.com/v3/smtp/email', [
                'sender' => ['email' => $sender->getAddress(), 'name' => $sender->getName() ?: config('app.name')],
                'to' => array_map(fn (Address $to) => ['email' => $to->getAddress()], $email->getTo()),
                'subject' => $email->getSubject(),
                // Brevo hanya menerima satu jenis isi per email
                ...($email->getHtmlBody()
                    ? ['htmlContent' => $email->getHtmlBody()]
                    : ['textContent' => $email->getTextBody()]),
            ]);

        if ($response->failed()) {
            throw new TransportException("Brevo menolak email ({$response->status()}): ".$response->json('message'));
        }
    }

    public function __toString(): string
    {
        return 'brevo';
    }
}
