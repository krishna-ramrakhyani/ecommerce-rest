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
    public static function isReverseTransformationAllowed(string $key)
    {
        $transformation = [
            'identifier' => ['requiresTransformation'=>false],
            'name' => ['requiresTransformation'=>false],
            'email' => ['requiresTransformation'=>false],
            'isVerified' => ['requiresTransformation'=>true],
            'isAdmin' => ['requiresTransformation'=>true],
            'creationDate' => ['requiresTransformation'=>false],
            'lastChange' => ['requiresTransformation'=>false],
            'deletionDate' => ['requiresTransformation'=>false],
        ];

        return $transformation[$key]['requiresTransformation'];
    }

    public static function reverseTransform($method, $arguments, $status){
        if($status){
            if(method_exists(UserTransformer::class, $method)){
                return call_user_func_array(array(UserTransformer::class, $method), [$arguments]);
            }
        }
    }

    private static function isVerified($value)
    {
        if($value == 'true'){
            dd('here');
            return User::VERIFIED_USER;
        }
        else if($value == 'false'){
            return User::UNVERIFIED_USER;
        }
    }

    private static function isAdmin($value)
    {

        if($value == 'true'){
            return User::ADMIN_USER;
        }
        else if($value == 'false'){
            return User::REGULAR_USER;
        }
    }
}
