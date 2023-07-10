<?php

namespace App\Models;


use App\Models\Scopes\SellerScope;
use App\Traits\TransformerPathProvider;
use App\Transformers\Transformer\SellerTransformer;
use App\Transformers\Transformer\UserTransformer;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Seller extends User
{
    use HasFactory, TransformerPathProvider;

    protected $table = 'users';

    private $transformer = UserTransformer::class;

    protected static function boot()
    {
        parent::boot();
        static::addGlobalScope(new SellerScope());
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
