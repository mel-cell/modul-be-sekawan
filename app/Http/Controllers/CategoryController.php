<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        try {
            $categories = Category::with("products")->get();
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
            $category = Category::with("products")->find($category_id);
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
