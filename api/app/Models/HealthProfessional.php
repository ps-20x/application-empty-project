<?php

namespace App\Models;

use Database\Factories\HealthProfessionalFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HealthProfessional extends Model
{
    /** @use HasFactory<HealthProfessionalFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
    ];

    /**
     * Get the appointments for the health professional.
     */
    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }
}
