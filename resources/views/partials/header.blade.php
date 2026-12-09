@vite('resources/css/app.css')
<div class= "border-y-1 border-grey-500" >
    <nav class="flex justify-between item-center px-6 py-3" >
        <a href="{{ url('/') }}">
            <img src="{{ asset('images/mevhigh.png') }}" alt="Logo" class="w-30 h-20 object-fill">
        </a>
        <div class="flex gap-5 m-5">
            <a class="font-semibold text-sky-700 hover:text-blue-600" href="{{ url('/') }}">Home</a>
            <a class="font-semibold text-sky-700 hover:text-blue-600" href="{{ url('/about') }}">About Us</a>
            <a class="font-semibold text-sky-700 hover:text-blue-600" href="{{ url('/collection') }}">Collection</a>
            <a class="font-semibold text-sky-700 hover:text-blue-600" href="{{ url('/contact') }}">Contact Us</a>
            <a class="font-semibold text-sky-700 hover:text-blue-600" href="{{ route('admin.dashboard') }}">Admin</a>
        </div>
    </nav>
</div>