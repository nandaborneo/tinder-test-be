<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Person extends Model
{
    use HasFactory, HasUuids;
    protected $table = 'persons';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'name', 'age', 'location', 'like_count', 'notified'
    ];

    /**
     * Photos relation
     */
    public function photos(): HasMany
    {
        return $this->hasMany(PersonPhoto::class);
    }
}
