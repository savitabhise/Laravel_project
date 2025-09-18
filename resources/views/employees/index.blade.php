@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-3xl font-bold mb-6" data-aos="fade-right">Employees</h1>

    <a href="{{ route('employees.create') }}" 
       class="bg-indigo-600 text-white px-4 py-2 rounded-lg shadow hover:bg-indigo-700 transition"
       data-aos="fade-up">
       + Add Employee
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
                    <th class="px-4 py-2">First</th>
                    <th class="px-4 py-2">Last</th>
                    <th class="px-4 py-2">Email</th>
                    <th class="px-4 py-2">Company</th>
                    <th class="px-4 py-2">Manager</th>
                    <th class="px-4 py-2">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($employees as $emp)
                <tr class="border-t hover:bg-gray-50 transition">
                    <td class="px-4 py-2">{{ $emp->id }}</td>
                    <td class="px-4 py-2">{{ $emp->first_name }}</td>
                    <td class="px-4 py-2">{{ $emp->last_name }}</td>
                    <td class="px-4 py-2">{{ $emp->email }}</td>
                    <td class="px-4 py-2">{{ $emp->company?->name }}</td>
                    <td class="px-4 py-2">
                        @if($emp->manager)
                            {{ $emp->manager->first_name }} {{ $emp->manager->last_name }}
                        @else
                            —
                        @endif
                    </td>
                    <td class="px-4 py-2 flex gap-2">
                        <a href="{{ route('employees.edit',$emp) }}" class="bg-yellow-400 text-white px-3 py-1 rounded-lg shadow hover:bg-yellow-500">Edit</a>
                        <form action="{{ route('employees.destroy',$emp) }}" method="POST" onsubmit="return confirm('Delete this employee?')">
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
