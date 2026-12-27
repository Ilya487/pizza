<?php

namespace App\Filters;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Foundation\Http\FormRequest;

class OrderFilter
{
    public function __construct() {}

    /**
     * @template TBuilder of Builder|Relation
     * @param TBuilder $builder
     * @return TBuilder
     */
    public function apply(Builder|Relation $builder, FormRequest $formRequest): Builder|Relation
    {
        if ($formRequest->filled('fromPrice')) {
            $builder->where('total_amount', '>=', $formRequest->fromPrice);
        }
        if ($formRequest->filled('toPrice')) {
            $builder->where('total_amount', '<=', $formRequest->toPrice);
        }
        if ($formRequest->filled('startDate')) {
            $builder->where('created_at', '>=', $formRequest->startDate . ' 00:00:00');
        }
        if ($formRequest->filled('endDate')) {
            $builder->where('created_at', '<=', $formRequest->endDate . ' 23:59:59');
        }
        if ($formRequest->filled('status')) {
            $builder->where('status', $formRequest->status);
        }

        return $builder;
    }
}
