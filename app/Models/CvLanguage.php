<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CvLanguage extends Model
{
    use HasFactory;

    protected $table = 'cv_languages';
    protected $primaryKey = 'cp';

    protected $fillable = [
        'cv_profile_cp',
        'language',
        'level',
    ];

    public function cvProfile()
    {
        return $this->belongsTo(CvProfile::class, 'cv_profile_cp', 'cp');
    }
}
