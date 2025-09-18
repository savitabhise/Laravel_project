@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6 max-w-2xl">
    <h1 class="text-3xl font-bold mb-6" data-aos="fade-right">Edit Employee</h1>

    <form action="{{ route('employees.update',$employee) }}" method="POST" class="bg-white p-6 rounded-xl shadow-lg space-y-4" data-aos="fade-up">
        @csrf @method('PUT')

        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="block font-medium">First Name</label>
                <input type="text" name="first_name" value="{{ $employee->first_name }}" class="w-full border rounded-lg px-3 py-2" required>
            </div>
            <div>
                <label class="block font-medium">Last Name</label>
                <input type="text" name="last_name" value="{{ $employee->last_name }}" class="w-full border rounded-lg px-3 py-2">
            </div>
        </div>

        <div>
            <label class="block font-medium">Email</label>
            <input type="email" name="email" value="{{ $employee->email }}" class="w-full border rounded-lg px-3 py-2" required>
        </div>

        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="block font-medium">Phone</label>
                <input type="text" name="phone" value="{{ $employee->phone }}" class="w-full border rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="block font-medium">Position</label>
                <input type="text" name="position" value="{{ $employee->position }}" class="w-full border rounded-lg px-3 py-2">
            </div>
        </div>

        <div>
            <label class="block font-medium">Company</label>
            <select name="company_id" class="w-full border rounded-lg px-3 py-2" required>
                @foreach($companies as $company)
                    <option value="{{ $company->id }}" {{ $employee->company_id==$company->id ? 'selected' : '' }}>
                        {{ $company->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block font-medium">Manager</label>
            <select name="manager_id" class="w-full border rounded-lg px-3 py-2">
                <option value="">-- None --</option>
                @foreach($managers as $mgr)
                    <option value="{{ $mgr->id }}" {{ $employee->manager_id==$mgr->id ? 'selected' : '' }}>
                        {{ $mgr->first_name }} {{ $mgr->last_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="grid md:grid-cols-3 gap-4">
            <div>
                <label class="block font-medium">Country</label>
                <input type="text" name="country" value="{{ $employee->country }}" class="w-full border rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="block font-medium">State</label>
                <input type="text" name="state" value="{{ $employee->state }}" class="w-full border rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="block font-medium">City</label>
                <input type="text" name="city" value="{{ $employee->city }}" class="w-full border rounded-lg px-3 py-2">
            </div>
        </div>

        <div>
            <label class="block font-medium">Address</label>
            <textarea name="address" class="w-full border rounded-lg px-3 py-2">{{ $employee->address }}</textarea>
        </div>

        <div class="flex justify-between">
            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg shadow hover:bg-indigo-700">Update</button>
            <a href="{{ route('employees.index') }}" class="text-gray-600 hover:underline">Cancel</a>
        </div>
    </form>
</div>
@endsection
