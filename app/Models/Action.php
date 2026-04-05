<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Action extends Model
{
    /** @use HasFactory<\Database\Factories\ActionFactory> */
    use HasFactory;

    protected $primaryKey = 'id';

    protected $fillable = [
        'kat_id',
        'tev_nev',
        'allapot'
    ];

    protected $casts = [
        'allapot' => 'boolean',
    ];

    public function category(): BelongsTo{
        return $this->belongsTo(Category::class,'kat_id','id');
    }
}
