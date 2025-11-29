<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class MessageEmail extends Mailable
{
    use Queueable, SerializesModels;

//    public $name;
    public $user;
//    public $email;
    public $subject;
    public $msg;

    public function __construct( $user,$msg,$subject)
    {   $this->user = $user;
//        $this->name = $name;
//        $this->email = $email;
        $this->subject = $subject;
        $this->msg = $msg;
    }

    public function build()
    {
        return $this->from(env('EMAIL_SUPPORT'))
            ->to($this->user->email, 'Your mail')
            ->view('admin.message.custom', [
//            'name' => $this->name,
            'subject' => $this->subject,
//            'email' => $this->email,
            'msg' => $this->msg,
        ]);
    }
}

