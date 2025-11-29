<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;

use App\Models\Policy;
use App\Models\PolicyShipping;
use Illuminate\Http\Request;


class PolicyController extends Controller
{

    public function index()
    {
        return view('site.policy.index');
    }

    public function show($slug)
    {
        $policy = Policy::where('slug', $slug)->first();

        return view('site.policy.show', compact('policy'));
    }

    public function privacyPolicy()
    {
        $policy = Policy::where('slug', 'privacy-policy')->first();

        return view('site.policy.show', compact('policy'));
    }

    public function agreementPolicy()
    {
        $policy = Policy::where('slug', 'Business Agreement')->first();

        return view('site.policy.show', compact('policy'));
    }
    public function withdrawalsPolicy()
    {
        $policy = Policy::where('slug', 'withdrawals paymant policy')->first();

        return view('site.policy.show', compact('policy'));
    }

    public function showShipping($slug)
    {
        $policy = PolicyShipping::where('slug', $slug)->first();

        return view('site.policy.show_shipping', compact('policy'));
    }

    public function buyers()
    {
        $policies = Policy::where('role', 'customers')->paginate(50);
        return view('site.policy.buyer', compact('policies'));
    }

    public function sellers()
    {
        $policies = Policy::where('role', 'sellers')->paginate(50);
        return view('site.policy.seller', compact('policies'));
    }

    public function all()
    {
        $policies = Policy::where('role', 'third parties')->paginate(50);
        return view('site.policy.all', compact('policies'));
    }


}
