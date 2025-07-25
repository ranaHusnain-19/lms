<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;
    protected $guarded = [];

    // Relationships
    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }

    public function realtor()
    {
        return $this->belongsTo(User::class, 'realtor_id');
    }
}
