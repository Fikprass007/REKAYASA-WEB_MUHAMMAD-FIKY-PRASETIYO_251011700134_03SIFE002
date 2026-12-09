<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CollectionRequest;
use App\Models\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CollectionController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $collections = Collection::query()
            ->latest()
            ->paginate($request->integer('per_page', 15));

        return response()->json([
            'message' => 'Data koleksi berhasil dimuat.',
            'data' => $collections->items(),
            'meta' => [
                'current_page' => $collections->currentPage(),
                'last_page' => $collections->lastPage(),
                'per_page' => $collections->perPage(),
                'total' => $collections->total(),
            ],
        ]);
    }

    public function store(CollectionRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['image'] = $this->storeImage($request);

        $collection = Collection::create($data);

        return response()->json([
            'message' => 'Koleksi berhasil dibuat.',
            'data' => $collection,
        ], 201);
    }

    public function show(Collection $collection): JsonResponse
    {
        return response()->json([
            'message' => 'Data koleksi berhasil dimuat.',
            'data' => $collection,
        ]);
    }

    public function update(CollectionRequest $request, Collection $collection): JsonResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $this->deleteImage($collection->image);
            $data['image'] = $this->storeImage($request);
        } else {
            unset($data['image']);
        }

        $collection->update($data);

        return response()->json([
            'message' => 'Koleksi berhasil diubah.',
            'data' => $collection->fresh(),
        ]);
    }

    public function destroy(Collection $collection): JsonResponse
    {
        $this->deleteImage($collection->image);
        $collection->delete();

        return response()->json([
            'message' => 'Koleksi berhasil dihapus.',
        ]);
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
