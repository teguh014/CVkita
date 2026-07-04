<?php

namespace App\Http\Controllers;

use App\Models\CvProfile;
use App\Models\CvEducation;
use App\Models\CvExperience;
use App\Models\CvSkill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

/**
 * CvBuilderController: mengatur semua logika untuk halaman pembuat CV.
 * Bertanggung jawab atas: tampilan form, simpan draft, dan ekspor PDF.
 */
class CvBuilderController extends Controller
{
    /**
     * Tampilkan halaman CV Builder (form + preview).
     * Jika user sudah punya draft, tampilkan data tersimpan.
     */
    public function index()
    {
        $user = Auth::user();

        // Ambil profil CV user beserta relasi pendidikan, pengalaman, skill, dan tambahan baru
        $cvProfile = CvProfile::with(['educations', 'experiences', 'skills', 'projects', 'certifications', 'languages'])
            ->where('user_cp', $user->id)
            ->first();

        return view('cv-builder.index', compact('cvProfile'));
    }

    /**
     * Simpan atau update draft CV ke database.
     * Menggunakan updateOrCreate agar tidak duplikat per user.
     */
    public function save(Request $request)
    {
        // Validasi input form
        $request->validate([
            'full_name'   => 'required|string|max:255',
            'job_title'   => 'nullable|string|max:255',
            'email'       => 'nullable|email|max:255',
            'phone'       => 'nullable|string|max:50',
            'website'     => 'nullable|string|max:255',
            'linkedin'    => 'nullable|string|max:255',
            'address'     => 'nullable|string|max:500',
            'summary'     => 'nullable|string',
            'photo'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'theme_color' => 'nullable|string|max:20',
            'is_public'   => 'nullable|boolean',
            'username'    => 'nullable|string|max:255|unique:cv_profiles,username,' . Auth::user()->cvProfile?->cp . ',cp',
            // Validasi array pendidikan
            'educations'               => 'nullable|array',
            'educations.*.institution' => 'nullable|string|max:255',
            'educations.*.degree'      => 'nullable|string|max:255',
            'educations.*.start_year'  => 'nullable|string|max:4',
            'educations.*.end_year'    => 'nullable|string|max:4',
            // Validasi array pengalaman
            'experiences'              => 'nullable|array',
            'experiences.*.company'    => 'nullable|string|max:255',
            'experiences.*.position'   => 'nullable|string|max:255',
            'experiences.*.start_date' => 'nullable|date',
            'experiences.*.end_date'   => 'nullable|date',
            // Validasi array skill
            'skills'              => 'nullable|array',
            'skills.*.skill_name' => 'nullable|string|max:255',
            'skills.*.level'      => 'nullable|in:Beginner,Intermediate,Advanced,Expert',
            // Validasi array proyek
            'projects'               => 'nullable|array',
            'projects.*.project_name'=> 'nullable|string|max:255',
            'projects.*.description' => 'nullable|string',
            'projects.*.url'         => 'nullable|url|max:255',
            // Validasi array sertifikasi
            'certifications'         => 'nullable|array',
            'certifications.*.name'  => 'nullable|string|max:255',
            'certifications.*.issuer'=> 'nullable|string|max:255',
            'certifications.*.year'  => 'nullable|string|max:4',
            // Validasi array bahasa
            'languages'              => 'nullable|array',
            'languages.*.language'   => 'nullable|string|max:255',
            'languages.*.level'      => 'nullable|string|max:255',
        ]);

        $userId = Auth::id();

        // Simpan/update profil utama CV (updateOrCreate berdasarkan user_cp)
        $cvProfile = CvProfile::updateOrCreate(
            ['user_cp' => $userId],
            [
                'full_name' => $request->full_name,
                'job_title' => $request->job_title,
                'email'     => $request->email,
                'phone'     => $request->phone,
                'website'   => $request->website,
                'linkedin'  => $request->linkedin,
                'address'   => $request->address,
                'summary'   => $request->summary,
                'theme_color' => $request->theme_color ?? '#4f46e5',
                'is_public'   => $request->has('is_public') ? 1 : 0,
                'username'    => $request->username,
            ]
        );

        if ($request->hasFile('photo')) {
            // Hapus foto lama jika ada
            if ($cvProfile->photo && \Illuminate\Support\Facades\Storage::disk('public')->exists($cvProfile->photo)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($cvProfile->photo);
            }
            $path = $request->file('photo')->store('cv_photos', 'public');
            $cvProfile->update(['photo' => $path]);
        }

        // Hapus data lama lalu simpan yang baru (replace strategy)
        $cvProfile->educations()->delete();
        if ($request->has('educations')) {
            foreach ($request->educations as $edu) {
                // Lewati baris kosong
                if (empty($edu['institution'])) continue;
                $cvProfile->educations()->create([
                    'cv_profile_cp'  => $cvProfile->cp,
                    'institution'    => $edu['institution'] ?? null,
                    'degree'         => $edu['degree'] ?? null,
                    'field_of_study' => $edu['field_of_study'] ?? null,
                    'start_year'     => $edu['start_year'] ?? null,
                    'end_year'       => $edu['end_year'] ?? null,
                    'description'    => $edu['description'] ?? null,
                ]);
            }
        }

        // Hapus pengalaman lama lalu simpan yang baru
        $cvProfile->experiences()->delete();
        if ($request->has('experiences')) {
            foreach ($request->experiences as $exp) {
                if (empty($exp['company'])) continue;
                $cvProfile->experiences()->create([
                    'cv_profile_cp' => $cvProfile->cp,
                    'company'       => $exp['company'] ?? null,
                    'position'      => $exp['position'] ?? null,
                    'start_date'    => $exp['start_date'] ?? null,
                    'end_date'      => isset($exp['is_current']) ? null : ($exp['end_date'] ?? null),
                    'is_current'    => isset($exp['is_current']) ? 1 : 0,
                    'description'   => $exp['description'] ?? null,
                ]);
            }
        }

        // Hapus skill lama lalu simpan yang baru
        $cvProfile->skills()->delete();
        if ($request->has('skills')) {
            foreach ($request->skills as $skill) {
                if (empty($skill['skill_name'])) continue;
                $cvProfile->skills()->create([
                    'cv_profile_cp' => $cvProfile->cp,
                    'skill_name'    => $skill['skill_name'] ?? null,
                    'level'         => $skill['level'] ?? 'Intermediate',
                ]);
            }
        }

        // Hapus project lama lalu simpan yang baru
        $cvProfile->projects()->delete();
        if ($request->has('projects')) {
            foreach ($request->projects as $project) {
                if (empty($project['project_name'])) continue;
                $cvProfile->projects()->create([
                    'cv_profile_cp' => $cvProfile->cp,
                    'project_name'  => $project['project_name'] ?? null,
                    'description'   => $project['description'] ?? null,
                    'url'           => $project['url'] ?? null,
                ]);
            }
        }

        // Hapus certification lama lalu simpan yang baru
        $cvProfile->certifications()->delete();
        if ($request->has('certifications')) {
            foreach ($request->certifications as $cert) {
                if (empty($cert['name'])) continue;
                $cvProfile->certifications()->create([
                    'cv_profile_cp' => $cvProfile->cp,
                    'name'          => $cert['name'] ?? null,
                    'issuer'        => $cert['issuer'] ?? null,
                    'year'          => $cert['year'] ?? null,
                ]);
            }
        }

        // Hapus language lama lalu simpan yang baru
        $cvProfile->languages()->delete();
        if ($request->has('languages')) {
            foreach ($request->languages as $lang) {
                if (empty($lang['language'])) continue;
                $cvProfile->languages()->create([
                    'cv_profile_cp' => $cvProfile->cp,
                    'language'      => $lang['language'] ?? null,
                    'level'         => $lang['level'] ?? null,
                ]);
            }
        }

        return redirect()->route('cv-builder.index')
            ->with('success', 'Draft CV berhasil disimpan!');
    }

