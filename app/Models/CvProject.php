<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CvProject extends Model
{
    use HasFactory;

    protected $table = 'cv_projects';
    protected $primaryKey = 'cp';

    protected $fillable = [
        'cv_profile_cp',
        'project_name',
        'description',
        'url',
    ];

    public function cvProfile()
    {
        return $this->belongsTo(CvProfile::class, 'cv_profile_cp', 'cp');
    }
}
