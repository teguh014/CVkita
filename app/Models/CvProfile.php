<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model CvProfile: merepresentasikan data utama CV pengguna.
 * Primary key: cp (sesuai aturan penamaan project).
 */
class CvProfile extends Model
{
    use HasFactory;

    /**
     * Tabel yang digunakan oleh model ini.
     */
    protected $table = 'cv_profiles';

    /**
     * Primary key model (cp menggantikan pk).
     */
    protected $primaryKey = 'cp';

    /**
     * Kolom yang boleh diisi secara massal (mass assignment).
     */
    protected $fillable = [
        'user_cp',
        'full_name',
        'job_title',
        'email',
        'phone',
        'website',
        'linkedin',
        'address',
        'photo',
        'summary',
        'theme_color',
        'is_public',
        'username',
    ];

    // ===== RELASI =====

    /**
     * CV profile dimiliki oleh satu user.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_cp');
    }

    /**
     * Satu CV profile memiliki banyak riwayat pendidikan.
     */
    public function educations()
    {
        return $this->hasMany(CvEducation::class, 'cv_profile_cp', 'cp');
    }

    /**
     * Satu CV profile memiliki banyak riwayat pengalaman kerja.
     */
    public function experiences()
    {
        return $this->hasMany(CvExperience::class, 'cv_profile_cp', 'cp');
    }

    /**
     * Satu CV profile memiliki banyak skill.
     */
    public function skills()
    {
        return $this->hasMany(CvSkill::class, 'cv_profile_cp', 'cp');
    }

    /**
     * Satu CV profile memiliki banyak proyek.
     */
    public function projects()
    {
        return $this->hasMany(CvProject::class, 'cv_profile_cp', 'cp');
    }

    /**
     * Satu CV profile memiliki banyak sertifikasi.
     */
    public function certifications()
    {
        return $this->hasMany(CvCertification::class, 'cv_profile_cp', 'cp');
    }

    /**
     * Satu CV profile memiliki banyak bahasa.
     */
    public function languages()
    {
        return $this->hasMany(CvLanguage::class, 'cv_profile_cp', 'cp');
    }
}
