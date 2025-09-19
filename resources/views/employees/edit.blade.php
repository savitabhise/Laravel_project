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
                <select id="country" name="country" class="w-full border rounded-lg px-3 py-2"></select>
            </div>
            <div>
                <label class="block font-medium">State</label>
                <select id="state" name="state" class="w-full border rounded-lg px-3 py-2"></select>
            </div>
            <div>
                <label class="block font-medium">City</label>
                <select id="city" name="city" class="w-full border rounded-lg px-3 py-2"></select>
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

<script>
$(function() {
    // If editing, Laravel will provide these variables via Blade interpolation
    const existingCountry = @json(old('country', $employee->country ?? null));
    const existingState   = @json(old('state', $employee->state ?? null));
    const existingCity    = @json(old('city', $employee->city ?? null));

    // Helper to clear a select and set placeholder
    function emptySelect($sel, placeholder){
        $sel.empty();
        $sel.append($('<option>').val('').text(placeholder));
    }

    // Load countries
    function loadCountries() {
        emptySelect($('#country'), '-- Select Country --');
        $.get('/locations/countries', function(data){
            data.forEach(c => {
                // c has name, iso2, etc.
                const $opt = $('<option>')
                    .val(c.name)                // store name in DB
                    .text(c.name)
                    .attr('data-iso2', c.iso2); // use iso2 to request states
                $('#country').append($opt);
            });

            // If editing, set selected and trigger load states
            if (existingCountry) {
                $('#country').val(existingCountry).change();
            }
        });
    }

    // Load states for given countryIso2
    function loadStates(countryIso2) {
        emptySelect($('#state'), '-- Select State --');
        emptySelect($('#city'), '-- Select City --');
        if (!countryIso2) return;
        $.get('/locations/states?country=' + countryIso2, function(data){
            data.forEach(s => {
                const $opt = $('<option>')
                    .val(s.name)    // store name
                    .text(s.name)
                    .attr('data-iso2', s.iso2);
                $('#state').append($opt);
            });

            if (existingState) {
                $('#state').val(existingState).change();
            }
        });
    }

    // Load cities for given countryIso2 & stateIso2
    function loadCities(countryIso2, stateIso2) {
        emptySelect($('#city'), '-- Select City --');
        if (!countryIso2 || !stateIso2) return;
        $.get('/locations/cities?country=' + countryIso2 + '&state=' + stateIso2, function(data){
            data.forEach(ci => {
                const $opt = $('<option>')
                    .val(ci.name)
                    .text(ci.name);
                $('#city').append($opt);
            });

            if (existingCity) {
                $('#city').val(existingCity);
            }
        });
    }

    // When country select changes: fetch states
    $('#country').on('change', function(){
        const iso2 = $(this).find(':selected').data('iso2');
        loadStates(iso2);
    });

    // When state select changes: fetch cities
    $('#state').on('change', function(){
        const countryIso2 = $('#country').find(':selected').data('iso2');
        const stateIso2   = $(this).find(':selected').data('iso2');
        loadCities(countryIso2, stateIso2);
    });

    // initial load
    loadCountries();
});
</script>

@endsection
