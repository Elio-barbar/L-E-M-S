<?php

namespace App\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;

class PartyScope implements Scope
{
    /**
     * Apply the scope to a given Eloquent query builder.
     *
     * @param Builder $builder
     * @param Model   $model
     */
    public function apply(Builder $builder, Model $model)
    {
        // Help static analyzers recognize $model as an object of type Model
        /** @var Model $model */
        if (Auth::check() && Auth::user()->party_id) {
            $tableName = $model->getTable();
            
            // Special handling for voter_opinion table (polymorphic relationship)
            if ($tableName === 'voter_opinion') {
                $builder->where(function ($query) use ($tableName) {
                    $query->where($tableName . '.subject_type', 'Party')
                          ->where($tableName . '.subject_id', Auth::user()->party_id);
                });
            } else {
                // Default behavior for tables with party_id column
                $builder->where($tableName . '.party_id', Auth::user()->party_id);
            }
        }
    }
}
