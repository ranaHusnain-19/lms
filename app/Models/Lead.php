<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    protected $guarded = [];

    public function realtor()
    {
        return $this->belongsTo(User::class, 'realtor_id');
    }

    /**
     * Get all reports for this lead
     */
    public function reports()
    {
        return $this->hasMany(Report::class);
    }
}
