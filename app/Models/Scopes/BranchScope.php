<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

/**
 * BranchScope — Global Scope for branch-level data isolation.
 *
 * Resolution priority:
 *  1. Service container 'branch' binding → set by ResolveBranch middleware (guest routes)
 *  2. Session 'admin_active_branch_id'   → set by SetAdminBranchContext middleware (admin routes)
 *  3. No branch context                  → no filter applied (hotel-wide view)
 *
 * @see \App\Http\Middleware\ResolveBranch
 * @see \App\Http\Middleware\SetAdminBranchContext
 */
class BranchScope implements Scope
{
    /**
     * Apply the scope to a given Eloquent query builder.
     */
    public function apply(Builder $builder, Model $model): void
    {
        $table = $model->getTable();

        // Priority 1: Guest route context (ResolveBranch middleware injects this)
        if (app()->bound('branch')) {
            $builder->where("{$table}.branch_id", app('branch')->id);
            return;
        }

        // Priority 2: Admin route context (SetAdminBranchContext middleware sets this)
        if (session()->has('admin_active_branch_id')) {
            $builder->where("{$table}.branch_id", session('admin_active_branch_id'));
            return;
        }

        // Priority 3: No branch context — no filter (hotel-level view is correct here)
    }
}
