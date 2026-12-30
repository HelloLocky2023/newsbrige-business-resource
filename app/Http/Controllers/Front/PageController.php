<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    public function about(): View { return view('front.pages.about'); }
    public function privacy(): View { return view('front.pages.privacy'); }
    public function terms(): View { return view('front.pages.terms'); }
    public function disclaimer(): View { return view('front.pages.disclaimer'); }
    public function copyright(): View { return view('front.pages.copyright'); }
}
