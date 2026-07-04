<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>CV {{ $cvProfile->full_name }}</title>
    <style>
        /* Reset and Base Styles for ATS */
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 11pt; line-height: 1.4; color: #000; margin: 0; padding: 0; }
        h1, h2, h3, h4, p, ul, li { margin: 0; padding: 0; }
        
        .container { width: 100%; max-width: 800px; margin: 0 auto; padding: 20px; box-sizing: border-box; }
        
        /* Header */
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { font-size: 18pt; font-weight: bold; margin-bottom: 5px; text-transform: uppercase; }
        .header-contact { font-size: 10pt; }
        .header-contact span { margin: 0 5px; }
        
        /* Sections */
        .section { margin-bottom: 15px; }
        .section-title { font-size: 12pt; font-weight: bold; text-transform: uppercase; border-bottom: 1px solid #000; margin-bottom: 8px; padding-bottom: 2px; }
        
        /* Items */
        .item { margin-bottom: 10px; page-break-inside: avoid; }
        .item-header { display: flex; justify-content: space-between; font-weight: bold; }
        .item-subheader { font-style: italic; margin-bottom: 3px; }
        .item-desc { font-size: 10.5pt; text-align: justify; }
        
        ul.bullet-list { margin-left: 20px; font-size: 10.5pt; }
        ul.bullet-list li { margin-bottom: 3px; }
        
        /* Lists */
        .skills-list, .lang-list { font-size: 10.5pt; }
    </style>
</head>
<body>
<div class="container">

    {{-- HEADER --}}
    <div class="header">
        <h1>{{ $cvProfile->full_name }}</h1>
        <div class="header-contact">
            @if($cvProfile->phone) <span>{{ $cvProfile->phone }}</span> @endif
            @if($cvProfile->phone && $cvProfile->email) <span>|</span> @endif
            @if($cvProfile->email) <span>{{ $cvProfile->email }}</span> @endif
            @if($cvProfile->email && $cvProfile->linkedin) <span>|</span> @endif
            @if($cvProfile->linkedin) <span>{{ $cvProfile->linkedin }}</span> @endif
            @if($cvProfile->linkedin && $cvProfile->website) <span>|</span> @endif
            @if($cvProfile->website) <span>{{ $cvProfile->website }}</span> @endif
        </div>
        @if($cvProfile->address)
        <div class="header-contact" style="margin-top: 2px;">{{ $cvProfile->address }}</div>
        @endif
    </div>

    {{-- SUMMARY --}}
    @if($cvProfile->summary)
    <div class="section">
        <div class="section-title">Professional Summary</div>
        <div class="item-desc">{{ $cvProfile->summary }}</div>
    </div>
    @endif

    {{-- EXPERIENCE --}}
    @if($cvProfile->experiences->count() > 0)
    <div class="section">
        <div class="section-title">Professional Experience</div>
        @foreach($cvProfile->experiences as $exp)
        <div class="item">
            <div style="float: left; width: 70%; font-weight: bold;">{{ $exp->position }}</div>
            <div style="float: right; width: 30%; text-align: right; font-weight: bold;">
                {{ $exp->start_date ? \Carbon\Carbon::parse($exp->start_date)->format('M Y') : '' }} - 
                {{ $exp->is_current ? 'Present' : ($exp->end_date ? \Carbon\Carbon::parse($exp->end_date)->format('M Y') : '') }}
            </div>
            <div style="clear: both;"></div>
            <div class="item-subheader">{{ $exp->company }}</div>
            @if($exp->description)
            <div class="item-desc">{{ $exp->description }}</div>
            @endif
        </div>
        @endforeach
    </div>
    @endif

    {{-- EDUCATION --}}
    @if($cvProfile->educations->count() > 0)
    <div class="section">
        <div class="section-title">Education</div>
        @foreach($cvProfile->educations as $edu)
        <div class="item">
            <div style="float: left; width: 70%; font-weight: bold;">{{ $edu->institution }}</div>
            <div style="float: right; width: 30%; text-align: right;">{{ $edu->start_year }} - {{ $edu->end_year ?? 'Present' }}</div>
            <div style="clear: both;"></div>
            <div class="item-subheader">{{ $edu->degree }} {{ $edu->field_of_study ? 'in ' . $edu->field_of_study : '' }}</div>
        </div>
        @endforeach
    </div>
    @endif

    {{-- PROJECTS --}}
    @if($cvProfile->projects->count() > 0)
    <div class="section">
        <div class="section-title">Projects</div>
        @foreach($cvProfile->projects as $proj)
        <div class="item">
            <div style="font-weight: bold;">{{ $proj->project_name }} @if($proj->url) | <a href="{{ $proj->url }}" style="color:#000; text-decoration:none; font-weight:normal;">{{ $proj->url }}</a> @endif</div>
            @if($proj->description)
            <div class="item-desc">{{ $proj->description }}</div>
            @endif
        </div>
        @endforeach
    </div>
    @endif

    {{-- SKILLS & LANGUAGES --}}
    <div style="width: 100%; clear: both;">
        @if($cvProfile->skills->count() > 0)
        <div style="float: left; width: 50%; box-sizing: border-box; padding-right: 10px;">
            <div class="section">
                <div class="section-title">Skills</div>
                <div class="skills-list">
                    @php $skills = $cvProfile->skills->pluck('skill_name')->toArray(); @endphp
                    {{ implode(', ', $skills) }}
                </div>
            </div>
        </div>
        @endif
        
        @if($cvProfile->languages->count() > 0)
        <div style="float: left; width: 50%; box-sizing: border-box;">
            <div class="section">
                <div class="section-title">Languages</div>
                <div class="lang-list">
                    @foreach($cvProfile->languages as $lang)
                    {{ $lang->language }} ({{ $lang->level }})@if(!$loop->last), @endif
                    @endforeach
                </div>
            </div>
        </div>
        @endif
        <div style="clear: both;"></div>
    </div>
    
    {{-- CERTIFICATIONS --}}
    @if($cvProfile->certifications->count() > 0)
    <div class="section">
        <div class="section-title">Certifications</div>
        @foreach($cvProfile->certifications as $cert)
        <div class="item" style="margin-bottom: 5px;">
            <span style="font-weight: bold;">{{ $cert->name }}</span> - {{ $cert->issuer }} {{ $cert->year ? '(' . $cert->year . ')' : '' }}
        </div>
        @endforeach
    </div>
    @endif

</div>
</body>
</html>
