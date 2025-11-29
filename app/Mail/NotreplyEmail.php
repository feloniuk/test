<?php
namespace App\Mail;

use App\Models\EmailTemplate;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NotreplyEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public ?EmailTemplate $template = null;

    public function __construct( $user, EmailTemplate $template)
    {
        $this->user = $user;
        $this->template = $template;
    }

    public function build()
    {
        $code = 456128;
        $email = 'teste@emZil';
        $body = str_replace('{verification_otp}', $code , $this->template->body);
        $body = str_replace('{email}', $email , $body);

        return $this->from(env('EMAIL_NOT_REPLY'))
            ->to($this->user->email, 'Your mail')
            ->subject($this->template->subject)
        ->html($body);
//            ->view('admin.message.custom', [
////            'name' => $this->name,
//                'subject' => $this->subject,
////            'email' => $this->email,
//                'msg' => $this->msg,
//            ]);
    }
}