    /**
     * Generate dan download CV sebagai file PDF menggunakan dompdf.
     * Template PDF terpisah dari template preview.
     */
    public function downloadPdf(Request $request)
    {
        $user = Auth::user();

        // Ambil profil CV dengan semua relasi
        $cvProfile = CvProfile::with(['educations', 'experiences', 'skills', 'projects', 'certifications', 'languages'])
            ->where('user_cp', $user->id)
            ->firstOrFail();

        // Pilih template berdasarkan parameter, default: classic
        $allowed   = ['classic', 'modern', 'minimal', 'ats'];
        $template  = in_array($request->query('template'), $allowed)
            ? $request->query('template')
            : 'classic';

        $viewName = 'cv-builder.templates.' . $template;

        // Convert photo to base64 for DOMPDF
        $photoBase64 = null;
        if ($cvProfile->photo && \Illuminate\Support\Facades\Storage::disk('public')->exists($cvProfile->photo)) {
            $path = \Illuminate\Support\Facades\Storage::disk('public')->path($cvProfile->photo);
            $type = pathinfo($path, PATHINFO_EXTENSION);
            $data = file_get_contents($path);
            $photoBase64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
        }

        // Orientasi: modern pakai landscape karena 2 kolom sidebar
        $orientation = ($template === 'modern') ? 'landscape' : 'portrait';

        $pdf = Pdf::loadView($viewName, compact('cvProfile', 'photoBase64'))
            ->setPaper('a4', $orientation);

        $filename = 'CV_' . str_replace(' ', '_', $cvProfile->full_name) . '_' . $template . '.pdf';

        return $pdf->download($filename);
    }
}
