<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV {{ $cvProfile->full_name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; }
        .accent-color { color: {{ $cvProfile->theme_color ?? '#4f46e5' }}; }
        .accent-bg { background-color: {{ $cvProfile->theme_color ?? '#4f46e5' }}; }
        .glass-card { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.2); }
    </style>
</head>
<body class="min-h-screen pb-20">

    {{-- Banner Top --}}
    <div class="h-48 w-full relative" style="background: linear-gradient(135deg, {{ $cvProfile->theme_color ?? '#4f46e5' }}, #1e1b4b);">
        <div class="absolute inset-0 opacity-20 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]"></div>
    </div>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 -mt-24 relative z-10">
        {{-- Profile Header --}}
        <div class="glass-card rounded-2xl shadow-xl p-8 mb-8 flex flex-col md:flex-row gap-8 items-center md:items-start text-center md:text-left">
            @if($cvProfile->photo)
            <img src="{{ asset('storage/' . $cvProfile->photo) }}" alt="Photo" class="w-40 h-40 object-cover rounded-2xl shadow-lg border-4 border-white">
            @else
            <div class="w-40 h-40 rounded-2xl shadow-lg border-4 border-white flex items-center justify-center text-4xl text-white font-bold" style="background: {{ $cvProfile->theme_color ?? '#4f46e5' }}">
                {{ strtoupper(substr($cvProfile->full_name, 0, 1)) }}
            </div>
            @endif

            <div class="flex-1">
                <h1 class="text-4xl font-bold text-slate-800">{{ $cvProfile->full_name }}</h1>
                <p class="text-xl accent-color font-medium mt-1">{{ $cvProfile->job_title }}</p>
                
                <div class="flex flex-wrap gap-4 justify-center md:justify-start mt-4 text-sm text-slate-600">
                    @if($cvProfile->email)
                    <a href="mailto:{{ $cvProfile->email }}" class="flex items-center gap-1 hover:text-slate-900 transition"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg> {{ $cvProfile->email }}</a>
                    @endif
                    @if($cvProfile->phone)
                    <span class="flex items-center gap-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg> {{ $cvProfile->phone }}</span>
                    @endif
                    @if($cvProfile->address)
                    <span class="flex items-center gap-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg> {{ $cvProfile->address }}</span>
                    @endif
                </div>

                <div class="flex gap-3 mt-5 justify-center md:justify-start">
                    @if($cvProfile->linkedin)
                    <a href="https://{{ str_replace(['http://', 'https://'], '', $cvProfile->linkedin) }}" target="_blank" class="px-4 py-2 rounded-lg text-sm font-medium border border-slate-200 hover:bg-slate-50 transition">LinkedIn</a>
                    @endif
                    @if($cvProfile->website)
                    <a href="{{ $cvProfile->website }}" target="_blank" class="px-4 py-2 rounded-lg text-sm font-medium border border-slate-200 hover:bg-slate-50 transition">Website</a>
                    @endif
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            
            {{-- Main Content Column --}}
            <div class="md:col-span-2 space-y-8">
                @if($cvProfile->summary)
                <div class="glass-card p-8 rounded-2xl shadow-sm">
                    <h2 class="text-xl font-bold text-slate-800 mb-4 flex items-center gap-2">
                        <span class="w-8 h-8 rounded-lg accent-bg flex items-center justify-center text-white"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg></span>
                        Profil Singkat
                    </h2>
                    <p class="text-slate-600 leading-relaxed">{{ $cvProfile->summary }}</p>
                </div>
                @endif

                @if($cvProfile->experiences->count() > 0)
                <div class="glass-card p-8 rounded-2xl shadow-sm">
                    <h2 class="text-xl font-bold text-slate-800 mb-6 flex items-center gap-2">
                        <span class="w-8 h-8 rounded-lg accent-bg flex items-center justify-center text-white"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg></span>
                        Pengalaman Kerja
                    </h2>
                    <div class="space-y-6 relative border-l-2 border-slate-100 pl-4 ml-3">
                        @foreach($cvProfile->experiences as $exp)
                        <div class="relative">
                            <div class="absolute -left-6 top-1 w-4 h-4 rounded-full border-4 border-white accent-bg"></div>
                            <h3 class="text-lg font-bold text-slate-800">{{ $exp->position }}</h3>
                            <div class="accent-color font-medium mb-1">{{ $exp->company }}</div>
                            <div class="text-xs text-slate-500 font-mono mb-2 bg-slate-100 inline-block px-2 py-1 rounded">
                                {{ $exp->start_date ? \Carbon\Carbon::parse($exp->start_date)->format('M Y') : '' }} - 
                                {{ $exp->is_current ? 'Sekarang' : ($exp->end_date ? \Carbon\Carbon::parse($exp->end_date)->format('M Y') : '') }}
                            </div>
                            <p class="text-slate-600 text-sm leading-relaxed">{{ $exp->description }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                @if($cvProfile->projects->count() > 0)
                <div class="glass-card p-8 rounded-2xl shadow-sm">
                    <h2 class="text-xl font-bold text-slate-800 mb-6 flex items-center gap-2">
                        <span class="w-8 h-8 rounded-lg accent-bg flex items-center justify-center text-white"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path></svg></span>
                        Proyek Portofolio
                    </h2>
                    <div class="grid grid-cols-1 gap-4">
                        @foreach($cvProfile->projects as $proj)
                        <div class="border border-slate-100 rounded-xl p-4 hover:shadow-md transition bg-white/50">
                            <h3 class="font-bold text-slate-800">{{ $proj->project_name }}</h3>
                            @if($proj->url)
                            <a href="{{ $proj->url }}" target="_blank" class="text-xs accent-color hover:underline block mb-2">{{ $proj->url }}</a>
                            @endif
                            <p class="text-slate-600 text-sm mt-1">{{ $proj->description }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            {{-- Sidebar Column --}}
            <div class="space-y-8">
                
                @if($cvProfile->educations->count() > 0)
                <div class="glass-card p-6 rounded-2xl shadow-sm">
                    <h2 class="text-lg font-bold text-slate-800 mb-4 border-b border-slate-100 pb-2">Pendidikan</h2>
                    <div class="space-y-4">
                        @foreach($cvProfile->educations as $edu)
                        <div>
                            <div class="font-bold text-slate-800 text-sm">{{ $edu->institution }}</div>
                            <div class="text-xs accent-color font-medium mb-1">{{ $edu->degree }} {{ $edu->field_of_study ? ' - ' . $edu->field_of_study : '' }}</div>
                            <div class="text-xs text-slate-500">{{ $edu->start_year }} - {{ $edu->end_year ?? 'Sekarang' }}</div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                @if($cvProfile->skills->count() > 0)
                <div class="glass-card p-6 rounded-2xl shadow-sm">
                    <h2 class="text-lg font-bold text-slate-800 mb-4 border-b border-slate-100 pb-2">Keahlian</h2>
                    <div class="flex flex-wrap gap-2">
                        @foreach($cvProfile->skills as $skill)
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium accent-bg text-white shadow-sm">
                            {{ $skill->skill_name }}
                        </span>
                        @endforeach
                    </div>
                </div>
                @endif

                @if($cvProfile->languages->count() > 0)
                <div class="glass-card p-6 rounded-2xl shadow-sm">
                    <h2 class="text-lg font-bold text-slate-800 mb-4 border-b border-slate-100 pb-2">Bahasa</h2>
                    <ul class="space-y-2">
                        @foreach($cvProfile->languages as $lang)
                        <li class="flex justify-between items-center text-sm">
                            <span class="font-medium text-slate-700">{{ $lang->language }}</span>
                            <span class="text-xs text-slate-500 bg-slate-100 px-2 py-0.5 rounded">{{ $lang->level }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>
                @endif
                
                @if($cvProfile->certifications->count() > 0)
                <div class="glass-card p-6 rounded-2xl shadow-sm">
                    <h2 class="text-lg font-bold text-slate-800 mb-4 border-b border-slate-100 pb-2">Sertifikasi</h2>
                    <ul class="space-y-3">
                        @foreach($cvProfile->certifications as $cert)
                        <li class="text-sm">
                            <div class="font-bold text-slate-800">{{ $cert->name }}</div>
                            <div class="text-xs text-slate-500">{{ $cert->issuer }} {{ $cert->year ? '('.$cert->year.')' : '' }}</div>
                        </li>
                        @endforeach
                    </ul>
                </div>
                @endif

            </div>

        </div>
    </div>
    
    <div class="text-center mt-12 text-sm text-slate-400">
        Dibuat dengan CV-KITA
    </div>
</body>
</html>
