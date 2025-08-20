<?php

namespace App\Http\Controllers;

use App\Models\siswa_eskul;
use App\Http\Requests\Storesiswa_eskulRequest;
use App\Http\Requests\Updatesiswa_eskulRequest;

class SiswaEskulController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('siswa.dashboard');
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
    public function store(Storesiswa_eskulRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(siswa_eskul $siswa_eskul)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(siswa_eskul $siswa_eskul)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Updatesiswa_eskulRequest $request, siswa_eskul $siswa_eskul)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(siswa_eskul $siswa_eskul)
    {
        //
    }
}
