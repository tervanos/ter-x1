<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class LandingController extends Controller
{
    public function home(): View
    {
        return view('pages.home', [
            'brand' => config('tervanos'),
        ]);
    }

    public function platform(): View
    {
        return view('pages.platform', [
            'brand' => config('tervanos'),
        ]);
    }

    public function technology(): View
    {
        return view('pages.technology', [
            'brand' => config('tervanos'),
        ]);
    }

    public function terX1(): View
    {
        return view('pages.ter-x1', [
            'brand' => config('tervanos'),
        ]);
    }

    public function pricing(): View
    {
        return view('pages.pricing', [
            'brand' => config('tervanos'),
        ]);
    }

    public function about(): View
    {
        return view('pages.about', [
            'brand' => config('tervanos'),
        ]);
    }

    public function faq(): View
    {
        return view('pages.faq', [
            'brand' => config('tervanos'),
        ]);
    }

    public function privacy(): View
    {
        return view('pages.privacy', [
            'brand' => config('tervanos'),
        ]);
    }

    public function terms(): View
    {
        return view('pages.terms', [
            'brand' => config('tervanos'),
        ]);
    }

    public function workspaceLogin(): View
    {
        return view('pages.login', [
            'brand' => config('tervanos'),
        ]);
    }
}
