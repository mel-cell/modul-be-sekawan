<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProductModel extends Model
{
    use HasFactory;
    protected $table = "products";
    protected $primaryKey = "product_id";
    protected $keyType = "string";
    public $incrementing = false;
    protected $fillable = [
        "product_id",
        "product_name",
        "product_stock",
        "product_price",
        "category_id",
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, "category_id", "category_id");
    }

    public static function getAllProducts()
    {
        return self::with("category")->get();
    }

    public static function getProductById($id)
    {
        return self::with("category")->find($id);
    }

    public static function createProduct($data)
    {
        return self::create($data);
    }

    public static function updateProduct($id, $data)
    {
        $product = self::find($id);
        if ($product) {
            $product->update($data);
        }
        return $product;
    }

    public static function deleteProduct($id)
    {
        $product = self::find($id);
        if ($product) {
            $product->delete();
        }
        return $product;
    }
}
