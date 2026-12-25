<?php

namespace App\Models\Concerns;

use App\Models\Company;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;
use LogicException;

trait BelongsToCompany
{
    protected static function bootBelongsToCompany(): void
    {
        static::addGlobalScope('company', function (Builder $query): void {
            $companyId = Auth::user()?->company_id;

            $column = $query->getModel()->qualifyColumn('company_id');

            if ($companyId === null) {
                $query->whereRaw('1 = 0');

                return;
            }

            $query->where($column, $companyId);
        });

        static::creating(function ($model): void {
            $companyId = Auth::user()?->company_id;

            if ($companyId === null && ! $model->company_id) {
                throw new LogicException('A company must be set before creating this record.');
            }

            if ($companyId !== null && $model->company_id && (int) $model->company_id !== (int) $companyId) {
                throw new LogicException('Records cannot be created for another company.');
            }

            $model->company_id ??= $companyId;
        });
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
