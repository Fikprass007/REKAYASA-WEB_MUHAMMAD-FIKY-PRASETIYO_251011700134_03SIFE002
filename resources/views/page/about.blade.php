@extends('layouts.app')

@section('title','About')

@section('content')

<section id="about us">
    <div class="flex p-10 shadow-md">
        <div class="w-15 h-120 flex-1">
            <div>
                <h1 class="ext-4xl font-bold sm:text-4xl leading-tight text-navy">
                    About The MevTaz
                </h1>

                <p class="mt-6 text-lg leading-8 text-muted">
                    EnftyMart was founded with a very simple mission - to make Enfties accessible to everyone
                </p>

                <p class="mt-6 text-lg leading-8 text-muted">
                    In 2017 the world witnessed the birth of CryptoKitties. For the first time,
                    the world experienced a decentralized application built on blockchains
                    but targetted towards a mainstream audience.
                </p>

                <p class="mt-6 text-lg leading-8 text-muted">
                    And Today, we’re proud to remain the largest general marketplace for user who owned digital items,
                    supporting multiple blockchains,
                    with the broadest set of categories
                </p>
            </div>
        </div>

    <div class="w-5 h-50 ml-4 flex-1 text-left">
        <img class="rounded-xl w-100 shadow-md overflow-hidden" src="/images/about1.jpg" />
    </div>
    
            <div class="w-15 h-120 flex-1">
            <div>
                <h1 class="ext-4xl font-bold sm:text-3xl leading-tight text-navy">
                    Interested in joining us?
                </h1>

                <p class="mt-6 text-lg leading-8 text-muted">
                    Hop aboard and get the information
                </p>

                <button class="mt-4 px-5 py-2.5 bg-slate-800 hover:bg-slate-700
                text-white text-sm font-semibold rounded-lg transition">
                <a href="{{ url('/contact') }}">See The information</a>
                </button>
            </div>


</section>

<section id="Partners">
    <div class="shadow-md">
        <div class="section-header text-center p-2">
            <p class="text-4xl sm:text-3xl font-bold leading-tight text-navy">Our Partners</p>
            <p class="mt-6 text-lg leading-8 text-muted">
                Who are just as passionate about this space as we are
            </p>
        </div>
    <div class="flex justify-evenly m-3">
        <div class="flex items-center p-4">
            <a href="http://cryptoforest.eu/">
                <img src="{{ asset('images/brand1.png') }}" alt="Logo 1" class="w-30 h-10">
            </a>
        </div>

        <div class="flex items-center p-5">
            <a href="https://www.bitcoin.com/id/">
                <img src="{{ asset('images/brand2.png') }}" alt="Logo 2" class="w-35 h-10">
            </a>
        </div>

        <div class="flex items-center p-4">
            <a href="https://icomarketingagency.com/">
                <img src="{{ asset('images/brand3.png') }}" alt="Logo 3" class="w-35 h-10">
            </a>
        </div>

        <div class="flex items-center p-4">
            <a href="https://www.bitexchange.com.ng/">
                <img src="{{ asset('images/brand4.png') }}" alt="Logo 3" class="w-35 h-10">
            </a>
        </div>
    </div>

</section>

@endsection