@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Add Expense to {{ $bill->name }}</h1>
        <form action="{{ route('expenses.store', $bill) }}" method="POST" class="card bg-white rounded-lg shadow-md p-6">
            @csrf
            <div class="mb-6 input-container">
                <input type="text" name="title" id="title" class="block w-full border-gray-300 rounded-lg shadow-sm focus:ring-teal-500 focus:border-teal-500 py-3 px-4 @error('title') input-error @enderror" placeholder=" " required aria-describedby="title-error">
                <label for="title" class="text-sm">Expense Title</label>
                @error('title')
                    <p id="title-error" class="error-message text-red-500 text-sm mt-1 flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.732 6.732a1 1 0 011.414 0L10 7.586l.854-.854a1 1 0 111.414 1.414L11.414 9l.854.854a1 1 0 11-1.414 1.414L10 10.414l-.854.854a1 1 0 01-1.414-1.414L8.586 9l-.854-.854a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>
            <div class="mb-6 input-container">
                <input type="number" name="amount" id="amount" step="0.01" class="block w-full border-gray-300 rounded-lg shadow-sm focus:ring-teal-500 focus:border-teal-500 py-3 px-4 @error('amount') input-error @enderror" placeholder=" " required aria-describedby="amount-error">
                <label for="amount" class="text-sm">Amount</label>
                @error('amount')
                    <p id="amount-error" class="error-message text-red-500 text-sm mt-1 flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.732 6.732a1 1 0 011.414 0L10 7.586l.854-.854a1 1 0 111.414 1.414L11.414 9l.854.854a1 1 0 11-1.414 1.414L10 10.414l-.854.854a1 1 0 01-1.414-1.414L8.586 9l-.854-.854a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>
            <div class="mb-6 input-container">
                <select name="paid_by" id="paid_by" class="block w-full border-gray-300 rounded-lg shadow-sm focus:ring-teal-500 focus:border-teal-500 py-3 px-4 @error('paid_by') input-error @enderror" required aria-describedby="paid_by-error">
                    <option value="" disabled selected></option>
                    @foreach($friends as $friend)
                        <option value="{{ $friend->id }}">{{ $friend->name }}</option>
                    @endforeach
                </select>
                <label for="paid_by" class="text-sm">Paid By</label>
                @error('paid_by')
                    <p id="paid_by-error" class="error-message text-red-500 text-sm mt-1 flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.732 6.732a1 1 0 011.414 0L10 7.586l.854-.854a1 1 0 111.414 1.414L11.414 9l.854.854a1 1 0 11-1.414 1.414L10 10.414l-.854.854a1 1 0 01-1.414-1.414L8.586 9l-.854-.854a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Shared By</label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach($friends as $friend)
                        <div class="flex items-center">
                            <input type="checkbox" name="shared_by[]" value="{{ $friend->id }}" id="friend-{{ $friend->id }}" class="h-4 w-4 text-teal-600 border-gray-300 rounded focus:ring-teal-500" aria-describedby="shared_by-error">
                            <label for="friend-{{ $friend->id }}" class="ml-2 text-sm text-gray-700">{{ $friend->name }}</label>
                        </div>
                    @endforeach
                </div>
                @error('shared_by')
                    <p id="shared_by-error" class="error-message text-red-500 text-sm mt-1 flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.732 6.732a1 1 0 011.414 0L10 7.586l.854-.854a1 1 0 111.414 1.414L11.414 9l.854.854a1 1 0 11-1.414 1.414L10 10.414l-.854.854a1 1 0 01-1.414-1.414L8.586 9l-.854-.854a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>
            <button type="submit" class="btn-primary text-white px-6 py-3 rounded-lg w-full">Add Expense</button>
        </form>
    </div>
@endsection