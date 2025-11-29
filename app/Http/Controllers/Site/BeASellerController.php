<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\{
    Faq,
    FaqTopics,
    Plan,
};
use Modules\Commission\Http\Models\Commission;

class BeASellerController extends Controller
{
    public function beSeller(){

        $topics = FaqTopics::all();

        $plans = Plan::all();

        $commission = Commission::getAll()->first();

        return view('site.beSeller.index', ['plans' => $plans, 'topics' => $topics, 'commission' => $commission]);
    }

    public function sellerRegistration(){
        return view('site.beSeller.seller_registration');
    }
}
