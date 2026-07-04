<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model CvEducation: merepresentasikan riwayat pendidikan.
 * Primary key: cp. Foreign key: cv_profile_cp.
 */
class CvEducation extends Model
{
    use HasFactory;

    protected $table = 'cv_educations';
    protected $primaryKey = 'cp';

    protected $fillable = [
        'cv_profile_cp',
        'institution',
        'degree',
        'field_of_study',
        'start_year',
        'end_year',
        'description',
    ];

    /**
     * Riwayat pendidikan ini dimiliki oleh satu CV profile.
     */
    public function cvProfile()
    {
        return $this->belongsTo(CvProfile::class, 'cv_profile_cp', 'cp');
    }
}
