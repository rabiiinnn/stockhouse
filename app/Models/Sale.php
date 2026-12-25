<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCompany;
use Database\Factories\SaleFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['company_id', 'customer_id', 'user_id', 'invoice_number', 'status', 'subtotal_minor', 'total_minor', 'sold_at'])]
class Sale extends Model
{
    use BelongsToCompany;

    /** @use HasFactory<SaleFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return ['sold_at' => 'datetime'];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }
}
