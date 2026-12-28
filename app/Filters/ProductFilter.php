<?php

namespace App\Filters;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Foundation\Http\FormRequest;

class ProductFilter
{
    /**
     * @template TBuilder of Builder|Relation
     * @param TBuilder $builder
     * @return TBuilder
     */
    public function apply(Builder|Relation $builder, FormRequest $formRequest): Builder|Relation
    {
        if ($formRequest->filled('fromPrice')) {
            $builder->where('price', '>=', $formRequest->fromPrice);
        }
        if ($formRequest->filled('toPrice')) {
            $builder->where('price', '<=', $formRequest->toPrice);
        }
        if ($formRequest->filled('type')) {
            $builder->where('type', $formRequest->type);
        }
        if ($formRequest->filled('search')) {
            $builder->where(function (Builder $query) use ($formRequest) {
                $query->whereLike('name', "%{$formRequest->search}%")
                    ->orWhereLike('description', "%{$formRequest->search}%");
            });
        }

        return $builder;
    }
}
