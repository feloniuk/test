<?php

namespace App\Http\Controllers;

use App\Models\Email;
use App\Models\EmailTemplate;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Mail;

class MessageController extends Controller
{
    public function index()
    {
        $emails = Email::orderBy('created_at', 'desc')->get();
        return view('admin.message.index', compact('emails'));
    }

    public function sent()
    {
        $emails = Email::orderBy('created_at', 'desc')->get();
        return view('admin.message.sent', compact('emails'));
    }

    public function create()
    {
        return view('admin.message.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'email' => 'required|max:255',
            'subject' => 'required|max:255',
            'msg' => 'required'
        ]);

        $user = User::where('email', $validatedData['email'])->first();
        if ($user && $this->sendEmail($user, $validatedData)) {
            return redirect()->back()->with('success', 'Your email has been sent!');
        }
        return redirect()->back()->with('error', 'Your email has been not sent!');

    }

    public function sendAll(Request $request) {
        $request->validate([
            'id_template' => 'required',
        ]);

        $template = EmailTemplate::find($request->id_template);
        $users = User::all();
        foreach ($users as $user) {
            $this->sendEmailnot($user, $template);
        }
        return redirect()->back()->with('success', 'Your email has been sent!');
    }

    private function sendEmail($user, $data)
    {
        $data['email'] = $user->email;
        $data['status'] = Email::STATUS_SENT;
        Email::create($data);
        return Mail::to($user->email)->send(new \App\Mail\MessageEmail($user, $data['subject'], $data['msg']));
    }

    private function sendEmailnot($user, EmailTemplate $template)
    {
        $data['email'] = $user->email;
        $data['status'] = Email::STATUS_SENT;
        Email::create($data);
        return Mail::to($user->email)->send(new \App\Mail\NotreplyEmail($user, $template));
    }

    public function show($id)
    {
        $email = Email::findOrFail($id);

        $email->update([
            'status' => Email::STATUS_READ
        ]);

        return view('admin.message.show', compact('email'));
    }

    public function edit($id)
    {
        $email = Email::findOrFail($id);
        $email->update([
            'status' => Email::STATUS_READ
        ]);

        return view('admin.message.edit', compact('email'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'subject' => 'required',
            'msg' => 'required',
        ]);

        $email = Email::findOrFail($id);
        $email->subject = $request->input('subject');
        $email->msg = $request->input('msg');
        $email->save();

        return redirect()->route('emails.index', $id)->with('success', 'Email updated successfully');
    }

    public function emailTemplate()
    {
        return view('admin.message.template');
    }

    public function emailVendor()
    {
        return view('admin.message.vendor_create');
    }

    public function vendorStore(Request $request)
    {
        $validatedData = $request->validate([
            'email' => 'required|max:255',
            'subject' => 'required|max:255',
            'msg' => 'required'
        ]);

        $vendor = Vendor::where('email', $validatedData['email'])->first();
        if ($vendor && $this->sendEmail($vendor, $validatedData)) {
            return redirect()->back()->with('success', 'Your email has been sent!');
        }
        return redirect()->back()->with('error', 'Your email has been not sent!');

    }

    public function userAll()
    {
        return view('admin.message.user_all');
    }

    public function vendorAll()
    {
        return view('admin.message.vendor_all');
    }

    public function sendVedorAll(Request $request)
    {
        $request->validate([
            'id_template' => 'required',
        ]);

        $template = EmailTemplate::find($request->id_template);
        $vendors = Vendor::all();
        foreach ($vendors as $vendor) {
            $this->sendEmailnot($vendor, $template);
        }
//        $validatedData = $request->validate([
//            'subject' => 'required|max:255',
//            'msg' => 'required'
//        ]);
//
//        $vendors = Vendor::all();
//        foreach ($vendors as $vendor) {
//            $this->sendEmailnot($vendor, $validatedData);
//        }
        return redirect()->back()->with('success', 'Your email has been sent!');
    }

    public function destroy($id)
    {
        $email = Email::findOrFail($id);
        $email->delete();

        return redirect()->route('emails.index')->with('success', 'Email deleted successfully');
    }

}
