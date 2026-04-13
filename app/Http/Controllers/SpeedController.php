<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\PageSpeedService;
use App\Models\Lead;

class SpeedController extends Controller
{
    protected $service;

    public function __construct(PageSpeedService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        if (auth()->check()) {
            return redirect()->route('dashboard');
        }

        return view('home');
    }

    public function analyze(Request $request)
    {
       $request->validate([
        'url' => 'required|url',
        'email' => 'required|email'
    ]);

    // Save lead
    Lead::create([
        'email' => $request->email,
        'url' => $request->url,
    ]);

        $data = $this->service->analyze($request->url);

        return view('report', compact('data'));
    }
}