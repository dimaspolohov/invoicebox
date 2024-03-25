<?php

namespace App\Http\Transformers;

abstract class Transformer
{
    public function item(
        object|array $item,
        callable|string|object $transformer,
    ): array
    {
        $transformer = new $transformer;
        return $transformer->transform($item);
    }

    public function collection(
        object $items,
        callable|string|object $transformer,
    ): object
    {
        $transformer = new $transformer;
        $items->transform(function ($item) use ($transformer)
        {
            return $transformer->transform($item);
        });
        return $items;
    }

    public function includeItem($item, string $field, callable|string|object $transformer)
    {
        return $this->item($item->{$field}, $transformer);
    }

    public function includeCollection($item, string $field,  callable|string|object $transformer)
    {
        return $this->collection($item->{$field}, $transformer);
    }
}