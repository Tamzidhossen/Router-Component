<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class demoController extends Controller
{
    function index()
    {
        // return response()->json([
        //     'message' => 'Hello, World!'
        // ]);
        $context = [
            'title' => 'Demo Page',
            'description' => 'This is a demo page using Inertia.js and Laravel.',
            'currency' => 'USD',
            'population' => 331002651,
        ];
        return Inertia::render('Demo', $context);
    }
}
