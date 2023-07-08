<?php

namespace App\Models;

use App\Interfaces\TransformerPathProvider;
use App\Models\Scopes\BuyerScope;
use App\Transformers\Transformer\BuyerTransformer;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buyer extends User implements TransformerPathProvider
{
    use HasFactory;
    protected $table = 'users';

    private $transformer = BuyerTransformer::class;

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
