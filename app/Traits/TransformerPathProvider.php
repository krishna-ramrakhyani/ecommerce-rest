<?php

namespace App\Traits;

trait TransformerPathProvider
{
    public function getTransformerPath(): string
    {
        return $this->transformer;
    }
}
