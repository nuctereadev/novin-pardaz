<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Plan;
use App\Models\Service;
use App\Models\Step;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Models\Work;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'services' => Service::active()->get(),
            'works' => Work::active()->get(),
            'steps' => Step::active()->get(),
            'plans' => Plan::active()->get(),
            'members' => TeamMember::active()->get(),
            'testimonials' => Testimonial::active()->get(),
            'faqs' => Faq::active()->get(),
        ]);
    }
}
