@extends('layouts.app')

@section('title', $collection->title)

@section('content')

<section>
    {{-- Header --}}
    <header class="pt-12 pb-10 text-center">
        <h1 class="text-4xl font-bold sm:text-5xl">Collection Detail</h1>
        <nav class="mt-4 flex items-center justify-center gap-3 text-base" aria-label="Breadcrumb">
            <a href="{{ url('/') }}" class="text-[#1b2a47] hover:underline">Home</a>
            <span class="text-xs">&gt;</span>
            <a href="{{ url('/collection') }}" class="text-[#1b2a47] hover:underline">Collection</a>
            <span class="text-xs">&gt;</span>
            <span class="text-[#8a94a8]">{{ $collection->title }}</span>
        </nav>
    </header>

    <div class="max-w-6xl mx-auto px-5 pb-16">
        <div class="flex flex-col md:flex-row gap-8">

            {{-- Foto --}}
            <div class="md:w-5/17">
                <img src="{{ asset('images/' . $collection->image) }}"
                     alt="{{ $collection->title }}"
                     class="w-full h-full min-h-[300px] max-h-[480px] object-cover rounded-lg shadow-md">
            </div>

            {{-- Detail --}}
            <div class="md:w-1/2">
                <div class="bg-white rounded-lg shadow-md p-6">

                    <h2 class="text-2xl font-semibold text-slate-800">{{ $collection->title }}</h2>
                    <p class="mt-1 text-sm text-slate-500">
                        By <span class="font-semibold text-slate-700">{{ $collection->creator }}</span>
                    </p>

                    @if ($collection->description)
                        <div class="mt-6">
                            <small class="block text-slate-400">Deskripsi</small>
                            <p class="text-slate-700">{{ $collection->description }}</p>
                        </div>
                    @endif

                    <div class="flex justify-between mt-6 text-sm">
                        <div>
                            <p class="text-slate-400">Collection</p>
                            <p class="font-bold text-slate-800">{{ $collection->collection }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-slate-400">Current bid</p>
                            <p class="font-bold text-slate-800">{{ $collection->price_eth }} ETH</p>
                        </div>
                    </div>

                    <div class="flex gap-3 mt-8">
                        <a href="{{ url('/collection') }}"
                           class="px-4 py-2 text-sm font-semibold text-slate-800 border border-slate-300 rounded hover:bg-slate-100">
                            &larr; Kembali
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

@endsection