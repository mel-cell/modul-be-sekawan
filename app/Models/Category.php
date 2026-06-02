<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use HasFactory;
    protected $table = "categories";
    protected $primaryKey = "category_id";
    protected $keyType = "string";
    public $incrementing = false;
    protected $fillable = [
        "category_id",
        "category_name",
    ];

    public function products()
    {
        return $this->hasMany(ProductModel::class, "category_id", "category_id");
    }
}
