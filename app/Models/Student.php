<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'state_id',
        'district_id',
        'state',
        'district',
        'photo',
    ];

    public function stateMaster(): BelongsTo
    {
        return $this->belongsTo(State::class, 'state_id');
    }

    public function districtMaster(): BelongsTo
    {
        return $this->belongsTo(District::class, 'district_id');
    }
}
