@extends('layouts.app')

@section('title','Contact')

@section('content')

<section>
<!--sedang digimanakan-->
    <!--bagian conitact us atas-->
  <header class="pt-12 pb-10 text-center">
    <h1 class="text-4xl font-bold sm:text-5xl">Connect with us</h1>
    <nav class="mt-4 flex items-center justify-center gap-3 text-base" aria-label="Breadcrumb">
      <a href="{{ url('/') }}" class="text-[#1b2a47] hover:underline">Home</a>
      <span style="font-size: 12px;">></span>
      <span class="text-[#8a94a8]">Contact</span>
    </nav>
  </header>

<!--ini info nya-->
  <div class="flex p-10 shadow-md">
        <div class="w-15 h-120 flex-1">
            <div class="w-full overflow-hidden rounded-xl">
        <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d14770.360984349667!2d106.69540694526874!3d-6.342080178708948!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69e5a6e26dc3cd%3A0xccd6344b8021119d!2sUniversitas%20Pamulang%20Kampus%202%20(UNPAM%20Viktor)!5e1!3m2!1sid!2sid!4v1792671221428!5m2!1sid!2sid"
    width="600"
    height="450"
    style="border:0;"
    allowfullscreen="" loading="lazy"
    referrerpolicy="strict-origin-when-cross-origin"></iframe>
            </div>
        </div>

        <div class="w-15 h-120 ml-4 flex-1 text-left">
            <h3 class="mb-5 text-xl">MEVTAZ NFC MARKETPLACE</h3>
            <div class="bg-white rounded-lg shadow-md p-6">
                <p class="mb-5">
                    Universitas Pamulang Kampus 2
                    Jl. Raya Puspitek
                </p>
                <p class="mb-5">
                    Jl. Puspitek, Buaran,
                    Kec. Pamulang,
                    Kota Tangerang Selatan,
                    Banten 15310
                </p>

                <p class="mb-5">
                    Hotline Technical Services: 0852 1927 7209
                </p>

                <p class="mb-5">
                    For More Information You could visit us at:
                    <a href="{{ url('/https://unpam.ac.id/') }}"
                        class="inline-block px-4 py-2 text-white bg-blue-600 rounded hover:bg-blue-700">
                        Here
                    </a>
                </p>
            </div>
        </div>
    </div>
</section>

@endsection