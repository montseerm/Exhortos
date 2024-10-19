<?php

namespace App\Http\Controllers;

// use App\Models\Prueba;
use Illuminate\Http\Request;

class PruebaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        dd("Hola");
        // return view('browse_movies', [
        //     'movies' => Prueba::where('runtime', '<', 60)
        //         ->where('imdb.rating', '>', 8.5)
        //         ->orderBy('imdb.rating', 'desc')
        //         ->take(10)
        //         ->get()
        // ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    // public function edit(Prueba $prueba)
    // {
    //     //
    // }

    // /**
    //  * Update the specified resource in storage.
    //  */
    // public function update(Request $request, Prueba $prueba)
    // {
    //     //
    // }

    // /**
    //  * Remove the specified resource from storage.
    //  */
    // public function destroy(Prueba $prueba)
    // {
    //     //
    // }
}
