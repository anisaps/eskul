@extends('layouts.app')

@section('content')
<div class="p-6 bg-white rounded-md shadow-md">
    <h1 class="text-2xl font-bold text-gray-800">Dashboard Siswa</h1>
    <p class="mt-2 text-gray-600">Halo, {{ Auth::user()->name }} 👋</p>
</div>

<div class="mt-6 bg-white p-6 rounded-md shadow-md">
    <h2 class="text-xl font-semibold mb-4">Absensi Saya</h2>
    <ul class="list-disc pl-6 text-gray-600">
        <li>Total Kehadiran: 20</li>
        <li>Terlambat: 2</li>
        <li>Izin: 1</li>
    </ul>
</div>
@endsection
