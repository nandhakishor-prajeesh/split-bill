@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Create a New Bill</h1>
        <form action="{{ route('bills.store') }}" method="POST" class="card bg-white rounded-lg shadow-md p-6">
            @csrf
            <div class="mb-6 input-container">
                <input type="text" name="name" id="name" class="block w-full border-gray-300 rounded-lg shadow-sm focus:ring-teal-500 focus:border-teal-500 py-3 px-4 @error('name') input-error @enderror" placeholder=" " required aria-describedby="name-error">
                <label for="name" class="text-sm">Bill Name</label>
                @error('name')
                    <p id="name-error" class="error-message text-red-500 text-sm mt-1 flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.732 6.732a1 1 0 011.414 0L10 7.586l.854-.854a1 1 0 111.414 1.414L11.414 9l.854.854a1 1 0 11-1.414 1.414L10 10.414l-.854.854a1 1 0 01-1.414-1.414L8.586 9l-.854-.854a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>
            <div class="mb-6" id="friends-container">
                <label class="block text-sm font-medium text-gray-700 mb-2">Friends</label>
                <div class="friend-input flex items-center mb-4 animate-fade-in">
                    <div class="input-container flex-1">
                        <input type="text" name="friends[]" class="block w-full border-gray-300 rounded-lg shadow-sm focus:ring-teal-500 focus:border-teal-500 py-3 px-4" placeholder=" " required aria-describedby="friend-error">
                        <label class="text-sm">Friend Name</label>
                    </div>
                    <button type="button" class="ml-3 text-red-500 hover:text-red-600 remove-friend" style="display:none;">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>
            <button type="button" id="add-friend" class="btn-secondary bg-gray-200 text-gray-700 px-4 py-2 rounded-lg mb-6">Add Another Friend</button>
            <button type="submit" class="btn-primary text-white px-6 py-3 rounded-lg w-full">Create Bill</button>
        </form>
    </div>

    <script>
        document.getElementById('add-friend').addEventListener('click', function() {
            const container = document.getElementById('friends-container');
            const friendInput = document.querySelector('.friend-input').cloneNode(true);
            friendInput.querySelector('input').value = '';
            friendInput.querySelector('.remove-friend').style.display = 'inline-flex';
            friendInput.classList.add('animate-fade-in');
            container.appendChild(friendInput);
        });

        document.addEventListener('click', function(e) {
            if (e.target.closest('.remove-friend')) {
                e.target.closest('.friend-input').remove();
            }
        });
    </script>
@endsection