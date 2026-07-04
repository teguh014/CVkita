<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>CV {{ $cvProfile->full_name }}</title>
    <style>
        @page { margin: 0; }
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 11px; color: #333; line-height: 1.5; margin: 0; padding: 0; }
        
        /* Layout: 2 kolom (Sidebar kiri, Konten kanan) */
        .cv-container { width: 100%; display: table; }
        
        .sidebar { 
            display: table-cell; 
            width: 32%; 
            background: {{ $cvProfile->theme_color ?? '#2d3561' }}; 
            color: #fff; 
            padding: 30px 20px; 
            vertical-align: top; 
        }
        
        .main-content { 
            display: table-cell; 
            width: 68%; 
            background: #fff; 
            padding: 40px 35px; 
            vertical-align: top; 
        }
        
        /* HEADER (Name & Job) */
        .name { font-size: 26px; font-weight: bold; color: {{ $cvProfile->theme_color ?? '#2d3561' }}; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 5px; line-height: 1.1; }
        .job-title { font-size: 14px; font-weight: 600; color: #777; margin-bottom: 25px; text-transform: uppercase; letter-spacing: 2px; }
        
        /* SECTIONS */
        .section { margin-bottom: 25px; }
        .section-title { 
            font-size: 14px; font-weight: bold; text-transform: uppercase; letter-spacing: 1.5px; 
            margin-bottom: 12px; position: relative;
        }
        
        /* Sidebar Titles */
        .sidebar .section-title { color: #fff; border-bottom: 1px solid rgba(255,255,255,0.3); padding-bottom: 5px; }
        
        /* Main Titles */
        .main-content .section-title { color: {{ $cvProfile->theme_color ?? '#2d3561' }}; }
        .main-content .section-title::after { 
            content: ''; position: absolute; left: 0; bottom: -5px; width: 40px; height: 3px; background: {{ $cvProfile->theme_color ?? '#5c6bc0' }}; 
        }
        
        /* ITEMS */
        .item { margin-bottom: 15px; page-break-inside: avoid; }
        .item-title { font-size: 12px; font-weight: bold; color: #222; }
        .item-sub { font-size: 11px; font-weight: bold; color: {{ $cvProfile->theme_color ?? '#5c6bc0' }}; }
        .item-date { font-size: 10px; color: #888; font-style: italic; margin-bottom: 4px; }
        .item-desc { font-size: 10.5px; color: #444; text-align: justify; margin-top: 3px; }
        
        /* SIDEBAR INFO */
        .info-row { margin-bottom: 10px; font-size: 10px; }
        .info-label { font-size: 9px; font-weight: bold; text-transform: uppercase; color: rgba(255,255,255,0.6); margin-bottom: 2px; }
        .info-val { color: #fff; }
        
        .summary { text-align: justify; font-size: 10.5px; }
        
        /* SKILLS (Sidebar) */
        .skill-item { margin-bottom: 8px; font-size: 10px; font-weight: bold; display: flex; justify-content: space-between; }
        .skill-level { font-weight: normal; color: rgba(255,255,255,0.8); }
    </style>
</head>
<body>
<div class="cv-container">

    {{-- SIDEBAR KIRI --}}
    <div class="sidebar">
        
        @if(isset($photoBase64) && $photoBase64)
            <div style="text-align: center; margin-bottom: 30px;">
                <img src="{{ $photoBase64 }}" style="width: 140px; height: 140px; border-radius: 50%; border: 4px solid rgba(255,255,255,0.2); object-fit: cover;">
            </div>
        @endif
        
        <div class="section">
            <div class="section-title">Kontak</div>
            @if($cvProfile->email)
            <div class="info-row">
                <div class="info-label">Email</div>
                <div class="info-val">{{ $cvProfile->email }}</div>
            </div>
            @endif
            @if($cvProfile->phone)
            <div class="info-row">
                <div class="info-label">Telepon</div>
                <div class="info-val">{{ $cvProfile->phone }}</div>
            </div>
            @endif
            @if($cvProfile->address)
            <div class="info-row">
                <div class="info-label">Alamat</div>
                <div class="info-val">{{ $cvProfile->address }}</div>
            </div>
            @endif
            @if($cvProfile->website)
            <div class="info-row">
                <div class="info-label">Website</div>
                <div class="info-val">{{ $cvProfile->website }}</div>
            </div>
            @endif
            @if($cvProfile->linkedin)
            <div class="info-row">
                <div class="info-label">LinkedIn</div>
                <div class="info-val">{{ $cvProfile->linkedin }}</div>
            </div>
            @endif
        </div>
        
        @if($cvProfile->skills->count() > 0)
        <div class="section">
            <div class="section-title">Keahlian</div>
            @foreach($cvProfile->skills as $skill)
            <div class="skill-item">
                <span>{{ $skill->skill_name }}</span>
                <span class="skill-level">{{ $skill->level }}</span>
            </div>
            @endforeach
        </div>
        @endif
        
        @if($cvProfile->languages->count() > 0)
        <div class="section">
            <div class="section-title">Bahasa</div>
            @foreach($cvProfile->languages as $lang)
            <div class="skill-item">
                <span>{{ $lang->language }}</span>
                <span class="skill-level">{{ $lang->level }}</span>
            </div>
            @endforeach
        </div>
        @endif
        
    </div>

    {{-- KONTEN KANAN --}}
    <div class="main-content">
        
        <div style="margin-bottom: 30px;">
            <div class="name">{{ $cvProfile->full_name }}</div>
            <div class="job-title">{{ $cvProfile->job_title }}</div>
        </div>
        
        @if($cvProfile->summary)
        <div class="section">
            <div class="section-title" style="margin-bottom: 15px;">Profil Pribadi</div>
            <p class="summary">{{ $cvProfile->summary }}</p>
        </div>
        @endif
        
        @if($cvProfile->experiences->count() > 0)
        <div class="section">
            <div class="section-title" style="margin-bottom: 20px;">Pengalaman Kerja</div>
            @foreach($cvProfile->experiences as $exp)
            <div class="item">
                <div class="item-title">{{ $exp->position }}</div>
                <div class="item-sub">{{ $exp->company }}</div>
                <div class="item-date">
                    {{ $exp->start_date ? \Carbon\Carbon::parse($exp->start_date)->format('M Y') : '' }}
                    {{ $exp->is_current ? '– Sekarang' : ($exp->end_date ? '– '.\Carbon\Carbon::parse($exp->end_date)->format('M Y') : '') }}
                </div>
                @if($exp->description)
                <div class="item-desc">{{ $exp->description }}</div>
                @endif
            </div>
            @endforeach
        </div>
        @endif
        
        @if($cvProfile->educations->count() > 0)
        <div class="section">
            <div class="section-title" style="margin-bottom: 20px;">Pendidikan</div>
            @foreach($cvProfile->educations as $edu)
            <div class="item">
                <div class="item-title">{{ $edu->institution }}</div>
                <div class="item-sub">{{ $edu->degree }} {{ $edu->field_of_study ? ', '.$edu->field_of_study : '' }}</div>
                <div class="item-date">{{ $edu->start_year }} – {{ $edu->end_year ?? 'Sekarang' }}</div>
            </div>
            @endforeach
        </div>
        @endif

        @if($cvProfile->projects->count() > 0)
        <div class="section">
            <div class="section-title" style="margin-bottom: 20px;">Proyek / Portofolio</div>
            @foreach($cvProfile->projects as $proj)
            <div class="item">
                <div class="item-title">{{ $proj->project_name }}</div>
                @if($proj->url)
                <div class="item-date" style="color: {{ $cvProfile->theme_color ?? '#5c6bc0' }}; font-style: normal;"><a href="{{ $proj->url }}" style="color: inherit; text-decoration: none;">{{ $proj->url }}</a></div>
                @endif
                @if($proj->description)
                <div class="item-desc">{{ $proj->description }}</div>
                @endif
            </div>
            @endforeach
        </div>
        @endif
        
        @if($cvProfile->certifications->count() > 0)
        <div class="section">
            <div class="section-title" style="margin-bottom: 20px;">Sertifikasi</div>
            @foreach($cvProfile->certifications as $cert)
            <div class="item" style="margin-bottom: 8px;">
                <span class="item-title">{{ $cert->name }}</span> - <span style="font-size: 11px;">{{ $cert->issuer }}</span> 
                <span class="item-date" style="display:inline; margin-left: 5px;">{{ $cert->year ? '('.$cert->year.')' : '' }}</span>
            </div>
            @endforeach
        </div>
        @endif
        
    </div>

</div>
</body>
</html>
