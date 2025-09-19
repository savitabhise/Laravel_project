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

    <!-- Filters -->
    <div class="flex flex-wrap gap-4 mt-6" data-aos="fade-up">
        <div>
            <label class="block font-medium">Filter by Company</label>
            <select id="filter-company" class="border rounded-lg px-3 py-2">
                <option value="">All Companies</option>
                @foreach($companies as $company)
                    <option value="{{ $company->name }}">{{ $company->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block font-medium">Filter by Position</label>
            <select id="filter-position" class="border rounded-lg px-3 py-2">
                <option value="">All Positions</option>
                @foreach($positions as $pos)
                    @if($pos) 
                        <option value="{{ $pos }}">{{ $pos }}</option>
                    @endif
                @endforeach
            </select>
        </div>
    </div>

    <!-- Table -->
    <div class="mt-6 overflow-x-auto">
        <table id="employeesTable" class="min-w-full border bg-white rounded-xl shadow" data-aos="fade-up">
            <thead class="bg-indigo-600 text-white">
                <tr>
                    <th class="px-4 py-2">ID</th>
                    <th class="px-4 py-2">First</th>
                    <th class="px-4 py-2">Last</th>
                    <th class="px-4 py-2">Email</th>
                    <th class="px-4 py-2">Company</th>
                    <th class="px-4 py-2">Position</th>
                    <th class="px-4 py-2">Manager</th>
                    <th class="px-4 py-2">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($employees as $emp)
                <tr>
                    <td>{{ $emp->id }}</td>
                    <td>{{ $emp->first_name }}</td>
                    <td>{{ $emp->last_name }}</td>
                    <td>{{ $emp->email }}</td>
                    <td>{{ $emp->company?->name }}</td>
                    <td>{{ $emp->position }}</td>
                    <td>
                        @if($emp->manager)
                            {{ $emp->manager->first_name }} {{ $emp->manager->last_name }}
                        @else
                            —
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('employees.edit',$emp) }}" class="bg-yellow-400 text-white px-3 py-1 rounded-lg shadow hover:bg-yellow-500">Edit</a>
                        <form action="{{ route('employees.destroy',$emp) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Delete this employee?')">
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

<!-- DataTables Script -->
<script>
$(document).ready(function() {
    var table = $('#employeesTable').DataTable();

    // Custom filters
    $('#filter-company, #filter-position').on('change', function() {
        var company = $('#filter-company').val();
        var position = $('#filter-position').val();

        table.columns(4).search(company).columns(5).search(position).draw();
    });
});
</script>
@endsection
