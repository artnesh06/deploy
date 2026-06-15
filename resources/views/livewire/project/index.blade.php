<div>
    <x-slot:title>
        Projects | Deploy
    </x-slot>

    @php
        $projectCount = $projects->count();
        $resourceCount = $projects->sum(fn ($project) => $project->applications->count() + $project->services->count());
        $environmentCount = $projects->sum(fn ($project) => $project->environments->count());
        $liveProjectCount = $projects->filter(function ($project) {
            return $project->applications->contains(fn ($app) => str($app->status ?? '')->startsWith('running'))
                || $project->services->contains(fn ($service) => str($service->status ?? '')->startsWith('running'));
        })->count();
        $firstProject = $projects->first();
        $firstEnvironment = $firstProject?->environments?->first();
        $projectArtThemes = [
            [
                'surface' => 'linear-gradient(135deg, rgba(244,162,97,0.18), rgba(238,108,77,0.08) 45%, rgba(255,255,255,0.02))',
                'orb' => '#ee6c4d',
                'line' => '#f4a261',
                'accent' => '#f7c59f',
            ],
            [
                'surface' => 'linear-gradient(135deg, rgba(129,140,248,0.16), rgba(59,130,246,0.08) 45%, rgba(255,255,255,0.02))',
                'orb' => '#818cf8',
                'line' => '#60a5fa',
                'accent' => '#c4b5fd',
            ],
            [
                'surface' => 'linear-gradient(135deg, rgba(16,185,129,0.16), rgba(34,197,94,0.08) 45%, rgba(255,255,255,0.02))',
                'orb' => '#10b981',
                'line' => '#22c55e',
                'accent' => '#86efac',
            ],
            [
                'surface' => 'linear-gradient(135deg, rgba(236,72,153,0.16), rgba(244,114,182,0.08) 45%, rgba(255,255,255,0.02))',
                'orb' => '#ec4899',
                'line' => '#f472b6',
                'accent' => '#f9a8d4',
            ],
        ];
    @endphp

    <div class="flex flex-col gap-8">
        <section class="rounded-[24px] border border-neutral-200 bg-white p-6 shadow-sm dark:border-coolgray-200 dark:bg-coolgray-100 lg:p-8">
            <div class="flex flex-col gap-6 xl:flex-row xl:items-start xl:justify-between">
                <div class="max-w-3xl">
                    <div class="mb-3 inline-flex items-center gap-2 rounded-full border border-neutral-200 bg-neutral-50 px-3 py-1 text-xs font-semibold uppercase tracking-[0.18em] text-neutral-500 dark:border-coolgray-200 dark:bg-coolgray-200 dark:text-neutral-400">
                        Deploy owner view
                    </div>
                    <h1 class="text-4xl font-semibold tracking-tight text-neutral-950 dark:text-white lg:text-5xl">Projects</h1>
                    <p class="mt-3 max-w-2xl text-base leading-7 text-neutral-500 dark:text-neutral-400">
                        Semua app, API, database, preview, dan domain yang sudah aktif dikelola dari sini. Buat deploy baru pindah ke
                        <span class="font-semibold text-neutral-800 dark:text-neutral-200">New Deploy</span>. Halaman ini fokus untuk pantau, buka, cek, dan atur yang sudah ada.
                    </p>
                </div>

                @can('createAnyResource')
                    <div class="flex flex-wrap items-center gap-3 xl:justify-end">
                        <x-modal-input title="New Project">
                            <x-slot:content>
                                <button type="button"
                                    class="inline-flex h-11 items-center gap-2 rounded-full bg-neutral-950 px-5 text-sm font-semibold text-white transition hover:opacity-90 dark:bg-white dark:text-neutral-950">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                    </svg>
                                    New project
                                </button>
                            </x-slot:content>
                            <livewire:project.add-empty />
                        </x-modal-input>

                        @if ($firstProject && $firstEnvironment)
                            <a {{ wireNavigate() }}
                                href="{{ route('project.resource.create', [
                                    'project_uuid' => $firstProject->uuid,
                                    'environment_uuid' => $firstEnvironment->uuid,
                                ]) }}"
                                class="inline-flex h-11 items-center gap-2 rounded-full border border-neutral-300 bg-white px-5 text-sm font-semibold text-neutral-900 transition hover:border-neutral-500 dark:border-coolgray-300 dark:bg-coolgray-100 dark:text-white dark:hover:border-warning">
                                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2C6.48 2 2 6.48 2 12c0 4.42 2.87 8.17 6.84 9.5.5.09.68-.22.68-.48v-1.69c-2.78.6-3.37-1.34-3.37-1.34-.46-1.16-1.11-1.47-1.11-1.47-.91-.62.07-.6.07-.6 1 .07 1.53 1.03 1.53 1.03.87 1.52 2.34 1.07 2.91.83.09-.65.35-1.09.63-1.34-2.22-.25-4.55-1.11-4.55-4.95 0-1.11.38-2 1.03-2.71-.1-.25-.45-1.29.1-2.64 0 0 .84-.27 2.75 1.02a9.56 9.56 0 0 1 2.5-.33c.85 0 1.71.11 2.5.33 1.91-1.29 2.75-1.02 2.75-1.02.55 1.35.2 2.39.1 2.64.65.71 1.03 1.6 1.03 2.71 0 3.85-2.34 4.7-4.57 4.95.36.31.68.92.68 1.85v2.74c0 .27.18.58.69.48A10.01 10.01 0 0 0 22 12c0-5.52-4.48-10-10-10z" />
                                </svg>
                                Import Git repo
                            </a>
                        @endif
                    </div>
                @endcan
            </div>

            <div class="mt-8 grid grid-cols-1 gap-4 xl:grid-cols-[1.5fr,1fr]">
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">
                    <div class="rounded-[20px] border border-neutral-200 bg-neutral-50 p-5 dark:border-coolgray-200 dark:bg-coolgray-200">
                        <div class="text-xs font-semibold uppercase tracking-[0.16em] text-neutral-500 dark:text-neutral-400">Projects</div>
                        <div class="mt-4 text-4xl font-semibold text-neutral-950 dark:text-white">{{ $projectCount }}</div>
                        <div class="mt-2 text-sm text-neutral-500 dark:text-neutral-400">workspace groups yang siap dipakai</div>
                    </div>
                    <div class="rounded-[20px] border border-neutral-200 bg-neutral-50 p-5 dark:border-coolgray-200 dark:bg-coolgray-200">
                        <div class="text-xs font-semibold uppercase tracking-[0.16em] text-neutral-500 dark:text-neutral-400">Resources</div>
                        <div class="mt-4 text-4xl font-semibold text-neutral-950 dark:text-white">{{ $resourceCount }}</div>
                        <div class="mt-2 text-sm text-neutral-500 dark:text-neutral-400">apps dan services yang terhubung</div>
                    </div>
                    <div class="rounded-[20px] border border-neutral-200 bg-neutral-50 p-5 dark:border-coolgray-200 dark:bg-coolgray-200">
                        <div class="text-xs font-semibold uppercase tracking-[0.16em] text-neutral-500 dark:text-neutral-400">Environments</div>
                        <div class="mt-4 text-4xl font-semibold text-neutral-950 dark:text-white">{{ $environmentCount }}</div>
                        <div class="mt-2 text-sm text-neutral-500 dark:text-neutral-400">production atau preview spaces</div>
                    </div>
                    <div class="rounded-[20px] border border-neutral-200 bg-neutral-50 p-5 dark:border-coolgray-200 dark:bg-coolgray-200">
                        <div class="text-xs font-semibold uppercase tracking-[0.16em] text-neutral-500 dark:text-neutral-400">Live now</div>
                        <div class="mt-4 text-4xl font-semibold text-neutral-950 dark:text-white">{{ $liveProjectCount }}</div>
                        <div class="mt-2 text-sm text-neutral-500 dark:text-neutral-400">project yang punya resource running</div>
                    </div>
                </div>

                <div class="rounded-[24px] border border-neutral-200 bg-[linear-gradient(135deg,#f8fafc,#f5f5f4)] p-5 dark:border-coolgray-200 dark:bg-[linear-gradient(135deg,#171717,#111111)]">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <div class="text-xs font-semibold uppercase tracking-[0.16em] text-neutral-500 dark:text-neutral-400">How it works</div>
                            <div class="mt-2 text-2xl font-semibold text-neutral-950 dark:text-white">Projects vs New Deploy</div>
                            <p class="mt-2 text-sm leading-6 text-neutral-500 dark:text-neutral-400">
                                <span class="font-semibold text-neutral-800 dark:text-neutral-200">Projects</span> buat mantau yang sudah ada.
                                <span class="font-semibold text-neutral-800 dark:text-neutral-200">New Deploy</span> buat nambah resource baru dari repo GitHub.
                            </p>
                        </div>
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white text-neutral-900 shadow-sm dark:bg-coolgray-100 dark:text-white">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 7.5h18M6.75 3h10.5A2.25 2.25 0 0 1 19.5 5.25v13.5A2.25 2.25 0 0 1 17.25 21H6.75A2.25 2.25 0 0 1 4.5 18.75V5.25A2.25 2.25 0 0 1 6.75 3Z" />
                            </svg>
                        </div>
                    </div>
                    <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div class="rounded-[18px] border border-neutral-200 bg-white p-4 dark:border-coolgray-200 dark:bg-coolgray-100">
                            <div class="text-sm font-semibold text-neutral-900 dark:text-white">Projects</div>
                            <div class="mt-1 text-sm text-neutral-500 dark:text-neutral-400">Buka live URL, cek logs, lihat status, ubah settings, dan kelola resource lama.</div>
                        </div>
                        <div class="rounded-[18px] border border-neutral-200 bg-white p-4 dark:border-coolgray-200 dark:bg-coolgray-100">
                            <div class="text-sm font-semibold text-neutral-900 dark:text-white">New Deploy</div>
                            <div class="mt-1 text-sm text-neutral-500 dark:text-neutral-400">Paste repo GitHub, isi domain, env penting, aktifkan auto deploy, lalu jalan.</div>
                        </div>
                    </div>
                </div>
            </div>

            @if ($storage || $memory)
                @php
                    $barColor = fn ($p) => $p > 85 ? '#ef4444' : ($p > 65 ? '#f59e0b' : '#22c55e');
                    $storagePercent = $storage['percent'] ?? 0;
                    $storageColor = $barColor($storagePercent);
                    $memoryColor = $memory ? $barColor($memory['percent']) : '#22c55e';
                @endphp
                <div class="mt-4 rounded-[24px] border border-neutral-200 bg-white p-5 dark:border-coolgray-200 dark:bg-coolgray-100">
                    <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                        <div>
                            <div class="text-xs font-semibold uppercase tracking-[0.16em] text-neutral-500 dark:text-neutral-400">System resources</div>
                            <div class="mt-2 text-2xl font-semibold text-neutral-950 dark:text-white">{{ $serverName ?: 'Primary server' }}</div>
                        </div>
                        <div class="text-sm text-neutral-500 dark:text-neutral-400">Storage dan memory dipakai untuk semua project di server ini.</div>
                    </div>
                    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
                        @if ($storage)
                            <div class="rounded-[20px] border border-neutral-200 bg-neutral-50 p-5 dark:border-coolgray-200 dark:bg-coolgray-200">
                                <div class="flex items-center justify-between gap-4">
                                    <div>
                                        <div class="text-sm font-semibold text-neutral-900 dark:text-white">Storage</div>
                                        <div class="mt-1 text-sm text-neutral-500 dark:text-neutral-400">{{ formatBytes($storage['used']) }} / {{ formatBytes($storage['total']) }}</div>
                                    </div>
                                    <div class="rounded-full px-3 py-1 text-sm font-semibold" style="background-color: {{ $storageColor }}20; color: {{ $storageColor }}">
                                        {{ $storagePercent }}%
                                    </div>
                                </div>
                                <div class="mt-4 h-3 overflow-hidden rounded-full bg-neutral-200 dark:bg-coolgray-300">
                                    <div class="h-full rounded-full transition-[width] duration-700 ease-out" style="width: {{ min(100, max(2, $storagePercent)) }}%; background: {{ $storageColor }}"></div>
                                </div>
                                <div class="mt-3 text-sm text-neutral-500 dark:text-neutral-400">Sisa <span class="font-semibold" style="color: {{ $storageColor }}">{{ formatBytes($storage['free']) }}</span></div>
                            </div>
                        @endif

                        @if ($memory)
                            <div class="rounded-[20px] border border-neutral-200 bg-neutral-50 p-5 dark:border-coolgray-200 dark:bg-coolgray-200">
                                <div class="flex items-center justify-between gap-4">
                                    <div>
                                        <div class="text-sm font-semibold text-neutral-900 dark:text-white">Memory (RAM)</div>
                                        <div class="mt-1 text-sm text-neutral-500 dark:text-neutral-400">{{ formatBytes($memory['used']) }} / {{ formatBytes($memory['total']) }}</div>
                                    </div>
                                    <div class="rounded-full px-3 py-1 text-sm font-semibold" style="background-color: {{ $memoryColor }}20; color: {{ $memoryColor }}">
                                        {{ $memory['percent'] }}%
                                    </div>
                                </div>
                                <div class="mt-4 h-3 overflow-hidden rounded-full bg-neutral-200 dark:bg-coolgray-300">
                                    <div class="h-full rounded-full transition-[width] duration-700 ease-out" style="width: {{ min(100, max(2, $memory['percent'])) }}%; background: {{ $memoryColor }}"></div>
                                </div>
                                <div class="mt-3 text-sm text-neutral-500 dark:text-neutral-400">Sisa <span class="font-semibold" style="color: {{ $memoryColor }}">{{ formatBytes($memory['free']) }}</span></div>
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        </section>

        <section x-data="{ search: '' }" class="flex flex-col gap-5">
            <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h2 class="text-2xl font-semibold text-neutral-950 dark:text-white">All projects</h2>
                    <div class="mt-1 text-sm text-neutral-500 dark:text-neutral-400">Cari nama project, domain, atau environment yang mau lo cek.</div>
                </div>
                <div class="w-full lg:max-w-md">
                    <x-forms.input placeholder="Search projects, domains, environments..." x-model="search" id="null" />
                </div>
            </div>

            @if ($projects->count() > 0)
                <div class="grid grid-cols-1 gap-5 xl:grid-cols-2 2xl:grid-cols-3">
                    @foreach ($projects as $project)
                        @php
                            $applications = $project->applications;
                            $services = $project->services;
                            $projectResources = $applications->count() + $services->count();
                            $runningResources = $applications->filter(fn ($app) => str($app->status ?? '')->startsWith('running'))->count()
                                + $services->filter(fn ($service) => str($service->status ?? '')->startsWith('running'))->count();
                            $firstApp = $applications->first();
                            $firstEnvironment = $project->environments->first();
                            $projectSearch = strtolower($project->name . ' ' . $project->description . ' ' . $applications->pluck('fqdn')->implode(' '));
                            $art = $projectArtThemes[$loop->index % count($projectArtThemes)];
                            $projectInitial = strtoupper(substr($project->name, 0, 1));
                            $statusLabel = $runningResources > 0 ? 'Live' : ($projectResources > 0 ? 'Needs check' : 'Empty');
                        @endphp
                        <article x-show="@js($projectSearch).includes(search.toLowerCase())"
                            class="group relative overflow-hidden rounded-[28px] border border-neutral-200 bg-white shadow-sm transition-all duration-200 hover:-translate-y-1 hover:shadow-lg dark:border-coolgray-200 dark:bg-coolgray-100">
                            <a href="{{ $project->navigateTo() }}" {{ wireNavigate() }} class="absolute inset-0 z-10" aria-label="Open {{ $project->name }}"></a>

                            <div class="relative h-48 overflow-hidden border-b border-neutral-200 dark:border-coolgray-200" style="background: {{ $art['surface'] }}">
                                <div class="absolute -right-10 -top-10 h-32 w-32 rounded-full opacity-90 blur-2xl" style="background: {{ $art['orb'] }}"></div>
                                <div class="absolute bottom-0 left-0 right-0 h-28 opacity-70" style="background: linear-gradient(180deg, transparent, rgba(0,0,0,0.12))"></div>
                                <div class="absolute left-8 top-8 h-16 w-16 rounded-[20px] border border-white/60 bg-white/80 shadow-sm backdrop-blur dark:border-white/10 dark:bg-white/10"></div>
                                <div class="absolute left-16 top-16 h-28 w-28 rounded-full border border-white/40" style="background: {{ $art['accent'] }}22"></div>
                                <div class="absolute right-10 top-12 h-2 w-24 rounded-full" style="background: {{ $art['line'] }}"></div>
                                <div class="absolute right-16 top-20 h-2 w-16 rounded-full bg-white/60"></div>
                                <div class="absolute bottom-12 left-8 h-20 w-40 rounded-[24px] border border-white/40 bg-white/50 backdrop-blur dark:border-white/10 dark:bg-white/5"></div>
                                <div class="absolute bottom-16 left-12 h-3 w-20 rounded-full bg-white/80"></div>
                                <div class="absolute bottom-10 left-12 h-3 w-12 rounded-full bg-white/50"></div>

                                <div class="absolute inset-x-0 top-0 flex items-start justify-between p-6">
                                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white text-lg font-semibold text-neutral-950 shadow-sm dark:bg-coolgray-100 dark:text-white">
                                        {{ $projectInitial }}
                                    </div>
                                    <div @class([
                                        'rounded-full px-3 py-1 text-xs font-semibold backdrop-blur',
                                        'bg-emerald-500/15 text-emerald-600 dark:text-emerald-300' => $runningResources > 0,
                                        'bg-amber-500/15 text-amber-700 dark:text-amber-300' => $runningResources === 0 && $projectResources > 0,
                                        'bg-neutral-900/10 text-neutral-700 dark:bg-white/10 dark:text-neutral-300' => $projectResources === 0,
                                    ])>
                                        {{ $statusLabel }}
                                    </div>
                                </div>
                            </div>

                            <div class="relative z-20 flex flex-col gap-5 p-6">
                                <div>
                                    <div class="text-xs font-semibold uppercase tracking-[0.16em] text-neutral-500 dark:text-neutral-400">Project</div>
                                    <h3 class="mt-2 text-2xl font-semibold text-neutral-950 dark:text-white">{{ $project->name }}</h3>
                                    <p class="mt-2 min-h-12 text-sm leading-6 text-neutral-500 dark:text-neutral-400">
                                        {{ $project->description ?: 'Siap untuk Git deploy, Docker apps, static sites, databases, dan service internal.' }}
                                    </p>
                                </div>

                                <div class="grid grid-cols-3 gap-3">
                                    <div class="rounded-2xl border border-neutral-200 bg-neutral-50 p-3 dark:border-coolgray-200 dark:bg-coolgray-200">
                                        <div class="text-lg font-semibold text-neutral-950 dark:text-white">{{ $projectResources }}</div>
                                        <div class="mt-1 text-xs uppercase tracking-[0.14em] text-neutral-500 dark:text-neutral-400">Resources</div>
                                    </div>
                                    <div class="rounded-2xl border border-neutral-200 bg-neutral-50 p-3 dark:border-coolgray-200 dark:bg-coolgray-200">
                                        <div class="text-lg font-semibold text-neutral-950 dark:text-white">{{ $runningResources }}</div>
                                        <div class="mt-1 text-xs uppercase tracking-[0.14em] text-neutral-500 dark:text-neutral-400">Running</div>
                                    </div>
                                    <div class="rounded-2xl border border-neutral-200 bg-neutral-50 p-3 dark:border-coolgray-200 dark:bg-coolgray-200">
                                        <div class="text-lg font-semibold text-neutral-950 dark:text-white">{{ $project->environments->count() }}</div>
                                        <div class="mt-1 text-xs uppercase tracking-[0.14em] text-neutral-500 dark:text-neutral-400">Envs</div>
                                    </div>
                                </div>

                                <div class="flex flex-wrap items-center gap-3 text-sm font-semibold">
                                    @if ($firstApp?->fqdn)
                                        <a class="relative z-20 inline-flex items-center gap-2 rounded-full border border-neutral-300 px-4 py-2 text-neutral-900 transition hover:border-neutral-500 dark:border-coolgray-300 dark:text-white dark:hover:border-warning"
                                            href="{{ str($firstApp->fqdn)->before(',') }}" target="_blank">
                                            Open live
                                        </a>
                                    @endif

                                    @if ($firstEnvironment)
                                        <a class="relative z-20 inline-flex items-center gap-2 rounded-full border border-neutral-300 px-4 py-2 text-neutral-900 transition hover:border-neutral-500 dark:border-coolgray-300 dark:text-white dark:hover:border-warning"
                                            {{ wireNavigate() }}
                                            href="{{ route('project.resource.index', [
                                                'project_uuid' => $project->uuid,
                                                'environment_uuid' => $firstEnvironment->uuid,
                                            ]) }}">
                                            Deploys
                                        </a>
                                    @endif

                                    @can('update', $project)
                                        <a class="relative z-20 inline-flex items-center gap-2 rounded-full border border-neutral-300 px-4 py-2 text-neutral-900 transition hover:border-neutral-500 dark:border-coolgray-300 dark:text-white dark:hover:border-warning"
                                            {{ wireNavigate() }}
                                            href="{{ route('project.edit', ['project_uuid' => $project->uuid]) }}">
                                            Settings
                                        </a>
                                    @endcan
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="rounded-[24px] border border-dashed border-neutral-300 bg-white p-8 text-center dark:border-coolgray-300 dark:bg-coolgray-100">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-neutral-100 text-neutral-700 dark:bg-coolgray-200 dark:text-neutral-300">
                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-.99-2.385l-5.25-5.25a3.375 3.375 0 0 0-2.385-.99H6.75A2.25 2.25 0 0 0 4.5 5.25v13.5A2.25 2.25 0 0 0 6.75 21h10.5a2.25 2.25 0 0 0 2.25-2.25V14.25Z" />
                        </svg>
                    </div>
                    <div class="mt-4 text-2xl font-semibold text-neutral-950 dark:text-white">Belum ada project</div>
                    <div class="mt-2 text-sm text-neutral-500 dark:text-neutral-400">Bikin project dulu, lalu lanjut import repo dari halaman New Deploy.</div>
                    <div class="mt-5 flex items-center justify-center gap-2">
                        <x-modal-input buttonTitle="New project" title="New Project">
                            <livewire:project.add-empty />
                        </x-modal-input>
                        <a class="underline dark:text-white" href="{{ route('onboarding') }}" {{ wireNavigate() }}>Open onboarding</a>
                    </div>
                </div>
            @endif
        </section>
    </div>
</div>
