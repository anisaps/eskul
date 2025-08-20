<?php

namespace App\Http\Controllers;

use App\Models\koordinator_ekskul;
use App\Http\Requests\Storekoordinator_ekskulRequest;
use App\Http\Requests\Updatekoordinator_ekskulRequest;

class KoordinatorEkskulController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('koor_eskul.dashboard');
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
    public function store(Storekoordinator_ekskulRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(koordinator_ekskul $koordinator_ekskul)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(koordinator_ekskul $koordinator_ekskul)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Updatekoordinator_ekskulRequest $request, koordinator_ekskul $koordinator_ekskul)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(koordinator_ekskul $koordinator_ekskul)
    {
        //
    }
}
