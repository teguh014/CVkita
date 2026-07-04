<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>CV - {{ $cvProfile->full_name }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 12px; color: #1e293b; line-height: 1.5; }
        .container { padding: 30px 35px; max-width: 800px; margin: 0 auto; }
        .header { border-bottom: 3px solid #4338ca; padding-bottom: 14px; margin-bottom: 16px; text-align: center; }
        .name { font-size: 22px; font-weight: bold; color: #4338ca; }
        .job-title { font-size: 13px; color: #64748b; margin-top: 3px; }
        .contact-row { margin-top: 8px; font-size: 10px; color: #475569; }
        .contact-row span { margin: 0 6px; }
        .section { margin-bottom: 14px; }
        .section-title { font-size: 11px; font-weight: bold; color: #4338ca; text-transform: uppercase; letter-spacing: 1px; border-bottom: 1.5px solid #4338ca; padding-bottom: 3px; margin-bottom: 8px; }
        .summary { font-size: 11px; color: #475569; }
        .edu-item, .exp-item { margin-bottom: 8px; }
        .row-between { display: flex; justify-content: space-between; align-items: flex-start; }
        .bold { font-weight: bold; font-size: 11px; }
        .sub { font-size: 10px; color: #64748b; }
        .accent { color: #4338ca; font-size: 10px; font-weight: 600; }
        .desc { font-size: 10px; color: #475569; margin-top: 2px; }
        .skills-grid { display: flex; flex-wrap: wrap; gap: 6px; }
        .skill-tag { background: #ede9fe; color: #4338ca; padding: 2px 8px; border-radius: 10px; font-size: 10px; font-weight: 500; }
        .skill-level { color: #64748b; font-size: 9px; margin-left: 2px; }
    </style>
</head>
<body>
<div class="container">

    {{-- HEADER --}}
    <div class="header">
        <div class="name">{{ $cvProfile->full_name }}</div>
        @if($cvProfile->job_title)
        <div class="job-title">{{ $cvProfile->job_title }}</div>
        @endif
        <div class="contact-row">
            @if($cvProfile->email)<span>✉ {{ $cvProfile->email }}</span>@endif
            @if($cvProfile->phone)<span>📞 {{ $cvProfile->phone }}</span>@endif
            @if($cvProfile->address)<span>📍 {{ $cvProfile->address }}</span>@endif
            @if($cvProfile->website)<span>🌐 {{ $cvProfile->website }}</span>@endif
            @if($cvProfile->linkedin)<span>💼 {{ $cvProfile->linkedin }}</span>@endif
        </div>
    </div>

    {{-- RINGKASAN --}}
    @if($cvProfile->summary)
    <div class="section">
        <div class="section-title">Profil</div>
        <p class="summary">{{ $cvProfile->summary }}</p>
    </div>
    @endif

    {{-- PENDIDIKAN --}}
    @if($cvProfile->educations->count() > 0)
    <div class="section">
        <div class="section-title">Pendidikan</div>
        @foreach($cvProfile->educations as $edu)
        <div class="edu-item">
            <div class="row-between">
                <span class="bold">{{ $edu->institution }}</span>
                <span class="sub">{{ $edu->start_year }}{{ $edu->end_year ? ' – '.$edu->end_year : '' }}</span>
            </div>
            <div class="sub">{{ $edu->degree }}{{ $edu->field_of_study ? ', '.$edu->field_of_study : '' }}</div>
        </div>
        @endforeach
    </div>
    @endif

    {{-- PENGALAMAN --}}
    @if($cvProfile->experiences->count() > 0)
    <div class="section">
        <div class="section-title">Pengalaman Kerja</div>
        @foreach($cvProfile->experiences as $exp)
        <div class="exp-item">
            <div class="row-between">
                <span class="bold">{{ $exp->position }}</span>
                <span class="sub">
                    {{ $exp->start_date ? \Carbon\Carbon::parse($exp->start_date)->format('M Y') : '' }}
                    {{ $exp->is_current ? '– Sekarang' : ($exp->end_date ? '– '.\Carbon\Carbon::parse($exp->end_date)->format('M Y') : '') }}
                </span>
            </div>
            <div class="accent">{{ $exp->company }}</div>
            @if($exp->description)
            <div class="desc">{{ $exp->description }}</div>
            @endif
        </div>
        @endforeach
    </div>
    @endif

    {{-- KEAHLIAN --}}
    @if($cvProfile->skills->count() > 0)
    <div class="section">
        <div class="section-title">Keahlian</div>
        <div class="skills-grid">
            @foreach($cvProfile->skills as $skill)
            <span class="skill-tag">{{ $skill->skill_name }}<span class="skill-level">({{ $skill->level }})</span></span>
            @endforeach
        </div>
    </div>
    @endif

</div>
</body>
</html>
