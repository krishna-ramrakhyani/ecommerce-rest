<?php

namespace App\Transformers\Transformer;

use App\Models\Category;
use League\Fractal\TransformerAbstract;

class CategoryTransformer extends TransformerAbstract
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
    public function transform(Category $category)
    {
        return [
            'identifier' => (int)$category->id,
            'title' => $category->name,
            'details' => $category->description,
            'creationDate' => $category->created_at,
            'lastChange' => $category->updated_at,
            'deletionDate' => $category->deleted_at ?? null,
        ];
    }
    public static function attributeMapper(string $key)
    {
        $attribute = [
            'identifier' => 'id',
            'title' => 'name',
            'details' => 'description',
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
            'creationDate' => ['requiresTransformation'=>false],
            'lastChange' => ['requiresTransformation'=>false],
            'deletionDate' => ['requiresTransformation'=>false],
        ];

        return $transformation[$key]['requiresTransformation'];
    }
}
