<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class UserDislike extends Model
{
    use HasUuids;
    protected $table = 'user_dislikes';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'user_id', 'person_id'
    ];

    public function person(): BelongsTo
    {
        return $this->belongsTo(Person::class);
    }
}
