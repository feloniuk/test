<?php

namespace App\Models;

use App\Mail\MessageEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\CustomEmail;
use Modules\Shop\Http\Models\Shop;

class Email extends Model
{
    use HasFactory;

    const STATUS_NEW = 1;
    const STATUS_UNREAD = 2;
    const STATUS_READ = 3;
    const STATUS_SENT = 4;

    const LABEL_INBOX = 1;

    const LABEL_DRAFT = 3;
    const LABEL_SPAM = 4;
    const LABEL_TRASH = 5;

    protected $table = 'emails';

    protected $fillable = [
        'shop_id',
        'user_id',
        'vendor_id',
        'name',
        'email',
        'subject',
        'msg',
        'status',
        'label',
    ];

    public function shop()
    {
        return $this->belongsTo(Shop::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class);

    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }


    public function sendTo($recipient)
    {
        $customEmail = new CustomEmail();
        $customEmail->viewData = [
            'shop_id' => $this->shop_id,
            'user_id' => $this->user_id,
            'vendor_id' => $this->vendor_id,
            'name' => $this->name,
            'email' => $this->email,
            'subject' => $this->subject,
            'msg' => $this->msg,
            'status' => $this->status,

        ];

        Mail::to($recipient)->send($customEmail);
    }

    public function messageTo($recipient)
    {
        $messageEmail = new MessageEmail();
        $messageEmail->viewData = [
            'shop_id' => $this->shop_id,
            'user_id' => $this->user_id,
            'vendor_id' => $this->vendor_id,
            'name' => $this->name,
            'email' => $this->email,
            'subject' => $this->subject,
            'msg' => $this->msg,
            'status' => $this->status,

        ];

        Mail::to($recipient)->send($messageEmail);
    }



    public static function countNew()
    {
       return Email::where('status', '=', Email::STATUS_NEW)->count();

    }
}
