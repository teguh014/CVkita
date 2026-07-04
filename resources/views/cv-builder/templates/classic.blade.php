<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>CV - {{ $cvProfile->full_name }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Serif', serif; font-size: 11.5px; color: #1a1a2e; line-height: 1.55; }
        .page { padding: 36px 42px; }

        /* HEADER */
        .header { text-align: center; margin-bottom: 18px; padding-bottom: 14px; border-bottom: 2.5px solid #1a1a2e; }
        .name { font-size: 24px; font-weight: bold; letter-spacing: 2px; text-transform: uppercase; color: #1a1a2e; }
        .job-title { font-size: 12px; color: #555; margin-top: 4px; letter-spacing: 1px; text-transform: uppercase; }
        .contact-row { margin-top: 8px; font-size: 10px; color: #444; }
        .contact-row span { margin: 0 5px; }
        .divider { display: inline-block; color: #999; }
        
        .accent { color: {{ $cvProfile->theme_color ?? '#1a1a2e' }}; }
        .border-accent { border-bottom: 2px solid {{ $cvProfile->theme_color ?? '#1a1a2e' }}; }

        /* SECTIONS */
        .section { margin-bottom: 20px; }
        .section-title { text-transform: uppercase; font-weight: bold; font-size: 14pt; margin-bottom: 10px; padding-bottom: 5px; }

        /* EDU & EXP */
        .item { margin-bottom: 15px; page-break-inside: avoid; }
        .item-header { display: flex; justify-content: space-between; align-items: baseline; }
        .item-title { font-size: 11.5px; font-weight: bold; color: #1a1a2e; }
        .item-date { font-size: 10px; color: #666; font-style: italic; }
        .item-desc { font-size: 10px; color: #444; margin-top: 3px; text-align: justify; }
    </style>
</head>
<body>
<div class="page">

    {{-- HEADER --}}
    <div class="header">
        @if(isset($photoBase64) && $photoBase64)
            <img src="{{ $photoBase64 }}" style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover; border: 2px solid #1a1a2e; margin-bottom: 12px;">
        @endif
        <div class="name">{{ $cvProfile->full_name }}</div>
        @if($cvProfile->job_title)
        <div class="job-title">{{ $cvProfile->job_title }}</div>
        @endif
        <div class="contact-row">
            @if($cvProfile->email)<span>{{ $cvProfile->email }}</span><span class="divider">|</span>@endif
            @if($cvProfile->phone)<span>{{ $cvProfile->phone }}</span><span class="divider">|</span>@endif
            @if($cvProfile->address)<span>{{ $cvProfile->address }}</span>@endif
            @if($cvProfile->website)<span class="divider">|</span><span>{{ $cvProfile->website }}</span>@endif
            @if($cvProfile->linkedin)<span class="divider">|</span><span>{{ $cvProfile->linkedin }}</span>@endif
        </div>
    </div>

    {{-- SUMMARY --}}
    @if($cvProfile->summary)
    <div class="section">
        <div class="section-title border-accent accent">Profil</div>
        <p style="text-align: justify; font-size: 10.5pt;">{{ $cvProfile->summary }}</p>
    </div>
    @endif

    {{-- EDUCATION --}}
    @if($cvProfile->educations->count() > 0)
    <div class="section">
        <div class="section-title border-accent accent">Pendidikan</div>
        @foreach($cvProfile->educations as $edu)
        <div class="item">
            <div style="float: left; width: 80%;">
                <div style="font-weight: bold; font-size: 12pt;">{{ $edu->institution }}</div>
                <div style="font-style: italic;">{{ $edu->degree }} {{ $edu->field_of_study ? ', '.$edu->field_of_study : '' }}</div>
            </div>
            <div style="float: right; width: 20%; text-align: right; color: #666;">
                {{ $edu->start_year }} - {{ $edu->end_year ?? 'Sekarang' }}
            </div>
            <div style="clear: both;"></div>
        </div>
        @endforeach
    </div>
    @endif

    {{-- EXPERIENCE --}}
    @if($cvProfile->experiences->count() > 0)
    <div class="section">
        <div class="section-title border-accent accent">Pengalaman Kerja</div>
        @foreach($cvProfile->experiences as $exp)
        <div class="item">
            <div style="float: left; width: 75%;">
                <div style="font-weight: bold; font-size: 12pt;">{{ $exp->position }}</div>
                <div class="accent" style="font-weight: bold;">{{ $exp->company }}</div>
            </div>
            <div style="float: right; width: 25%; text-align: right; color: #666; font-size: 10pt;">
                {{ $exp->start_date ? \Carbon\Carbon::parse($exp->start_date)->format('M Y') : '' }}
                {{ $exp->is_current ? '– Sekarang' : ($exp->end_date ? '– '.\Carbon\Carbon::parse($exp->end_date)->format('M Y') : '') }}
            </div>
            <div style="clear: both;"></div>
            @if($exp->description)
            <div class="item-desc" style="margin-top: 8px;">{{ $exp->description }}</div>
            @endif
        </div>
        @endforeach
    </div>
    @endif

    {{-- PROJECTS --}}
    @if($cvProfile->projects->count() > 0)
    <div class="section">
        <div class="section-title border-accent accent">Proyek</div>
        @foreach($cvProfile->projects as $proj)
        <div class="item">
            <div style="font-weight: bold; font-size: 12pt;">{{ $proj->project_name }}</div>
            @if($proj->url)
            <div style="font-size: 10pt;"><a href="{{ $proj->url }}" style="color: #666;">{{ $proj->url }}</a></div>
            @endif
            @if($proj->description)
            <div style="margin-top: 4px; text-align: justify; font-size: 10.5pt;">{{ $proj->description }}</div>
            @endif
        </div>
        @endforeach
    </div>
    @endif
    
    {{-- CERTIFICATIONS --}}
    @if($cvProfile->certifications->count() > 0)
    <div class="section">
        <div class="section-title border-accent accent">Sertifikasi</div>
        @foreach($cvProfile->certifications as $cert)
        <div class="item" style="margin-bottom: 5px;">
            <span style="font-weight: bold;">{{ $cert->name }}</span> - {{ $cert->issuer }} {{ $cert->year ? '(' . $cert->year . ')' : '' }}
        </div>
        @endforeach
    </div>
    @endif

    {{-- SKILLS & LANGUAGES --}}
    <div style="width: 100%; clear: both;">
        @if($cvProfile->skills->count() > 0)
        <div style="float: left; width: 50%;">
            <div class="section">
                <div class="section-title border-accent accent">Keahlian</div>
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach($cvProfile->skills as $skill)
                    <li style="margin-bottom: 4px;"><strong>{{ $skill->skill_name }}</strong> ({{ $skill->level }})</li>
                    @endforeach
                </ul>
            </div>
        </div>
        @endif
        
        @if($cvProfile->languages->count() > 0)
        <div style="float: left; width: 50%;">
            <div class="section">
                <div class="section-title border-accent accent">Bahasa</div>
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach($cvProfile->languages as $lang)
                    <li style="margin-bottom: 4px;"><strong>{{ $lang->language }}</strong> ({{ $lang->level }})</li>
                    @endforeach
                </ul>
            </div>
        </div>
        @endif
        <div style="clear: both;"></div>
    </div>

</div>
</body>
</html>
