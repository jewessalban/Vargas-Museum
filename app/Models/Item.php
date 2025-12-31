<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = [
        'title',
        'description',
        'creator_id',
        'exhibit_id',
    ];

    public function creator()
    {
        return $this->belongsTo(Creator::class);
    }

    public function exhibit()
    {
        return $this->belongsTo(Exhibit::class);
    }
}
