<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductModel;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        try {
            $products = ProductModel::getAllProducts();
            return response()->json([
                "status" => true,
                "message" => "Products fetched successfully",
                "data" => $products
            ], 200);
        } catch (\Throwable $th) {
            if ($th->getCode() == 404) {
                return response()->json([
                    "status" => false,
                    "message" => $th->getMessage(),
                    "data" => null
                ], 404);
            }
            return response()->json([
                "status" => false,
                "message" => $th->getMessage(),
                "data" => null
            ], 500);
        }
    }

    public function show($product_id)
    {
        try {
            $product = ProductModel::getProductById($product_id);
            if (!$product) {
                return response()->json([
                    "status" => false,
                    "message" => "Product not found",
                    "data" => null
                ], 404);
            }
            return response()->json([
                "status" => true,
                "message" => "Product fetched successfully",
                "data" => $product
            ], 200);
        } catch (\Throwable $th) {
            if ($th->getCode() == 404) {
                return response()->json([
                    "status" => false,
                    "message" => $th->getMessage(),
                    "data" => null
                ], 404);
            }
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
                "product_name" => "required|string|max:100",
                "product_stock" => "required|integer",
                "product_price" => "required|integer",
                "category_id" => "nullable|string|exists:categories,category_id",
            ]);

            $validated["product_id"] = (string) Str::uuid();
            $product = ProductModel::create($validated);

            return response()->json([
                "status" => true,
                "message" => "Product created successfully",
                "data" => $product->load("category")
            ], 201);
        } catch (\Throwable $th) {
            if ($th->getCode() == 400) {
                return response()->json([
                    "status" => false,
                    "message" => $th->getMessage(),
                    "data" => null
                ], 400);
            }
            return response()->json([
                "status" => false,
                "message" => $th->getMessage(),
                "data" => null
            ], 500);
        }
    }

    public function update(Request $request, $product_id)
    {
        try {
            $validated = $request->validate([
                "product_name" => "sometimes|string|max:100",
                "product_stock" => "sometimes|integer",
                "product_price" => "sometimes|integer",
                "category_id" => "nullable|string|exists:categories,category_id",
            ]);

            $product = ProductModel::find($product_id);
            if (!$product) {
                return response()->json([
                    "status" => false,
                    "message" => "Product not found",
                    "data" => null
                ], 404);
            }

            $product->update($validated);
            $product->load("category");

            return response()->json([
                "status" => true,
                "message" => "Product updated successfully",
                "data" => $product
            ], 200);
        } catch (\Throwable $th) {
            if ($th->getCode() == 404) {
                return response()->json([
                    "status" => false,
                    "message" => $th->getMessage(),
                    "data" => null
                ], 404);
            }
            return response()->json([
                "status" => false,
                "message" => $th->getMessage(),
                "data" => null
            ], 500);
        }
    }

    public function destroy($product_id)
    {
        try {
            $product = ProductModel::find($product_id);
            if (!$product) {
                return response()->json([
                    "status" => false,
                    "message" => "Product not found",
                    "data" => null
                ], 404);
            }

            $product->delete();

            return response()->json([
                "status" => true,
                "message" => "Product deleted successfully",
                "data" => $product
            ], 200);
        } catch (\Throwable $th) {
            if ($th->getCode() == 404) {
                return response()->json([
                    "status" => false,
                    "message" => $th->getMessage(),
                    "data" => null
                ], 404);
            }
            return response()->json([
                "status" => false,
                "message" => $th->getMessage(),
                "data" => null
            ], 500);
        }
    }
}
