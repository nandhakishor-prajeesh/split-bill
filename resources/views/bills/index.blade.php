@extends('layouts.app')

@section('content')
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Your Bills</h1>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @if($bills->isEmpty())
            <div class="col-span-full text-center text-gray-500 py-10">
                <p>No bills found. Start by creating a new bill!</p>
                <a href="{{ route('bills.create') }}" class="btn-primary text-white px-6 py-3 rounded-lg mt-4 inline-block">Create Your First Bill</a>
            </div>
        @else
            @foreach($bills as $bill)
                <div class="card bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-semibold text-gray-800 mb-2">{{ $bill->name }}</h2>
                    <p class="text-gray-600 mb-4">{{ $bill->friends->count() }} Friends</p>
                    <a href="{{ route('bills.show', $bill) }}" class="btn-primary text-white px-4 py-2 rounded-lg inline-block">View Details</a>
                </div>
            @endforeach
        @endif
    </div>
@endsection