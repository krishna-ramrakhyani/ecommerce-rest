<?php

namespace App\Transformers\Transformer;

use App\Models\User;
use League\Fractal\TransformerAbstract;

class UserTransformer extends TransformerAbstract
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
    public function transform(User $user)
    {
        return [
            'identifier' => (int)$user->id,
            'name' => (string)$user->name,
            'email' => (string)$user->email,
            'isVerified' => (bool)$user->isVerified(),
            'isAdmin' => (bool)$user->isAdmin(),
            'creationDate' => $user->created_at,
            'lastChange' => $user->updated_at,
            'deletedDate' => isset($user->deleted_at) ? (string)$user->deleted_at : null,
        ];
    }
    public static function attributeMapper(string $key)
    {
        $attribute = [
            'identifier' => 'id',
            'name' => 'name',
            'email' => 'email',
            'isVerified' => 'verified',
            'isAdmin' => 'admin',
            'creationDate' => 'created_at',
            'lastChange' => 'updated_at',
            'deletionDate' => 'deleted_at',
        ];

        return $attribute[$key];
    }
    public static function reverseTransform(string $key)
    {
        $transformation = [
            'id' => ['false'],
            'name' => ['false'],
            'email' => ['false'],
            'verified' => ['true'=>User::VERIFIED_USER, 'false'=>User::UNVERIFIED_USER],
            'admin' => ['true'=>0, 'false'=>1],
            'created_at' => ['false'],
            'updated_at' => ['false'],
            'deleted_at' => ['false'],
        ];
        $array = $transformation[$key];
        return $array;
    }

    public static function isReverseTransformationAllowed($array, $value): bool{
        if(array_key_exists($value, $array)){
            return true;
        }
        return false;
    }
}
