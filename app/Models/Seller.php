<?php

namespace App\Models;

use App\Interfaces\TransformerPathProvider;
use App\Models\Scopes\SellerScope;
use App\Transformers\Transformer\SellerTransformer;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Seller extends User implements TransformerPathProvider
{
    use HasFactory;

    protected $table = 'users';

    private $transformer = SellerTransformer::class;

    protected static function boot()
    {
        parent::boot();
        static::addGlobalScope(new SellerScope());
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function getTransformerPath(): string
    {
        return $this->transformer;
    }
}
