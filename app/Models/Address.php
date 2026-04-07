<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    use HasFactory;
    public $timestamps = false;
    protected $fillable = [
        'line1',
        'line2',
        'state',
        'city',
        'user_id',
        'type'
    ];

    public function users()
    {
        return $this->belongsTo(User::class);
    }
}
