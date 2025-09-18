@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6 max-w-lg">
    <h1 class="text-3xl font-bold mb-6" data-aos="fade-right">Add Company</h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4" data-aos="fade-down">
            <ul>
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('companies.store') }}" method="POST" class="bg-white p-6 rounded-xl shadow-lg space-y-4" data-aos="fade-up">
        @csrf

        <div>
            <label class="block font-medium">Name</label>
            <input type="text" name="name" class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-indigo-200" required>
        </div>

        <div>
            <label class="block font-medium">Location</label>
            <input type="text" name="location" class="w-full border rounded-lg px-3 py-2">
        </div>

        <div>
            <label class="block font-medium">Website</label>
            <input type="text" name="website" class="w-full border rounded-lg px-3 py-2">
        </div>

        <div class="flex justify-between">
            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg shadow hover:bg-indigo-700">Save</button>
            <a href="{{ route('companies.index') }}" class="text-gray-600 hover:underline">Cancel</a>
        </div>
    </form>
</div>
@endsection
