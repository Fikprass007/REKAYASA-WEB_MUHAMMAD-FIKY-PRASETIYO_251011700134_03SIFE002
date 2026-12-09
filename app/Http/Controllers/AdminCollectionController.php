<?php

namespace App\Http\Controllers;

use App\Http\Requests\CollectionRequest;
use App\Models\Collection;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

class AdminCollectionController extends Controller
{
    public function index(): View
    {
        $collections = Collection::latest()->get();

        return view('admin.collections.index', compact('collections'));
    }

    public function create(): View
    {
        $categories = Collection::query()->distinct()->pluck('collection');

        return view('admin.collections.create', compact('categories'));
    }

    public function store(CollectionRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['image'] = $this->storeImage($request);

        Collection::create($data);

        return redirect()->route('admin.collections.index')->with('success', 'Koleksi berhasil dibuat.');
    }

    public function edit(Collection $collection): View
    {
        $categories = Collection::query()->distinct()->pluck('collection');

        return view('admin.collections.edit', compact('collection', 'categories'));
    }

    public function update(CollectionRequest $request, Collection $collection): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $this->deleteImage($collection->image);
            $data['image'] = $this->storeImage($request);
        } else {
            unset($data['image']);
        }

        $collection->update($data);

        return redirect()->route('admin.collections.index')->with('success', 'Koleksi berhasil diubah.');
    }

    public function destroy(Collection $collection): RedirectResponse
    {
        $this->deleteImage($collection->image);
        $collection->delete();

        return redirect()->route('admin.collections.index')->with('success', 'Koleksi berhasil dihapus.');
    }

    public function cetakPdf(): Response
    {
        $collections = Collection::latest()->get();

        $pdf = Pdf::loadView('admin.collections.pdf', compact('collections'));

        return $pdf->stream('collections.pdf');
    }

    private function storeImage(CollectionRequest $request): string
    {
        $file = $request->file('image');
        $imageName = time().'_'.Str::random(8).'.'.$file->getClientOriginalExtension();
        $file->move(public_path('images'), $imageName);

        return $imageName;
    }

    private function deleteImage(?string $image): void
    {
        if ($image && file_exists(public_path('images/'.$image))) {
            unlink(public_path('images/'.$image));
        }
    }
}
