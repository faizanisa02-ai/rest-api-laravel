<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Models\Category;

class CategoryController extends BaseApiController
{
    public function index()
    {
        $categories = Category::latest()->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'List category',
            'data' => CategoryResource::collection($categories->items()),
            'meta' => [
                'current_page' => $categories->currentPage(),
                'last_page' => $categories->lastPage(),
                'per_page' => $categories->perPage(),
                'total' => $categories->total(),
            ],
        ]);
    }

    public function store(StoreCategoryRequest $request)
    {
        $category = Category::create($request->validated());

        return $this->sendResponse(
            new CategoryResource($category),
            'Category berhasil dibuat',
            201
        );
    }

    public function show(string $id)
    {
        $category = Category::find($id);

        if (! $category) {
            return $this->sendError('Category tidak ditemukan', null, 404);
        }

        return $this->sendResponse(
            new CategoryResource($category),
            'Detail category'
        );
    }

    public function update(UpdateCategoryRequest $request, string $id)
    {
        $category = Category::find($id);

        if (! $category) {
            return $this->sendError('Category tidak ditemukan', null, 404);
        }

        $category->update($request->validated());

        return $this->sendResponse(
            new CategoryResource($category),
            'Category berhasil diupdate'
        );
    }

    public function destroy(string $id)
    {
        $category = Category::find($id);

        if (! $category) {
            return $this->sendError('Category tidak ditemukan', null, 404);
        }

        $category->delete();

        return $this->sendResponse(null, 'Category berhasil dihapus');
    }
}