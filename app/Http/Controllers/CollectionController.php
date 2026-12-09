<?php

namespace App\Http\Controllers;

use App\Models\Collection;

class CollectionController extends Controller
{
    public function index()
    {
        $collections = Collection::latest()->paginate(6);

        return view('page.collection', compact('collections'));
    }

    public function show($id)
    {
        $collection = Collection::findOrFail($id);

        return view('page.collection-detail', compact('collection'));
    }
}
