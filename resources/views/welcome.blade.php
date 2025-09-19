@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-r from-indigo-50 to-white py-20">
    <div class="container mx-auto grid md:grid-cols-2 gap-8 items-center">
        <div data-aos="fade-right">
            <h1 class="text-4xl md:text-5xl font-extrabold mb-4">
                Manage <span class="text-indigo-600">Companies & Employees</span> with Ease
            </h1>
            <p class="mb-6 text-gray-600 text-lg">
                A simple Office Management System where you can handle employees, companies, managers, 
                and locations — all in one place.
            </p>
            <a href="{{ route('employees.index') }}" 
               class="inline-block bg-indigo-600 text-white px-6 py-3 rounded-lg shadow hover:bg-indigo-700 transition">
               Get Started
            </a>
        </div>
        <div data-aos="zoom-in" class="flex justify-center">
            <img src="https://dummyimage.com/500x350/6366f1/ffffff&text=Office+Mgmt" 
                 alt="hero" class="w-full max-w-md rounded-lg shadow-lg">
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-16 bg-white">
    <div class="container mx-auto text-center mb-12">
        <h2 class="text-3xl font-bold" data-aos="fade-up">Why Choose Us</h2>
        <p class="text-gray-600 max-w-2xl mx-auto mt-2" data-aos="fade-up" data-aos-delay="100">
            Fast, simple and built for small teams — our system is made for efficiency.
        </p>
    </div>
    <div class="container mx-auto grid md:grid-cols-3 gap-6">
        <div data-aos="fade-up" class="p-6 bg-indigo-50 rounded-xl shadow hover:shadow-lg transition">
            <h3 class="font-semibold mb-2 text-indigo-700">Employee CRUD</h3>
            <p class="text-gray-600">Easily add, edit, delete, and manage employees.</p>
        </div>
        <div data-aos="fade-up" data-aos-delay="100" class="p-6 bg-indigo-50 rounded-xl shadow hover:shadow-lg transition">
            <h3 class="font-semibold mb-2 text-indigo-700">Smart DataTables</h3>
            <p class="text-gray-600">Search, filter and paginate employees by company & position.</p>
        </div>
        <div data-aos="fade-up" data-aos-delay="200" class="p-6 bg-indigo-50 rounded-xl shadow hover:shadow-lg transition">
            <h3 class="font-semibold mb-2 text-indigo-700">Dynamic Locations</h3>
            <p class="text-gray-600">Country → State → City dropdowns powered by Universal Tutorial API.</p>
        </div>
    </div>
</section>

<!-- Team Section -->
<section class="py-16 bg-indigo-50">
    <div class="container mx-auto text-center mb-12">
        <h2 class="text-3xl font-bold" data-aos="fade-up">Meet Our Team</h2>
        <p class="text-gray-600 max-w-xl mx-auto mt-2" data-aos="fade-up" data-aos-delay="100">
            Built with love by passionate developers.
        </p>
    </div>
    <div class="container mx-auto grid md:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-xl shadow text-center" data-aos="zoom-in">
            <img src="https://dummyimage.com/150x150/4f46e5/ffffff&text=SB" class="mx-auto rounded-full mb-4">
            <h3 class="font-bold">Savita Bhise</h3>
            <p class="text-gray-600 text-sm">Developer</p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow text-center" data-aos="zoom-in" data-aos-delay="100">
            <img src="https://dummyimage.com/150x150/4f46e5/ffffff&text=JD" class="mx-auto rounded-full mb-4">
            <h3 class="font-bold">John Doe</h3>
            <p class="text-gray-600 text-sm">Designer</p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow text-center" data-aos="zoom-in" data-aos-delay="200">
            <img src="https://dummyimage.com/150x150/4f46e5/ffffff&text=AD" class="mx-auto rounded-full mb-4">
            <h3 class="font-bold">Alex Dev</h3>
            <p class="text-gray-600 text-sm">Backend Engineer</p>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="py-16 bg-white">
    <div class="container mx-auto text-center mb-12">
        <h2 class="text-3xl font-bold" data-aos="fade-up">Contact Us</h2>
        <p class="text-gray-600 max-w-xl mx-auto mt-2" data-aos="fade-up" data-aos-delay="100">
            Have questions? Get in touch with us.
        </p>
    </div>
    <div class="container mx-auto max-w-xl">
        <form action="#" method="POST" class="bg-indigo-50 p-6 rounded-xl shadow space-y-4" data-aos="fade-up">
            <input type="text" placeholder="Your Name" class="w-full border rounded-lg px-3 py-2">
            <input type="email" placeholder="Your Email" class="w-full border rounded-lg px-3 py-2">
            <textarea placeholder="Your Message" class="w-full border rounded-lg px-3 py-2"></textarea>
            <button class="bg-indigo-600 text-white px-4 py-2 rounded-lg shadow hover:bg-indigo-700">Send</button>
        </form>
    </div>
</section>
@endsection
