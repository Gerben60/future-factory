<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Robot extends Model
{
    use HasFactory;

    /**
     * De attributen die mass assignable zijn.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'specialization',
    ];

    /**
     * Defineer de relatie met planningen (komt later).
     */
    public function planningItems()
    {
        return $this->hasMany(Planning::class);
    }
}
