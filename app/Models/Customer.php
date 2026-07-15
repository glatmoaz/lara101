<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Customer extends Model
{

    use HasFactory;
    protected $fillable = [
        'name',
        'gender_id',
        'email',
        'phone',
    ];

    public function gender(): BelongsTo
    {
        return $this->belongsTo(Gender::class);
    }

}
