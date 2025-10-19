<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class PersonPhoto extends Model
{
    use HasFactory, HasUuids;
    protected $table = 'person_photos';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'person_id', 'url'
    ];

    public function person(): BelongsTo
    {
        return $this->belongsTo(Person::class);
    }
}
