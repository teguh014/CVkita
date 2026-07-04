<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CvCertification extends Model
{
    use HasFactory;

    protected $table = 'cv_certifications';
    protected $primaryKey = 'cp';

    protected $fillable = [
        'cv_profile_cp',
        'name',
        'issuer',
        'year',
    ];

    public function cvProfile()
    {
        return $this->belongsTo(CvProfile::class, 'cv_profile_cp', 'cp');
    }
}
