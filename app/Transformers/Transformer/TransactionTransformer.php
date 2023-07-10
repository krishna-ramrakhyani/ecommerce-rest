<?php

namespace App\Transformers\Transformer;

use App\Models\Transaction;
use League\Fractal\TransformerAbstract;

class TransactionTransformer extends TransformerAbstract
{
    /**
     * List of resources to automatically include
     *
     * @var array
     */
    protected array $defaultIncludes = [
        //
    ];

    /**
     * List of resources possible to include
     *
     * @var array
     */
    protected array $availableIncludes = [
        //
    ];

    /**
     * A Fractal transformer.
     *
     * @return array
     */
    public function transform(Transaction $transaction)
    {
        return [
            'identifier' => (int)$transaction->id,
            'quantity' => (int)$transaction->quantity,
            'buyer' => (int)$transaction->buyer_id,
            'product' => (int)$transaction->product_id,
            'creationDate' => $transaction->created_at,
            'lastChangeDate' => $transaction->updated_at,
            'deletionDate' => $transaction->deleted_at ?? null,
        ];
    }
    public static function attributeMapper(string $key)
    {
        $attribute = [
            'identifier' => 'id',
            'quantity' => 'quantity',
            'buyer' => 'buyer_id',
            'product' => 'product_id',
            'creationDate' => 'created_at',
            'lastChange' => 'updated_at',
            'deletionDate' => 'deleted_at',
        ];

        return $attribute[$key];
    }
    public static function isReverseTransformationAllowed(string $key)
    {
        $transformation = [
            'identifier' => ['requiresTransformation'=>false],
            'quantity' => ['requiresTransformation'=>false],
            'buyer' => ['requiresTransformation'=>false],
            'product' => ['requiresTransformation'=>false],
            'creationDate' => ['requiresTransformation'=>false],
            'lastChange' => ['requiresTransformation'=>false],
            'deletionDate' => ['requiresTransformation'=>false],
        ];

        return $transformation[$key]['requiresTransformation'];
    }
}
