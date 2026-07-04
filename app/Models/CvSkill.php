<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model CvSkill: merepresentasikan daftar keahlian pengguna.
 * Primary key: cp. Foreign key: cv_profile_cp.
 */
class CvSkill extends Model
{
    use HasFactory;

    protected $table = 'cv_skills';
    protected $primaryKey = 'cp';

    protected $fillable = [
        'cv_profile_cp',
        'skill_name',
        'level',
    ];

    /**
     * Nilai level yang valid.
     */
    const LEVELS = ['Beginner', 'Intermediate', 'Advanced', 'Expert'];

    /**
     * Skill ini dimiliki oleh satu CV profile.
     */
    public function cvProfile()
    {
        return $this->belongsTo(CvProfile::class, 'cv_profile_cp', 'cp');
    }

    /**
     * Helper: kembalikan persentase level untuk progress bar di preview.
     */
    public function getLevelPercentageAttribute(): int
    {
        return match ($this->level) {
            'Beginner'     => 25,
            'Intermediate' => 50,
            'Advanced'     => 75,
            'Expert'       => 100,
            default        => 50,
        };
    }
}
