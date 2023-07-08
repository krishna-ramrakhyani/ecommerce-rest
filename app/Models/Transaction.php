<?php

namespace App\Models;

use App\Interfaces\TransformerPathProvider;
use App\Transformers\Transformer\TransactionTransformer;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transaction extends Model implements TransformerPathProvider
{
    use HasFactory, SoftDeletes;

    private $transformer = TransactionTransformer::class;

    protected $fillable = [
        'product_id',
        'buyer_id',
        'quantity'
    ];
    public function buyer()
    {
        return $this->belongsTo(Buyer::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function getTransformerPath(): string
    {
        return $this->transformer;
    }
}
