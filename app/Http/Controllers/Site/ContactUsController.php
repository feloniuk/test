<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Email;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactUsController extends Controller
{

    public function index()
    {
        return view('site.contact_us.contact_us');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|max:255|email',
            'subject' => 'required|max:255',
            'msg' => 'required'
        ]);

        if ($this->sendEmail($validatedData)) {
            return redirect()->back()->with('success', 'Your email has been sent!');
        }

        return redirect()->back()->with('error', 'Your email has not been sent!');
    }

//    public function store(Request $request)
//    {
//        $validatedData = $request->validate([
//            'name' => 'required|max:255',
//            'email' => 'required|max:255',
//            'subject' => 'required|max:255',
//            'msg' => 'required'
//        ]);
//
//
//        $user = User::where('email', $validatedData['email'])->first();
//
//
//        if ($user && $this->sendEmail($user, $validatedData)) {
//            return redirect()->back()->with('success', 'Your email has been sent!');
//        }
//        return redirect()->back()->with('error', 'Your email has been not sent!');
//
//    }

    private function sendEmail( $data)
    {
        Email::create($data);
        return Mail::to(env('EMAIL_SUPPORT'))->send(new \App\Mail\SupportEmail($data['email'], $data['subject'], $data['msg'],$data['name']));
    }
}
