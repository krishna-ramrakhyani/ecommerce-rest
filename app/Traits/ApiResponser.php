<?php

namespace App\Traits;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

trait ApiResponser
{
    private function successResponse($data, $code)
    {
        return response()->json($data, $code);
    }
    public function errorResponse($message, $code)
    {
        return response()->json(['error' => $message, 'code'=>$code], $code);
    }
    public function showAll(Collection $collection, int $code = 200)
    {
        if($collection->isEmpty()){
            return $this->successResponse(['data' => $collection], $code);
        }
        $transformer = $collection->first()->getTransformerPath();
        $collection = $this->sort($collection, $transformer);
        $collection = $this->filter($collection, $transformer);
        $data = $this->transformData($collection, $transformer);
        return $this->successResponse($data, $code);
    }
    public function showOne(Model $model, int $code = 200)
    {
        if(empty($model->toArray())){
            return $this->successResponse(['data' => $model], $code);
        }
        $transformer = $model->getTransformerPath();
        $data = $this->transformData($model, $transformer);
        return $this->successResponse($data, $code);
    }
    public function showMessage(string $message, int $code = 200)
    {
        return response()->json(['data'=>$message], $code);
    }
    private function transformData($data, string $transformer): array
    {
        $transformedCollection = fractal($data, new $transformer);
        return $transformedCollection->toArray();
    }
    private function sort(Collection $collection, string $transformer)
    {
        $transformedAttribute = 'identifier';
        $orderByAttribute = 'asc';
        if (request()->has('sort_by')) {
            if(request()->has('order_by')){
                $orderByAttribute = request()->order_by;
            }
            $sortByAttribute = request()->sort_by;
            $transformedAttribute = $transformer::attributeMapper($sortByAttribute);
            if($orderByAttribute === 'desc'){
                $collection = $collection->sortByDesc($transformedAttribute);
            }else{
                $collection = $collection->sortBy($transformedAttribute);
            }

        }

        return $collection;
    }
    private function filter(Collection $collection, string $transformer)
    {
        foreach (request()->query() as $filteredBy => $value) {
            if ($this->isFilterableAttribute($filteredBy)) {
                $transformedAttribute = $transformer::attributeMapper($filteredBy);
                $isTransformationAllowed = $transformer::isReverseTransformationAllowed($filteredBy);
                if($isTransformationAllowed){
                    $originalValue = $transformer::reverseTransform($filteredBy, $value, $isTransformationAllowed);
                    $collection = $collection->where($transformedAttribute, $originalValue);
                }
                else if($filteredBy == 'name'){
                    $collection = $collection->filter(function(User $user) use($value){
                        if(str_contains($user->name, $value)){
                            return $user;
                        }
                    });
                }
                else{
                    $collection = $collection->where($transformedAttribute, $value);
                }
            }
        }
        return $collection;
    }
    private function isFilterableAttribute(string $attribute): bool
    {
        return ! in_array($attribute, ['sort_by', 'order_by']);
    }

}
