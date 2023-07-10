<?php

namespace App\Transformers\Transformer;

use App\Models\Product;
use League\Fractal\TransformerAbstract;

class ProductTransformer extends TransformerAbstract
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
    public function transform(Product $product)
    {
        return [
            'identifier' => (int)$product->id,
            'title' => $product->name,
            'details' => $product->description,
            'stock' => (int)$product->quantity,
            'status' => $product->status,
            'picture' => url("img/{$product->image}"),
            'seller' => $product->seller_id,
            'creationDate' => $product->created_at,
            'lastChange' => $product->updated_at,
            'deletionDate' => $product->deleted_at ?? null,
        ];
    }
    public static function attributeMapper(string $key)
    {
        $attribute = [
            'identifier' => 'id',
            'title' => 'name',
            'details' => 'description',
            'stock' => 'quantity',
            'status' => 'status',
            'picture' => 'image',
            'seller' => 'seller_id',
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
            'title' => ['requiresTransformation'=>false],
            'details' => ['requiresTransformation'=>false],
            'stock' => ['requiresTransformation'=>false],
            'status' => ['requiresTransformation'=>false],
            'picture' => ['requiresTransformation'=>false],
            'seller' => ['requiresTransformation'=>false],
            'creationDate' => ['requiresTransformation'=>false],
            'lastChange' => ['requiresTransformation'=>false],
            'deletionDate' => ['requiresTransformation'=>false],
        ];

        return $transformation[$key]['requiresTransformation'];
    }
}
