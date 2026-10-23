@extends('layouts.app')

@section('title','home')

@section('content')

<section id="home">
    <div class="flex p-10 shadow-md">
        <div class="w-15 h-150 flex-1">
            <div>
                <h1 class="text-4xl sm:text-5xl font-bold leading-tight text-navy">
                    Discover many artworks by world class artists
                </h1>

                <p class="mt-6 text-lg leading-8 text-muted">
                    Mevtaz, a Global B2B SaaS, empowers you to launch your own
                    white-label NFT store or NFT Marketplace without any technical
                    knowledge
                </p>

                <p class="mt-6 text-lg leading-8 text-muted">
                    At Mevtaz, we're excited about a brand new type of digital good called a non-fungible token, or NFT.
                    NFTs have exciting new properties: they’re unique, provably scarce, tradeable, and usable across multiple applications.
                    Just like physical goods, you can do whatever you want with them! You could throw them in the trash, gift them to a friend a
                </p>

                <p class="mt-6 text-lg leading-8 text-muted">
                    A core part of our vision is that open protocols like Ethereum and interoperable
                    standards like ERC-721 and ERC-1155 will enable vibrant new economies.
                    We're building tools that allow consumers to trade their assets freely
                </p>

                <p class="mt-6 text-lg leading-8 text-muted">
                    We’re proud to be the first marketplace for NFTs.
                </p>

                <button class="mt-4 px-5 py-2.5 bg-slate-800 hover:bg-slate-700
                text-white text-sm font-semibold rounded-lg transition">
                <a href="{{ url('/collection') }}">Look Around</a>
                </button>
            </div>
        </div>

    <div class="w-5 h-50 ml-4 flex-1 text-left">
            <img class="w-190 bg-white rounded-xl shadow-md overflow-hidden " src="/images/mainabout.png" />
    </div>
</section>

<div class="">---</div>

<div class="flex justify-evenly m-1">

<section id="Exclisive">
    <div class="shadow-md">
        <div class="section-header text-center p-2">
            <p class="text-4xl sm:text-3xl font-bold leading-tight text-navy">Exclusive part of collection</p>
            <p class="mt-6 text-lg leading-8 text-muted">
                Who are just as passionate about this space as we are
            </p>
        </div>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-[30px]">    
    <a href="{{ url('/collection') }}">
        <div class="w-72 bg-white rounded-xl shadow-md overflow-hidden">
            <img class="bg-white w-full rounded-xl shadow-md overflow-hidden" src="/images/paint1.jpg" />
            <div class="p-4">
                <h3 class="text-base font-bold text-slate-800 truncate">
                    Mars at Dawn
                </h3>
                <p class="text-sm text-slate-500 font-semibold mt-1">
                    By <span class="text-slate-700">Aria Voss</span>
                </p>

                <div class="flex justify-between mt-4">
                    <div>
                        <p class="text-sm text-slate-500">Price</p>
                        <p class="font-bold text-slate-800">$7</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-slate-500">Current bid</p>
                        <p class="font-bold text-slate-800">0.85 ETH</p>
                    </div>
                </div>
            </div>
        </div>
    </a>

    <a href="{{ url('/collection') }}">
        <div class="w-72 bg-white rounded-xl shadow-md overflow-hidden">
            <img class="bg-white rounded-xl w-full shadow-md overflow-hidden" src="/images/mercury.jpg" />
            <div class="p-4">
                <h3 class="text-base font-bold text-slate-800 truncate">
                    Mercury Brightest Side
                </h3>
                <p class="text-sm text-slate-500 font-semibold mt-1">
                    By <span class="text-slate-700">Leo Marchetti</span>
                </p>

                <div class="flex justify-between mt-4">
                    <div>
                        <p class="text-sm text-slate-500">Price</p>
                        <p class="font-bold text-slate-800">$10</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-slate-500">Current bid</p>
                        <p class="font-bold text-slate-800">1.45 ETH</p>
                    </div>
                </div>
            </div>
        </div>
    </a>

    <a href="{{ url('/collection') }}">
        <div class="w-72 bg-white rounded-xl shadow-md overflow-hidden">
            <img class="bg-white rounded-xl w-full shadow-md overflow-hidden" src="/images/jupiter.jpg" />
            <div class="p-4">
                <h3 class="text-base font-bold text-slate-800 truncate">
                    Jupiter's Great Red Strom
                </h3>
                <p class="text-sm text-slate-500 font-semibold mt-1">
                    By <span class="text-slate-700">Mira Okafor</span>
                </p>

                <div class="flex justify-between mt-4">
                    <div>
                        <p class="text-sm text-slate-500">Price</p>
                        <p class="font-bold text-slate-800">$12</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-slate-500">Current bid</p>
                        <p class="font-bold text-slate-800">1.10 ETH</p>
                    </div>
                </div>
            </div>
        </div>
    </a>
    
    <a href="{{ url('/collection') }}">
        <div class="w-72 bg-white rounded-xl shadow-md overflow-hidden">
            <img class="bg-white rounded-xl w-full shadow-md overflow-hidden" src="/images/neptune.jpg" />
            <div class="p-4">
                <h3 class="text-base font-bold text-slate-800 truncate">
                    Neptune Blue Hour
                </h3>
                <p class="text-sm text-slate-500 font-semibold mt-1">
                    By <span class="text-slate-700">Kai Tanaka</span>
                </p>

                <div class="flex justify-between mt-4">
                    <div>
                        <p class="text-sm text-slate-500">Price</p>
                        <p class="font-bold text-slate-800">$5</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-slate-500">Current bid</p>
                        <p class="font-bold text-slate-800">0.62 ETH</p>
                    </div>
                </div>
            </div>
        </div>
    </a>   
</div>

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