@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6 max-w-2xl">
    <h1 class="text-3xl font-bold mb-6" data-aos="fade-right">Add Employee</h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4" data-aos="fade-down">
            <ul>
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('employees.store') }}" method="POST" class="bg-white p-6 rounded-xl shadow-lg space-y-4" data-aos="fade-up">
        @csrf

        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="block font-medium">First Name</label>
                <input type="text" name="first_name" class="w-full border rounded-lg px-3 py-2" required>
            </div>
            <div>
                <label class="block font-medium">Last Name</label>
                <input type="text" name="last_name" class="w-full border rounded-lg px-3 py-2">
            </div>
        </div>

        <div>
            <label class="block font-medium">Email</label>
            <input type="email" name="email" class="w-full border rounded-lg px-3 py-2" required>
        </div>

        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="block font-medium">Phone</label>
                <input type="text" name="phone" class="w-full border rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="block font-medium">Position</label>
                <input type="text" name="position" class="w-full border rounded-lg px-3 py-2">
            </div>
        </div>

        <div>
            <label class="block font-medium">Company</label>
            <select name="company_id" class="w-full border rounded-lg px-3 py-2" required>
                <option value="">-- Select Company --</option>
                @foreach($companies as $company)
                    <option value="{{ $company->id }}">{{ $company->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block font-medium">Manager</label>
            <select name="manager_id" class="w-full border rounded-lg px-3 py-2">
                <option value="">-- None --</option>
                @foreach($managers as $mgr)
                    <option value="{{ $mgr->id }}">{{ $mgr->first_name }} {{ $mgr->last_name }}</option>
                @endforeach
            </select>
        </div>

        <div class="grid md:grid-cols-3 gap-4">
            <div>
                <label class="block font-medium">Country</label>
                <input type="text" name="country" class="w-full border rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="block font-medium">State</label>
                <input type="text" name="state" class="w-full border rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="block font-medium">City</label>
                <input type="text" name="city" class="w-full border rounded-lg px-3 py-2">
            </div>
        </div>

        <div>
            <label class="block font-medium">Address</label>
            <textarea name="address" class="w-full border rounded-lg px-3 py-2"></textarea>
        </div>

        <div class="flex justify-between">
            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg shadow hover:bg-indigo-700">Save</button>
            <a href="{{ route('employees.index') }}" class="text-gray-600 hover:underline">Cancel</a>
        </div>
    </form>
</div>
@endsection
