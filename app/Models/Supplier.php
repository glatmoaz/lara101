<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Supplier extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'jantina_id',
        'company_name',
        'email',
        'phone',
        'state',
    ];

    public function jantina(): BelongsTo
    {
        return $this->belongsTo(Jantina::class);
    }
}
