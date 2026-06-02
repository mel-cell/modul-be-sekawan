<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Services\CacheService;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    private const CACHE_KEY_ALL = "categories_all";
    private const CACHE_TTL = 3600;

    public function index()
    {
        try {
            $categories = CacheService::remember(self::CACHE_KEY_ALL, self::CACHE_TTL, function () {
                return Category::with("products")->get();
            });
            return response()->json([
                "status" => true,
                "message" => "Categories fetched successfully",
                "data" => $categories
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                "status" => false,
                "message" => $th->getMessage(),
                "data" => null
            ], 500);
        }
    }

    public function show($category_id)
    {
        try {
            $category = CacheService::remember("categories_show_{$category_id}", self::CACHE_TTL, function () use ($category_id) {
                return Category::with("products")->find($category_id);
            });
            if (!$category) {
                return response()->json([
                    "status" => false,
                    "message" => "Category not found",
                    "data" => null
                ], 404);
            }
            return response()->json([
                "status" => true,
                "message" => "Category fetched successfully",
                "data" => $category
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                "status" => false,
                "message" => $th->getMessage(),
                "data" => null
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                "category_name" => "required|string|max:100",
            ]);
            $validated["category_id"] = (string) Str::uuid();

            $category = Category::create($validated);

            CacheService::forget(self::CACHE_KEY_ALL);

            return response()->json([
                "status" => true,
                "message" => "Category created successfully",
                "data" => $category
            ], 201);
        } catch (\Throwable $th) {
            return response()->json([
                "status" => false,
                "message" => $th->getMessage(),
                "data" => null
            ], 400);
        }
    }

    public function update(Request $request, $category_id)
    {
        try {
            $category = Category::find($category_id);
            if (!$category) {
                return response()->json([
                    "status" => false,
                    "message" => "Category not found",
                    "data" => null
                ], 404);
            }

            $validated = $request->validate([
                "category_name" => "required|string|max:100",
            ]);
            $category->update($validated);

            CacheService::forget(self::CACHE_KEY_ALL);
            CacheService::forget("categories_show_{$category_id}");

            return response()->json([
                "status" => true,
                "message" => "Category updated successfully",
                "data" => $category
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                "status" => false,
                "message" => $th->getMessage(),
                "data" => null
            ], 400);
        }
    }

    public function destroy($category_id)
    {
        try {
            $category = Category::find($category_id);
            if (!$category) {
                return response()->json([
                    "status" => false,
                    "message" => "Category not found",
                    "data" => null
                ], 404);
            }
            $category->delete();

            CacheService::forget(self::CACHE_KEY_ALL);
            CacheService::forget("categories_show_{$category_id}");

            return response()->json([
                "status" => true,
                "message" => "Category deleted successfully",
                "data" => $category
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                "status" => false,
                "message" => $th->getMessage(),
                "data" => null
            ], 500);
        }
    }
}
