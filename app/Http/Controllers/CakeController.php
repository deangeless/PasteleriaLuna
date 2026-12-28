<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cake;

class CakeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
        $cakes = Cake::where('is_available', true)->get();

        return view('cakes.index', compact('cakes'));

    }

    /**
     * Display the specified resource.
     */
    public function show(Cake $cake)
    {
        
        abort_if(! $cake ->isAvailable(), 404);

        return view ('cakes.show', compact('cake'));

    }

}
