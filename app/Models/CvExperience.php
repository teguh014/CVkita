<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model CvExperience: merepresentasikan riwayat pengalaman kerja.
 * Primary key: cp. Foreign key: cv_profile_cp.
 */
class CvExperience extends Model
{
    use HasFactory;

    protected $table = 'cv_experiences';
    protected $primaryKey = 'cp';

    protected $fillable = [
        'cv_profile_cp',
        'company',
        'position',
        'start_date',
        'end_date',
        'is_current',
        'description',
    ];

    /**
     * Cast kolom ke tipe data yang sesuai.
     */
    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
        'is_current' => 'boolean',
    ];

    /**
     * Pengalaman kerja ini dimiliki oleh satu CV profile.
     */
    public function cvProfile()
    {
        return $this->belongsTo(CvProfile::class, 'cv_profile_cp', 'cp');
    }
}
