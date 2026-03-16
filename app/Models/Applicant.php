<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;


class Applicant extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table = 'applicants';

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
