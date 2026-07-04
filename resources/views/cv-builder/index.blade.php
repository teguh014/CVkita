@extends('layouts.app')

@section('title', 'CV Builder')

@push('styles')
<style>
    .cv-preview { font-family: 'Times New Roman', serif; }
    .section-title { border-bottom: 2px solid var(--theme-color, #4338ca); padding-bottom: 4px; margin-bottom: 12px; }
    .skill-bar { height: 6px; border-radius: 3px; background: #e2e8f0; }
    .skill-fill { height: 6px; border-radius: 3px; background: var(--theme-color, #6366f1); }
    @media print { .no-print { display: none !important; } }

    /* Template card */
    .tpl-card { cursor: pointer; border: 2px solid transparent; border-radius: 12px; transition: all .2s; }
    .tpl-card:hover { border-color: #6366f1; transform: translateY(-2px); }
    .tpl-card.active { border-color: #4338ca; box-shadow: 0 0 0 3px #c7d2fe; }
    .tpl-thumb { width: 100%; height: 80px; border-radius: 8px; overflow: hidden; position: relative; }

    /* Classic thumb */
    .tpl-classic .tpl-thumb { background: #fff; border: 1px solid #e2e8f0; }
    .tpl-classic .th-header { background: #fff; border-bottom: 3px solid #1a1a2e; height: 20px; margin: 8px 8px 4px; }
    .tpl-classic .th-line { height: 4px; background: #e2e8f0; margin: 3px 8px; border-radius: 2px; }
    .tpl-classic .th-line.short { width: 60%; }

    /* Modern thumb */
    .tpl-modern .tpl-thumb { display: flex; }
    .tpl-modern .th-sidebar { width: 28%; background: #2d3561; height: 100%; }
    .tpl-modern .th-content { flex: 1; background: #fff; padding: 6px; }
    .tpl-modern .th-line { height: 4px; background: #e2e8f0; margin: 3px 0; border-radius: 2px; }
    .tpl-modern .th-accent { height: 4px; background: #5c6bc0; width: 50%; margin: 3px 0; border-radius: 2px; }

    /* Minimal thumb */
    .tpl-minimal .tpl-thumb { background: #fff; border: 1px solid #e2e8f0; }
    .tpl-minimal .th-header { display: flex; justify-content: space-between; margin: 6px 8px; }
    .tpl-minimal .th-name { height: 10px; width: 45%; background: #064e3b; border-radius: 2px; }
    .tpl-minimal .th-contact { height: 5px; width: 35%; background: #d1fae5; border-radius: 2px; align-self: flex-end; }
    .tpl-minimal .th-divider { height: 3px; background: #059669; margin: 0 8px 4px; }
    .tpl-minimal .th-line { height: 4px; background: #e2e8f0; margin: 3px 8px; border-radius: 2px; }
    .tpl-minimal .th-green { height: 4px; background: #a7f3d0; margin: 3px 8px; width: 40%; border-radius: 2px; }

    /* ATS thumb */
    .tpl-ats .tpl-thumb { background: #fff; border: 1px solid #e2e8f0; padding: 8px; }
    .tpl-ats .th-name { height: 8px; width: 40%; background: #1f2937; margin: 0 auto 4px; }
    .tpl-ats .th-contact { height: 4px; width: 60%; background: #6b7280; margin: 0 auto 8px; }
    .tpl-ats .th-line { height: 4px; background: #9ca3af; margin: 3px 0; border-radius: 0; width:100%; }
</style>
@endpush

@section('content')
<div class="max-w-7xl mx-auto px-4 py-6" x-data="cvBuilder()" x-init="init()">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-4 no-print">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">📄 CV Builder</h1>
            <p class="text-slate-500 text-sm mt-1">Isi form di kiri, lihat preview CV Anda di kanan secara langsung</p>
        </div>
        <div class="flex gap-3">
            <button @click="saveDraft()" class="flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-medium transition-colors">
                💾 Simpan Draft
            </button>
            <a :href="'{{ route('cv-builder.pdf') }}?template=' + selectedTemplate"
               target="_blank"
               class="flex items-center gap-2 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-sm font-medium transition-colors">
                📥 Download PDF
            </a>
        </div>
    </div>

    {{-- ===== TEMPLATE SELECTOR ===== --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-4 mb-5 no-print">
        <h3 class="text-sm font-semibold text-slate-700 mb-3">🎨 Pilih Template CV</h3>
        <div class="grid grid-cols-4 gap-4">

            {{-- Classic --}}
            <div class="tpl-card tpl-classic" :class="{ active: selectedTemplate === 'classic' }" @click="selectedTemplate = 'classic'">
                <div class="tpl-thumb mb-2">
                    <div class="th-header"></div>
                    <div class="th-line"></div>
                    <div class="th-line short"></div>
                    <div class="th-line"></div>
                    <div class="th-line short"></div>
                </div>
                <div class="text-center">
                    <span class="text-xs font-semibold text-slate-700">Classic</span>
                    <p class="text-xs text-slate-400">Formal & Tradisional</p>
                </div>
                <div x-show="selectedTemplate === 'classic'" class="mt-1 text-center">
                    <span class="text-xs text-indigo-600 font-medium">✓ Dipilih</span>
                </div>
            </div>

            {{-- Modern --}}
            <div class="tpl-card tpl-modern" :class="{ active: selectedTemplate === 'modern' }" @click="selectedTemplate = 'modern'">
                <div class="tpl-thumb mb-2">
                    <div class="th-sidebar"></div>
                    <div class="th-content">
                        <div class="th-accent"></div>
                        <div class="th-line"></div>
                        <div class="th-line"></div>
                        <div class="th-accent"></div>
                        <div class="th-line"></div>
                    </div>
                </div>
                <div class="text-center">
                    <span class="text-xs font-semibold text-slate-700">Modern</span>
                    <p class="text-xs text-slate-400">Sidebar + 2 Kolom</p>
                </div>
                <div x-show="selectedTemplate === 'modern'" class="mt-1 text-center">
                    <span class="text-xs text-indigo-600 font-medium">✓ Dipilih</span>
                </div>
            </div>

            {{-- Minimal --}}
            <div class="tpl-card tpl-minimal" :class="{ active: selectedTemplate === 'minimal' }" @click="selectedTemplate = 'minimal'">
                <div class="tpl-thumb mb-2">
                    <div class="th-header">
                        <div class="th-name"></div>
                        <div class="th-contact"></div>
                    </div>
                    <div class="th-divider"></div>
                    <div class="th-green"></div>
                    <div class="th-line"></div>
                    <div class="th-green"></div>
                    <div class="th-line"></div>
                </div>
                <div class="text-center">
                    <span class="text-xs font-semibold text-slate-700">Minimal</span>
                    <p class="text-xs text-slate-400">Bersih & Modern</p>
                </div>
                <div x-show="selectedTemplate === 'minimal'" class="mt-1 text-center">
                    <span class="text-xs text-indigo-600 font-medium">✓ Dipilih</span>
                </div>
            </div>

            {{-- ATS --}}
            <div class="tpl-card tpl-ats" :class="{ active: selectedTemplate === 'ats' }" @click="selectedTemplate = 'ats'">
                <div class="tpl-thumb mb-2">
                    <div class="th-name"></div>
                    <div class="th-contact"></div>
                    <div class="th-line" style="height:2px"></div>
                    <div class="th-line"></div>
                    <div class="th-line"></div>
                </div>
                <div class="text-center">
                    <span class="text-xs font-semibold text-slate-700">ATS Friendly</span>
                    <p class="text-xs text-slate-400">Lolos Screen Otomatis</p>
                </div>
                <div x-show="selectedTemplate === 'ats'" class="mt-1 text-center">
                    <span class="text-xs text-indigo-600 font-medium">✓ Dipilih</span>
                </div>
            </div>

        </div>
    </div>

    @if(session('success'))
    <div class="mb-4 p-3 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-lg text-sm flex items-center gap-2">
        ✅ {{ session('success') }}
    </div>
    @endif
    @if($errors->any())
    <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">
        <strong>Error:</strong>
        <ul class="list-disc pl-5 mt-1">
            @foreach($errors->all() as $err)
            <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- ===== FORM KIRI ===== --}}
        <div class="space-y-4 no-print">
            <form id="cvForm" action="{{ route('cv-builder.save') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- PENGATURAN UMUM & PUBLIK --}}
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden mb-4">
                    <div class="bg-slate-800 px-4 py-3">
                        <h2 class="text-white font-semibold text-sm">⚙️ Pengaturan Tampilan & Web CV</h2>
                    </div>
                    <div class="p-4 grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-slate-600 mb-1">Warna Aksen CV (Theme Color)</label>
                            <div class="flex items-center gap-3">
                                <input type="color" name="theme_color" x-model="cv.theme_color" class="w-10 h-10 rounded cursor-pointer border-0 p-0">
                                <span class="text-sm text-slate-500 font-mono" x-text="cv.theme_color"></span>
                            </div>
                        </div>
                        <div class="space-y-2">
                            <label class="block text-xs font-medium text-slate-600 mb-1">Live Web CV</label>
                            <div class="flex items-center gap-2">
                                <input type="checkbox" name="is_public" x-model="cv.is_public" id="is_public" class="rounded text-indigo-600">
                                <label for="is_public" class="text-sm font-medium text-slate-700">Publikasikan CV Online</label>
                            </div>
                            <div x-show="cv.is_public" class="mt-2">
                                <label class="block text-xs text-slate-500 mb-1">URL Publik Anda:</label>
                                <div class="flex">
                                    <span class="inline-flex items-center px-3 text-xs text-slate-500 bg-slate-100 border border-r-0 border-slate-200 rounded-l-md">
                                        cv-kita.com/u/
                                    </span>
                                    <input type="text" name="username" x-model="cv.username" placeholder="username" class="w-full border border-slate-200 rounded-r-md px-3 py-1 text-sm focus:outline-none focus:ring-1 focus:ring-indigo-500">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- DATA DIRI --}}
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-4 py-3">
                        <h2 class="text-white font-semibold text-sm">👤 Data Diri</h2>
                    </div>
                    <div class="p-4 grid grid-cols-2 gap-3">
                        <div class="col-span-2 flex gap-4 items-start">
                            <div class="w-20 h-20 shrink-0 bg-slate-100 border-2 border-dashed border-slate-300 rounded-xl flex items-center justify-center relative overflow-hidden group">
                                <template x-if="photoPreview">
                                    <img :src="photoPreview" class="w-full h-full object-cover">
                                </template>
                                <template x-if="!photoPreview">
                                    <span class="text-slate-400 text-xs text-center px-2">Pilih<br>Foto</span>
                                </template>
                                <input type="file" name="photo" accept="image/*" @change="previewPhoto($event)"
                                       class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                            </div>
                            <div class="flex-1 space-y-3">
                                <div>
                                    <label class="block text-xs font-medium text-slate-600 mb-1">Nama Lengkap *</label>
                                    <input type="text" name="full_name" x-model="cv.full_name"
                                           placeholder="Contoh: Budi Santoso"
                                           class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-slate-600 mb-1">Posisi / Jabatan</label>
                                    <input type="text" name="job_title" x-model="cv.job_title"
                                           placeholder="Contoh: Software Engineer"
                                           class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                </div>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-600 mb-1">Email</label>
                            <input type="email" name="email" x-model="cv.email"
                                   placeholder="email@example.com"
                                   class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-600 mb-1">Telepon</label>
                            <input type="text" name="phone" x-model="cv.phone"
                                   placeholder="08xx-xxxx-xxxx"
                                   class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-600 mb-1">Website / Portfolio</label>
                            <input type="text" name="website" x-model="cv.website"
                                   placeholder="https://portfolio.com"
                                   class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-600 mb-1">LinkedIn</label>
                            <input type="text" name="linkedin" x-model="cv.linkedin"
                                   placeholder="linkedin.com/in/nama"
                                   class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <div class="col-span-2">
                            <label class="block text-xs font-medium text-slate-600 mb-1">Alamat</label>
                            <input type="text" name="address" x-model="cv.address"
                                   placeholder="Kota, Provinsi"
                                   class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <div class="col-span-2">
                            <label class="block text-xs font-medium text-slate-600 mb-1">Ringkasan / Profil Singkat</label>
                            <textarea name="summary" x-model="cv.summary" rows="3"
                                      placeholder="Deskripsikan diri Anda secara singkat..."
                                      class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 resize-none"></textarea>
                        </div>
                    </div>
                </div>

                {{-- PENDIDIKAN --}}
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="bg-gradient-to-r from-blue-600 to-cyan-600 px-4 py-3 flex justify-between items-center">
                        <h2 class="text-white font-semibold text-sm">🎓 Pendidikan</h2>
                        <button type="button" @click="addEducation()" class="text-white/80 hover:text-white text-lg leading-none">+</button>
                    </div>
                    <div class="p-4 space-y-3">
                        <template x-for="(edu, i) in cv.educations" :key="i">
                            <div class="border border-slate-100 rounded-lg p-3 relative">
                                <button type="button" @click="cv.educations.splice(i,1)"
                                        class="absolute top-2 right-2 text-red-400 hover:text-red-600 text-xs">✕</button>
                                <div class="grid grid-cols-2 gap-2">
                                    <div class="col-span-2">
                                        <input type="text" :name="`educations[${i}][institution]`" x-model="edu.institution" placeholder="Nama Institusi / Universitas" class="w-full border border-slate-200 rounded px-2 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-blue-400">
                                    </div>
                                    <div>
                                        <input type="text" :name="`educations[${i}][degree]`" x-model="edu.degree" placeholder="Gelar (S1, S2, ...)" class="w-full border border-slate-200 rounded px-2 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-blue-400">
                                    </div>
                                    <div>
                                        <input type="text" :name="`educations[${i}][field_of_study]`" x-model="edu.field_of_study" placeholder="Jurusan" class="w-full border border-slate-200 rounded px-2 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-blue-400">
                                    </div>
                                    <div>
                                        <input type="text" :name="`educations[${i}][start_year]`" x-model="edu.start_year" placeholder="Tahun Mulai" class="w-full border border-slate-200 rounded px-2 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-blue-400">
                                    </div>
                                    <div>
                                        <input type="text" :name="`educations[${i}][end_year]`" x-model="edu.end_year" placeholder="Tahun Selesai" class="w-full border border-slate-200 rounded px-2 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-blue-400">
                                    </div>
                                </div>
                            </div>
                        </template>
                        <button type="button" @click="addEducation()" class="w-full border-2 border-dashed border-blue-200 hover:border-blue-400 text-blue-500 rounded-lg py-2 text-sm">+ Tambah Pendidikan</button>
                    </div>
                </div>

                {{-- PENGALAMAN --}}
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="bg-gradient-to-r from-emerald-600 to-teal-600 px-4 py-3 flex justify-between items-center">
                        <h2 class="text-white font-semibold text-sm">💼 Pengalaman Kerja</h2>
                        <button type="button" @click="addExperience()" class="text-white/80 hover:text-white text-lg leading-none">+</button>
                    </div>
                    <div class="p-4 space-y-3">
                        <template x-for="(exp, i) in cv.experiences" :key="i">
                            <div class="border border-slate-100 rounded-lg p-3 relative">
                                <button type="button" @click="cv.experiences.splice(i,1)" class="absolute top-2 right-2 text-red-400 hover:text-red-600 text-xs">✕</button>
                                <div class="grid grid-cols-2 gap-2">
                                    <div class="col-span-2">
                                        <input type="text" :name="`experiences[${i}][company]`" x-model="exp.company" placeholder="Nama Perusahaan" class="w-full border border-slate-200 rounded px-2 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-emerald-400">
                                    </div>
                                    <div class="col-span-2">
                                        <input type="text" :name="`experiences[${i}][position]`" x-model="exp.position" placeholder="Posisi / Jabatan" class="w-full border border-slate-200 rounded px-2 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-emerald-400">
                                    </div>
                                    <div>
                                        <input type="date" :name="`experiences[${i}][start_date]`" x-model="exp.start_date" class="w-full border border-slate-200 rounded px-2 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-emerald-400">
                                    </div>
                                    <div>
                                        <input type="date" :name="`experiences[${i}][end_date]`" x-model="exp.end_date" :disabled="exp.is_current" class="w-full border border-slate-200 rounded px-2 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-emerald-400 disabled:bg-slate-50">
                                    </div>
                                    <div class="col-span-2 flex items-center gap-2">
                                        <input type="checkbox" :name="`experiences[${i}][is_current]`" x-model="exp.is_current" :id="`is_current_${i}`" class="rounded">
                                        <label :for="`is_current_${i}`" class="text-xs text-slate-600">Masih bekerja di sini</label>
                                    </div>
                                    <div class="col-span-2">
                                        <textarea :name="`experiences[${i}][description]`" x-model="exp.description" placeholder="Deskripsi singkat..." rows="2" class="w-full border border-slate-200 rounded px-2 py-1.5 text-xs resize-none focus:ring-1 focus:ring-emerald-400"></textarea>
                                    </div>
                                </div>
                            </div>
                        </template>
                        <button type="button" @click="addExperience()" class="w-full border-2 border-dashed border-emerald-200 hover:border-emerald-400 text-emerald-500 rounded-lg py-2 text-sm">+ Tambah Pengalaman</button>
                    </div>
                </div>

                {{-- PROJECTS --}}
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="bg-gradient-to-r from-pink-500 to-rose-500 px-4 py-3 flex justify-between items-center">
                        <h2 class="text-white font-semibold text-sm">🚀 Proyek / Portofolio</h2>
                        <button type="button" @click="addProject()" class="text-white/80 hover:text-white text-lg leading-none">+</button>
                    </div>
                    <div class="p-4 space-y-3">
                        <template x-for="(proj, i) in cv.projects" :key="i">
                            <div class="border border-slate-100 rounded-lg p-3 relative">
                                <button type="button" @click="cv.projects.splice(i,1)" class="absolute top-2 right-2 text-red-400 hover:text-red-600 text-xs">✕</button>
                                <div class="grid grid-cols-1 gap-2">
                                    <input type="text" :name="`projects[${i}][project_name]`" x-model="proj.project_name" placeholder="Nama Proyek" class="w-full border border-slate-200 rounded px-2 py-1.5 text-xs focus:ring-1 focus:ring-pink-400">
                                    <input type="text" :name="`projects[${i}][url]`" x-model="proj.url" placeholder="URL Link Proyek" class="w-full border border-slate-200 rounded px-2 py-1.5 text-xs focus:ring-1 focus:ring-pink-400">
                                    <textarea :name="`projects[${i}][description]`" x-model="proj.description" placeholder="Deskripsi..." rows="2" class="w-full border border-slate-200 rounded px-2 py-1.5 text-xs resize-none focus:ring-1 focus:ring-pink-400"></textarea>
                                </div>
                            </div>
                        </template>
                        <button type="button" @click="addProject()" class="w-full border-2 border-dashed border-pink-200 hover:border-pink-400 text-pink-500 rounded-lg py-2 text-sm">+ Tambah Proyek</button>
                    </div>
                </div>
                
                {{-- CERTIFICATIONS --}}
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="bg-gradient-to-r from-yellow-500 to-amber-500 px-4 py-3 flex justify-between items-center">
                        <h2 class="text-white font-semibold text-sm">📜 Sertifikasi</h2>
                        <button type="button" @click="addCertification()" class="text-white/80 hover:text-white text-lg leading-none">+</button>
                    </div>
                    <div class="p-4 space-y-3">
                        <template x-for="(cert, i) in cv.certifications" :key="i">
                            <div class="border border-slate-100 rounded-lg p-3 relative">
                                <button type="button" @click="cv.certifications.splice(i,1)" class="absolute top-2 right-2 text-red-400 hover:text-red-600 text-xs">✕</button>
                                <div class="grid grid-cols-2 gap-2">
                                    <div class="col-span-2">
                                        <input type="text" :name="`certifications[${i}][name]`" x-model="cert.name" placeholder="Nama Sertifikat" class="w-full border border-slate-200 rounded px-2 py-1.5 text-xs focus:ring-1 focus:ring-yellow-400">
                                    </div>
                                    <div>
                                        <input type="text" :name="`certifications[${i}][issuer]`" x-model="cert.issuer" placeholder="Lembaga Penerbit" class="w-full border border-slate-200 rounded px-2 py-1.5 text-xs focus:ring-1 focus:ring-yellow-400">
                                    </div>
                                    <div>
                                        <input type="text" :name="`certifications[${i}][year]`" x-model="cert.year" placeholder="Tahun" class="w-full border border-slate-200 rounded px-2 py-1.5 text-xs focus:ring-1 focus:ring-yellow-400">
                                    </div>
                                </div>
                            </div>
                        </template>
                        <button type="button" @click="addCertification()" class="w-full border-2 border-dashed border-yellow-200 hover:border-yellow-400 text-yellow-600 rounded-lg py-2 text-sm">+ Tambah Sertifikasi</button>
                    </div>
                </div>

                {{-- SKILL & LANGUAGES --}}
                <div class="grid grid-cols-2 gap-4">
                    {{-- SKILL --}}
                    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                        <div class="bg-gradient-to-r from-orange-500 to-red-500 px-4 py-3 flex justify-between items-center">
                            <h2 class="text-white font-semibold text-sm">⚡ Keahlian</h2>
                            <button type="button" @click="addSkill()" class="text-white/80 hover:text-white text-lg leading-none">+</button>
                        </div>
                        <div class="p-4 space-y-2">
                            <template x-for="(skill, i) in cv.skills" :key="i">
                                <div class="flex items-center gap-2">
                                    <input type="text" :name="`skills[${i}][skill_name]`" x-model="skill.skill_name" placeholder="Keahlian" class="flex-1 border border-slate-200 rounded px-2 py-1.5 text-xs focus:ring-1 focus:ring-orange-400">
                                    <select :name="`skills[${i}][level]`" x-model="skill.level" class="border border-slate-200 rounded px-2 py-1.5 text-xs focus:ring-1 focus:ring-orange-400 w-24">
                                        <option value="Beginner">Pemula</option>
                                        <option value="Intermediate">Menengah</option>
                                        <option value="Advanced">Mahir</option>
                                        <option value="Expert">Ahli</option>
                                    </select>
                                    <button type="button" @click="cv.skills.splice(i,1)" class="text-red-400 hover:text-red-600 text-xs">✕</button>
                                </div>
                            </template>
                            <button type="button" @click="addSkill()" class="w-full border-2 border-dashed border-orange-200 hover:border-orange-400 text-orange-500 rounded-lg py-1.5 text-sm">+ Keahlian</button>
                        </div>
                    </div>

                    {{-- BAHASA --}}
                    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                        <div class="bg-gradient-to-r from-cyan-500 to-blue-500 px-4 py-3 flex justify-between items-center">
                            <h2 class="text-white font-semibold text-sm">🗣️ Bahasa</h2>
                            <button type="button" @click="addLanguage()" class="text-white/80 hover:text-white text-lg leading-none">+</button>
                        </div>
                        <div class="p-4 space-y-2">
                            <template x-for="(lang, i) in cv.languages" :key="i">
                                <div class="flex items-center gap-2">
                                    <input type="text" :name="`languages[${i}][language]`" x-model="lang.language" placeholder="Bahasa" class="flex-1 border border-slate-200 rounded px-2 py-1.5 text-xs focus:ring-1 focus:ring-cyan-400">
                                    <select :name="`languages[${i}][level]`" x-model="lang.level" class="border border-slate-200 rounded px-2 py-1.5 text-xs focus:ring-1 focus:ring-cyan-400 w-24">
                                        <option value="Basic">Basic</option>
                                        <option value="Conversational">Conversational</option>
                                        <option value="Fluent">Fluent</option>
                                        <option value="Native">Native</option>
                                    </select>
                                    <button type="button" @click="cv.languages.splice(i,1)" class="text-red-400 hover:text-red-600 text-xs">✕</button>
                                </div>
                            </template>
                            <button type="button" @click="addLanguage()" class="w-full border-2 border-dashed border-cyan-200 hover:border-cyan-400 text-cyan-600 rounded-lg py-1.5 text-sm">+ Bahasa</button>
                        </div>
                    </div>
                </div>

                {{-- Tombol Simpan --}}
                <button type="submit"
                        class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-semibold py-3 rounded-xl shadow-md transition-all">
                    💾 Simpan Semua Perubahan
                </button>
            </form>
        </div>

        {{-- ===== PREVIEW KANAN ===== --}}
        <div class="sticky top-20 h-fit">
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="bg-slate-800 px-4 py-3 flex justify-between items-center no-print">
                    <div>
                        <h2 class="text-white font-semibold text-sm">👁️ Preview CV</h2>
                        <p class="text-slate-400 text-xs mt-0.5">Template: <span class="capitalize text-indigo-300" x-text="selectedTemplate"></span></p>
                    </div>
                    <a :href="'{{ route('cv-builder.pdf') }}?template=' + selectedTemplate"
                       target="_blank"
                       class="text-xs bg-emerald-500 hover:bg-emerald-400 text-white px-3 py-1.5 rounded-md transition-colors flex items-center gap-1">
                        📥 Download PDF
                    </a>
                </div>

                {{-- CV Preview Content --}}
                <div class="cv-preview p-6 text-slate-800 min-h-[600px] overflow-y-auto max-h-[80vh]" 
                     style="font-size: 13px; line-height: 1.5;" 
                     :style="`--theme-color: ${cv.theme_color || '#4f46e5'}`">

                    {{-- Header CV --}}
                    <div class="flex flex-col items-center border-b-2 pb-4 mb-4" :style="`border-color: var(--theme-color)`">
                        <template x-if="photoPreview">
                            <img :src="photoPreview" class="w-20 h-20 object-cover rounded-full border-2 mb-3" :style="`border-color: var(--theme-color)`">
                        </template>
                        <h1 class="text-2xl font-bold" style="color: var(--theme-color)" x-text="cv.full_name || 'Nama Anda'"></h1>
                        <p class="text-slate-500 text-sm mt-1" x-text="cv.job_title || 'Posisi / Jabatan'"></p>
                        <div class="flex flex-wrap justify-center gap-3 mt-2 text-xs text-slate-600">
                            <span x-show="cv.email" x-text="'✉ ' + cv.email"></span>
                            <span x-show="cv.phone" x-text="'📞 ' + cv.phone"></span>
                            <span x-show="cv.address" x-text="📍 ' + cv.address"></span>
                            <span x-show="cv.website"><a :href="cv.website" style="color: var(--theme-color)" x-text="'🌐 ' + cv.website"></a></span>
                            <span x-show="cv.linkedin" x-text="'💼 ' + cv.linkedin"></span>
                        </div>
                    </div>

                    {{-- Ringkasan --}}
                    <div x-show="cv.summary" class="mb-4">
                        <h2 class="section-title text-sm font-bold uppercase tracking-wider" style="color: var(--theme-color)">Profil</h2>
                        <p class="text-slate-700 text-xs leading-relaxed" x-text="cv.summary"></p>
                    </div>

                    {{-- Pendidikan --}}
                    <div x-show="cv.educations.length > 0" class="mb-4 break-inside-avoid">
                        <h2 class="section-title text-sm font-bold uppercase tracking-wider" style="color: var(--theme-color)">Pendidikan</h2>
                        <template x-for="edu in cv.educations" :key="edu">
                            <div class="mb-2">
                                <div class="flex justify-between">
                                    <span class="font-semibold text-xs" x-text="edu.institution"></span>
                                    <span class="text-slate-500 text-xs" x-text="(edu.start_year||'') + (edu.end_year ? ' – '+edu.end_year : '')"></span>
                                </div>
                                <div class="text-slate-600 text-xs" x-text="(edu.degree||'') + (edu.field_of_study ? ', '+edu.field_of_study : '')"></div>
                            </div>
                        </template>
                    </div>

                    {{-- Pengalaman --}}
                    <div x-show="cv.experiences.length > 0" class="mb-4">
                        <h2 class="section-title text-sm font-bold uppercase tracking-wider" style="color: var(--theme-color)">Pengalaman Kerja</h2>
                        <template x-for="exp in cv.experiences" :key="exp">
                            <div class="mb-3 break-inside-avoid">
                                <div class="flex justify-between">
                                    <span class="font-semibold text-xs" x-text="exp.position"></span>
                                    <span class="text-slate-500 text-xs" x-text="(exp.start_date||'') + (exp.is_current ? ' – Sekarang' : (exp.end_date ? ' – '+exp.end_date : ''))"></span>
                                </div>
                                <div class="text-xs font-medium" style="color: var(--theme-color)" x-text="exp.company"></div>
                                <p class="text-slate-600 text-xs mt-1" x-text="exp.description"></p>
                            </div>
                        </template>
                    </div>

                    {{-- Proyek --}}
                    <div x-show="cv.projects.length > 0" class="mb-4">
                        <h2 class="section-title text-sm font-bold uppercase tracking-wider" style="color: var(--theme-color)">Proyek</h2>
                        <template x-for="proj in cv.projects" :key="proj">
                            <div class="mb-3 break-inside-avoid">
                                <div class="flex justify-between items-baseline">
                                    <span class="font-semibold text-xs" x-text="proj.project_name"></span>
                                    <a x-show="proj.url" :href="proj.url" style="color: var(--theme-color)" class="text-xs" x-text="proj.url"></a>
                                </div>
                                <p class="text-slate-600 text-xs mt-1" x-text="proj.description"></p>
                            </div>
                        </template>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        {{-- Sertifikasi --}}
                        <div x-show="cv.certifications.length > 0">
                            <h2 class="section-title text-sm font-bold uppercase tracking-wider" style="color: var(--theme-color)">Sertifikasi</h2>
                            <template x-for="cert in cv.certifications" :key="cert">
                                <div class="mb-2 break-inside-avoid text-xs">
                                    <div class="font-semibold" x-text="cert.name"></div>
                                    <div class="text-slate-600">
                                        <span x-text="cert.issuer"></span> 
                                        <span x-show="cert.year" x-text="'- ' + cert.year"></span>
                                    </div>
                                </div>
                            </template>
                        </div>

                        {{-- Bahasa --}}
                        <div x-show="cv.languages.length > 0">
                            <h2 class="section-title text-sm font-bold uppercase tracking-wider" style="color: var(--theme-color)">Bahasa</h2>
                            <ul class="list-disc pl-4 text-xs text-slate-700">
                                <template x-for="lang in cv.languages" :key="lang">
                                    <li><strong x-text="lang.language"></strong> <span x-text="'- ' + lang.level"></span></li>
                                </template>
                            </ul>
                        </div>
                    </div>

                    {{-- Keahlian --}}
                    <div x-show="cv.skills.length > 0" class="mt-4">
                        <h2 class="section-title text-sm font-bold uppercase tracking-wider" style="color: var(--theme-color)">Keahlian</h2>
                        <div class="grid grid-cols-2 gap-3">
                            <template x-for="skill in cv.skills" :key="skill">
                                <div class="break-inside-avoid">
                                    <div class="flex justify-between text-xs mb-1">
                                        <span x-text="skill.skill_name"></span>
                                        <span class="text-slate-500" x-text="skill.level"></span>
                                    </div>
                                    <div class="skill-bar">
                                        <div class="skill-fill" :style="'width:' + skillPercent(skill.level) + '%'"></div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    {{-- Empty state --}}
                    <div x-show="!cv.full_name && cv.educations.length===0 && cv.experiences.length===0 && cv.skills.length===0 && cv.projects.length===0"
                         class="flex flex-col items-center justify-center h-64 text-slate-300">
                        <div class="text-6xl mb-3">📄</div>
                        <p class="text-sm">Isi form di sebelah kiri untuk melihat preview CV Anda</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function cvBuilder() {
    return {
        selectedTemplate: 'classic',
        photoPreview: null,

        cv: {
            full_name: '',
            job_title: '',
            email: '',
            phone: '',
            website: '',
            linkedin: '',
            address: '',
            summary: '',
            theme_color: '#4f46e5',
            is_public: false,
            username: '',
            educations: [],
            experiences: [],
            skills: [],
            projects: [],
            certifications: [],
            languages: []
        },

        init() {
            // Load data dari server jika ada
            @if($cvProfile)
            this.cv = {
                full_name: @json($cvProfile->full_name ?? ''),
                job_title: @json($cvProfile->job_title ?? ''),
                email: @json($cvProfile->email ?? ''),
                phone: @json($cvProfile->phone ?? ''),
                website: @json($cvProfile->website ?? ''),
                linkedin: @json($cvProfile->linkedin ?? ''),
                address: @json($cvProfile->address ?? ''),
                summary: @json($cvProfile->summary ?? ''),
                theme_color: @json($cvProfile->theme_color ?? '#4f46e5'),
                is_public: @json((bool)$cvProfile->is_public),
                username: @json($cvProfile->username ?? ''),
                educations: @json($cvProfile->educations ?? []),
                experiences: @json($cvProfile->experiences ?? []),
                skills: @json($cvProfile->skills ?? []),
                projects: @json($cvProfile->projects ?? []),
                certifications: @json($cvProfile->certifications ?? []),
                languages: @json($cvProfile->languages ?? [])
            };
            @if($cvProfile->photo)
            this.photoPreview = "{{ asset('storage/' . $cvProfile->photo) }}";
            @endif
            @endif
            
            // Restore template pilihan terakhir dari localStorage
            const saved = localStorage.getItem('cv_template');
            if (saved) this.selectedTemplate = saved;
        },

        // Watch perubahan template & simpan ke localStorage
        get watchTemplate() {
            localStorage.setItem('cv_template', this.selectedTemplate);
            return this.selectedTemplate;
        },

        addEducation() {
            this.cv.educations.push({ institution:'', degree:'', field_of_study:'', start_year:'', end_year:'' });
        },

        previewPhoto(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    this.photoPreview = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        },

        addExperience() {
            this.cv.experiences.push({ company:'', position:'', start_date:'', end_date:'', is_current:false, description:'' });
        },

        addSkill() {
            this.cv.skills.push({ skill_name:'', level:'Intermediate' });
        },
        
        addProject() {
            this.cv.projects.push({ project_name:'', url:'', description:'' });
        },
        
        addCertification() {
            this.cv.certifications.push({ name:'', issuer:'', year:'' });
        },
        
        addLanguage() {
            this.cv.languages.push({ language:'', level:'Fluent' });
        },

        skillPercent(level) {
            const map = { Beginner: 25, Intermediate: 50, Advanced: 75, Expert: 100 };
            return map[level] || 50;
        },

        saveDraft() {
            document.getElementById('cvForm').submit();
        }
    }
}
</script>
@endpush
