<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function story(): View
    {
        return view('pages.our-story');
    }

    public function catering(): View
    {
        return view('pages.catering');
    }

    public function support(): View
    {
        return view('pages.support', [
            'title' => 'Help & Support | Pramod Kitchen',
        ]);
    }

    public function paymentFaq(): View
    {
        return view('pages.payment-faq', [
            'title' => 'Payments & Billing FAQ',
        ]);
    }

    public function deliveryInfo(): View
    {
        return view('pages.delivery-info', [
            'title' => 'Delivery Information | Pramod Kitchen',
        ]);
    }

    public function terms(): View
    {
        return view('pages.terms', [
            'title' => 'Terms & Conditions | Pramod Kitchen',
        ]);
    }

    public function privacy(): View
    {
        return view('pages.privacy', [
            'title' => 'Privacy Policy | Pramod Kitchen',
        ]);
    }

    public function refund(): View
    {
        return view('pages.refund', [
            'title' => 'Refund & Return Policy | Pramod Kitchen',
        ]);
    }
}