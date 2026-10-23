@extends('layouts.app')

@section('title','collection')

@section('content')

<section>
    <!--bagian collection atas-->
  <header class="pt-12 pb-10 text-center">
    <h1 class="text-4xl font-bold sm:text-5xl">Look For our Collection</h1>
    <nav class="mt-4 flex items-center justify-center gap-3 text-base" aria-label="Breadcrumb">
      <a href="{{ url('/') }}" class="text-[#1b2a47] hover:underline">Home</a>
      <span style="font-size: 12px;">></span>
      <span class="text-[#8a94a8]">Collection</span>
    </nav>
  </header>

{{-- Daftar bisnis --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-20 px-100 pb-10">
    @forelse ($collections as $collection)
        <div class="flex flex-col bg-white rounded-lg shadow-md overflow-hidden">

            {{-- Foto --}}
            <img src="{{ asset('images/' . $collection->image) }}"
                 alt="{{ $collection->title }}"
                 class="w-full h-full object-cover">

            <div class="flex flex-col flex-1 p-4">

                {{-- Judul + creator --}}
                <h5 class="text-base font-semibold text-slate-800">
                    {{ $collection->title }}
                </h5>
                <p class="mt-1 text-xs text-slate-500">
                    By <span class="font-semibold text-slate-700">{{ $collection->creator }}</span>
                </p>

                {{-- Price & Current bid --}}
                <div class="flex justify-between mt-4 text-sm">
                    <div>
                        <p class="text-slate-400">Collection</p>
                        <p class="font-bold text-slate-800">{{ $collection->collection }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-slate-400">Current bid</p>
                        <p class="font-bold text-slate-800">{{ $collection->price_eth }} ETH</p>
                    </div>
                </div>

                {{-- Tombol (mt-auto supaya selalu rata di bawah) --}}
                <a href="{{ route('collection.show', $collection->id) }}"
                   class="mt-4 mt-auto self-start px-4 py-2 text-sm font-semibold text-white bg-slate-800 rounded hover:bg-slate-900">
                    See More
                </a>

            </div>
        </div>
    @empty
        <p class="col-span-full text-center text-gray-500">Belum ada data bisnis.</p>
    @endforelse
</div>

    {{-- Pagination (tidak menggunakan bootstrap) --}}
    <div class="flex justify-center mt-10 pb-10">
        {{ $collections->links() }}
    </div>

</section>

@endsection