@extends('layouts.app')

@section('content')

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    <x-card>
        <h3>Total User</h3>
        <p class="text-2xl font-bold">
            45
        </p>
    </x-card>

    <x-card>
        <h3>Total Artikel</h3>
        <p class="text-2xl font-bold">
            120
        </p>
    </x-card>

    <x-card>
        <h3>Total Report</h3>
        <p class="text-2xl font-bold">
            12
        </p>
    </x-card>

</div>

@endsection