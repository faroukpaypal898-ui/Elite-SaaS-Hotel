<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait Searchable
{
    /**
     * Scope a query to search multiple columns.
     * 
     * @param Builder $query
     * @param string|null $term
     * @return Builder
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (empty($term)) {
            return $query;
        }

        // Use the $searchable property defined in the model
        $searchable = property_exists($this, 'searchable') ? $this->searchable : [];

        if (empty($searchable)) {
            return $query;
        }

        return $query->where(function (Builder $query) use ($term, $searchable) {
            foreach ($searchable as $column) {
                // Support for relationship searching (e.g. 'user.name')
                if (str_contains($column, '.')) {
                    [$relation, $relColumn] = explode('.', $column);
                    $query->orWhereHas($relation, function (Builder $q) use ($relColumn, $term) {
                        $q->where($relColumn, 'LIKE', "%{$term}%");
                    });
                } else {
                    $query->orWhere($column, 'LIKE', "%{$term}%");
                }
            }
        });
    }
}
