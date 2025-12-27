<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    // index method
    public function Index()
    {

        return view('frontend.pages.index');
    }

    public function Shop()
    {

        return view('frontend.pages.shop');
    }
    public function Product_view()
    {

        return view('frontend.pages.product_view');
    }

}
