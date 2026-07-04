<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>CV - {{ $cvProfile->full_name }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #1f2937; line-height: 1.6; background: #fff; }
        .page { padding: 32px 38px; }

        .accent { color: {{ $cvProfile->theme_color ?? '#064e3b' }}; }
        .bg-accent { background-color: {{ $cvProfile->theme_color ?? '#064e3b' }}; }
        .bg-accent-light { background-color: {{ $cvProfile->theme_color ?? '#064e3b' }}20; }
        
        .section-title { font-size: 13pt; font-weight: bold; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 12px; display: inline-block; padding-bottom: 4px; border-bottom: 2px solid {{ $cvProfile->theme_color ?? '#059669' }}; }
        .item { margin-bottom: 15px; page-break-inside: avoid; }
        
        .contact-info { width: 100%; font-size: 9.5pt; color: #374151; margin-bottom: 10px; }
        .contact-info td { padding-right: 15px; padding-bottom: 5px; }
        
        .summary { font-size: 10.5pt; color: #374151; line-height: 1.6; margin-bottom: 20px; }
    </style>
</head>
<body>
<div class="page">

    <div class="header">
        <h1 class="accent">{{ $cvProfile->full_name }}</h1>
        <div style="font-size: 14pt; margin-bottom: 10px; color: #4b5563;">{{ $cvProfile->job_title }}</div>
        
        <table class="contact-info">
            <tr>
                @if($cvProfile->email)
                <td><strong>Email:</strong> {{ $cvProfile->email }}</td>
                @endif
                @if($cvProfile->phone)
                <td><strong>Phone:</strong> {{ $cvProfile->phone }}</td>
                @endif
            </tr>
            <tr>
                @if($cvProfile->linkedin)
                <td><strong>LinkedIn:</strong> {{ $cvProfile->linkedin }}</td>
                @endif
                @if($cvProfile->website)
                <td><strong>Web:</strong> {{ $cvProfile->website }}</td>
                @endif
            </tr>
            <tr>
                @if($cvProfile->address)
                <td colspan="2"><strong>Address:</strong> {{ $cvProfile->address }}</td>
                @endif
            </tr>
        </table>
    </div>

    <div style="height: 3px; background-color: {{ $cvProfile->theme_color ?? '#059669' }}; margin-bottom: 20px;"></div>

    @if($cvProfile->summary)
    <div class="summary">{{ $cvProfile->summary }}</div>
    @endif

    <div class="two-col">
        @if($cvProfile->experiences->count() > 0)
        <div class="section">
            <div class="section-title accent">Pengalaman</div>
            @foreach($cvProfile->experiences as $exp)
            <div class="item">
                <div style="font-weight: bold; font-size: 11pt;">{{ $exp->position }} - {{ $exp->company }}</div>
                <div style="font-size: 9.5pt; color: #6b7280;">
                    {{ $exp->start_date ? \Carbon\Carbon::parse($exp->start_date)->format('M Y') : '' }}
                    {{ $exp->is_current ? '– Sekarang' : ($exp->end_date ? '– '.\Carbon\Carbon::parse($exp->end_date)->format('M Y') : '') }}
                </div>
                <div style="margin-top: 5px; font-size: 10pt; color: #374151;">{{ $exp->description }}</div>
            </div>
            @endforeach
        </div>
        @endif

        @if($cvProfile->educations->count() > 0)
        <div class="section">
            <div class="section-title accent">Pendidikan</div>
            @foreach($cvProfile->educations as $edu)
            <div class="item">
                <div style="float: left; width: 75%;">
                    <div style="font-weight: bold; font-size: 11pt;">{{ $edu->institution }}</div>
                    <div>{{ $edu->degree }} {{ $edu->field_of_study ? ', '.$edu->field_of_study : '' }}</div>
                </div>
                <div style="float: right; width: 25%; text-align: right; color: #6b7280; font-size: 9.5pt;">
                    {{ $edu->start_year }} - {{ $edu->end_year ?? 'Sekarang' }}
                </div>
                <div style="clear: both;"></div>
            </div>
            @endforeach
        </div>
        @endif
    </div>

    @if($cvProfile->projects->count() > 0)
    <div style="margin-bottom: 25px;">
        <div class="section-title accent">Projects</div>
        @foreach($cvProfile->projects as $proj)
        <div class="item">
            <div style="font-weight: bold; font-size: 11pt;">{{ $proj->project_name }}</div>
            @if($proj->url)
            <div style="font-size: 9.5pt;"><a href="{{ $proj->url }}" style="color: #666; text-decoration: none;">{{ $proj->url }}</a></div>
            @endif
            @if($proj->description)
            <div style="margin-top: 5px; text-align: justify; font-size: 10pt; color: #374151;">{{ $proj->description }}</div>
            @endif
        </div>
        @endforeach
    </div>
    @endif
    
    <div style="width: 100%; clear: both;">
        <div style="float: left; width: 50%; box-sizing: border-box; padding-right: 15px;">
            @if($cvProfile->skills->count() > 0)
            <div style="margin-bottom: 20px;">
                <div class="section-title accent">Skills</div>
                <div style="line-height: 1.8;">
                    @foreach($cvProfile->skills as $skill)
                    <span style="display: inline-block; background-color: {{ $cvProfile->theme_color ?? '#064e3b' }}20; padding: 2px 8px; border-radius: 4px; margin: 0 4px 4px 0; font-size: 9.5pt;">
                        <strong>{{ $skill->skill_name }}</strong> ({{ $skill->level }})
                    </span>
                    @endforeach
                </div>
            </div>
            @endif
            
            @if($cvProfile->languages->count() > 0)
            <div style="margin-bottom: 20px;">
                <div class="section-title accent">Languages</div>
                <ul style="margin: 0; padding-left: 20px; color: #374151;">
                    @foreach($cvProfile->languages as $lang)
                    <li><strong>{{ $lang->language }}</strong> - {{ $lang->level }}</li>
                    @endforeach
                </ul>
            </div>
            @endif
        </div>
        
        <div style="float: left; width: 50%; box-sizing: border-box;">
            @if($cvProfile->certifications->count() > 0)
            <div style="margin-bottom: 20px;">
                <div class="section-title accent">Certifications</div>
                @foreach($cvProfile->certifications as $cert)
                <div class="item" style="margin-bottom: 8px;">
                    <div style="font-weight: bold;">{{ $cert->name }}</div>
                    <div style="color: #6b7280; font-size: 9.5pt;">{{ $cert->issuer }} {{ $cert->year ? '(' . $cert->year . ')' : '' }}</div>
                </div>
                @endforeach
            </div>
            @endif
        </div>
        <div style="clear: both;"></div>
    </div>

</div>
</body>
</html>
