@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-3xl font-bold mb-6" data-aos="fade-right">Companies</h1>

    <a href="{{ route('companies.create') }}" 
       class="bg-indigo-600 text-white px-4 py-2 rounded-lg shadow hover:bg-indigo-700 transition"
       data-aos="fade-up">
       + Add Company
    </a>

    @if(session('success'))
        <div class="mt-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded" data-aos="fade-down">
            {{ session('success') }}
        </div>
    @endif

    <div class="mt-6 overflow-x-auto">
        <table class="min-w-full border bg-white rounded-xl shadow" data-aos="fade-up">
            <thead class="bg-indigo-600 text-white">
                <tr>
                    <th class="px-4 py-2">ID</th>
                    <th class="px-4 py-2">Name</th>
                    <th class="px-4 py-2">Location</th>
                    <th class="px-4 py-2">Website</th>
                    <th class="px-4 py-2">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($companies as $company)
                <tr class="border-t hover:bg-gray-50 transition">
                    <td class="px-4 py-2">{{ $company->id }}</td>
                    <td class="px-4 py-2 font-semibold">{{ $company->name }}</td>
                    <td class="px-4 py-2">{{ $company->location }}</td>
                    <td class="px-4 py-2 text-indigo-600">{{ $company->website }}</td>
                    <td class="px-4 py-2 flex gap-2">
                        <a href="{{ route('companies.edit',$company) }}" class="bg-yellow-400 text-white px-3 py-1 rounded-lg shadow hover:bg-yellow-500">Edit</a>
                        <form action="{{ route('companies.destroy',$company) }}" method="POST" onsubmit="return confirm('Delete this company?')">
                            @csrf @method('DELETE')
                            <button class="bg-red-500 text-white px-3 py-1 rounded-lg shadow hover:bg-red-600">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
