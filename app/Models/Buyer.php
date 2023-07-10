<?php

namespace App\Models;

use App\Models\Scopes\BuyerScope;
use App\Traits\TransformerPathProvider;
use App\Transformers\Transformer\BuyerTransformer;
use App\Transformers\Transformer\UserTransformer;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buyer extends User
{
    use HasFactory, TransformerPathProvider;
    protected $table = 'users';

    private $transformer = UserTransformer::class;

    protected static function boot()
    {
        parent::boot();
        static::addGlobalScope(new BuyerScope());
    }
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function getTransformerPath(): string
    {
        return $this->transformer;
    }
}
