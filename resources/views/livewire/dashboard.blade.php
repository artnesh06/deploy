<div>
    <x-slot:title>
        Dashboard | Deploy
    </x-slot>
    @if (session('error'))
        <span x-data x-init="$wire.emit('error', '{{ session('error') }}')" />
    @endif

    @php
        $projectCount = $projects->count();
        $applicationCount = $projects->sum(fn ($project) => $project->applications->count());
        $serviceCount = $projects->sum(fn ($project) => $project->services->count());
        $resourceCount = $applicationCount + $serviceCount;
        $databaseCount = $projects->sum(
            fn ($project) => $project->postgresqls_count +
                $project->redis_count +
                $project->keydbs_count +
                $project->dragonflies_count +
                $project->clickhouses_count +
                $project->mongodbs_count +
                $project->mysqls_count +
                $project->mariadbs_count,
        );
        $runningCount = $projects->sum(fn ($project) => $project->applications->filter(fn ($app) => str($app->status ?? '')->startsWith('running'))->count()
            + $project->services->filter(fn ($service) => str($service->status ?? '')->startsWith('running'))->count());
        $firstProject = $projects->first();
        $firstEnvironment = $firstProject?->environments?->first();
        $firstServer = $servers->first();
        $serverMetadata = $firstServer?->server_metadata ?? [];
        $cpuCores = data_get($serverMetadata, 'cpus');
        $memoryBytes = data_get($serverMetadata, 'memory_bytes');
        $osName = data_get($serverMetadata, 'os', 'Unknown host');
        $kernelName = data_get($serverMetadata, 'kernel');
        $archName = data_get($serverMetadata, 'arch');
        $uptimeSince = data_get($serverMetadata, 'uptime_since');
        $uptimeHuman = $uptimeSince ? \Carbon\Carbon::parse($uptimeSince)->diffForHumans(null, true) : null;
        $storageUsage = $diskUsage;
        $storageUsageLabel = $diskUsage !== null ? 'Root filesystem in use on the active host.' : 'Connect disk telemetry';
        $backupState = $databaseCount > 0 ? 'Policy needed' : 'No database';
        $backupTone = $databaseCount > 0 ? 'text-amber-300' : 'text-neutral-400';
        $sslState = $runningCount > 0 ? 'Certificates active' : 'No live route';
        $deployState = $runningCount > 0 ? 'Healthy rollout' : 'Review needed';
        $metricsEnabled = $firstServer?->isMetricsEnabled() ?? false;
        $chartRows = [
            ['label' => 'Projects', 'value' => $projectCount, 'tone' => 'bg-[#ee6c4d]'],
            ['label' => 'Apps', 'value' => $applicationCount, 'tone' => 'bg-[#f4a261]'],
            ['label' => 'Services', 'value' => $serviceCount, 'tone' => 'bg-[#e9c46a]'],
            ['label' => 'Databases', 'value' => $databaseCount, 'tone' => 'bg-[#2a9d8f]'],
            ['label' => 'Live', 'value' => $runningCount, 'tone' => 'bg-[#8ecae6]'],
            ['label' => 'Servers', 'value' => $servers->count(), 'tone' => 'bg-[#adb5bd]'],
        ];
        $chartMax = max(1, collect($chartRows)->max('value'));
    @endphp

    <div class="flex flex-col gap-6">
        <section class="animate-fade-up overflow-hidden rounded-2xl border border-neutral-200 bg-[radial-gradient(circle_at_top_left,_rgba(238,108,77,0.22),_transparent_38%),radial-gradient(circle_at_bottom_right,_rgba(42,157,143,0.18),_transparent_40%),linear-gradient(135deg,_rgba(24,24,27,0.96),_rgba(14,14,16,1))] p-6 text-white shadow-[0_20px_60px_rgba(0,0,0,0.28)] dark:border-coolgray-200">
            <div class="flex flex-col items-center gap-7 text-center">
                {{-- Title: paling atas, gede, rata tengah --}}
                <div>
                    <h1 class="text-4xl font-black tracking-tight text-white sm:text-5xl">Deploy Command Center</h1>
                    <p class="mx-auto max-w-2xl pt-3 text-base leading-7 text-white/65">
                        Repo-first deploys, production health, and the next action you actually need.
                    </p>
                </div>
                {{-- Actions --}}
                <div class="flex w-full max-w-2xl flex-col gap-3">
                    {{-- Primary CTA: Open projects (menonjol) --}}
                    <a class="group flex items-center justify-between gap-3 rounded-xl px-5 py-4 text-base font-bold text-white shadow-[0_10px_30px_rgba(238,108,77,0.35)] transition-all duration-200 hover:-translate-y-0.5 hover:brightness-110"
                        style="background: linear-gradient(135deg, #ee6c4d, #f4a261)"
                        {{ wireNavigate() }} href="{{ route('project.index') }}">
                        <span class="flex items-center gap-3">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12a2.25 2.25 0 0 1 2.25-2.25h15A2.25 2.25 0 0 1 21.75 12v.75m-8.69-6.44-2.12-2.12a1.5 1.5 0 0 0-1.061-.44H4.5A2.25 2.25 0 0 0 2.25 6v12a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9a2.25 2.25 0 0 0-2.25-2.25h-5.379a1.5 1.5 0 0 1-1.06-.44Z" />
                            </svg>
                            Open projects
                        </span>
                        <span class="flex items-center gap-2">
                            <span class="rounded-full bg-black/25 px-2.5 py-0.5 text-sm font-black">{{ $projectCount }}</span>
                            <svg class="h-5 w-5 transition-transform duration-200 group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                            </svg>
                        </span>
                    </a>
                    {{-- Secondary: Paste repo and deploy --}}
                    @can('createAnyResource')
                        @if ($firstProject && $firstEnvironment)
                            <a class="flex items-center justify-center gap-2 rounded-xl border border-white/15 bg-white/5 px-5 py-3 text-sm font-bold text-white transition-colors duration-200 hover:bg-white/10"
                                {{ wireNavigate() }}
                                href="{{ route('project.resource.create', [
                                    'project_uuid' => $firstProject->uuid,
                                    'environment_uuid' => $firstEnvironment->uuid,
                                ]) }}">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                                Paste repo and deploy
                            </a>
                        @endif
                    @endcan
                    {{-- Deploy posture: garis status tipis --}}
                    <div class="flex items-center justify-center gap-2 pt-1 text-sm text-white/65">
                        <span @class([
                            'h-2 w-2 rounded-full',
                            'bg-success live-dot' => $runningCount > 0,
                            'bg-warning' => $runningCount === 0,
                        ])></span>
                        <span class="font-semibold text-white/85">{{ $deployState }}</span>
                        <span class="text-white/35">·</span>
                        <span>{{ $runningCount }} live / {{ $projectCount }} project{{ $projectCount === 1 ? '' : 's' }}</span>
                    </div>
                </div>
            </div>
        </section>

        @php
            $statCards = [
                ['label' => 'CPU', 'value' => $cpuCores ? $cpuCores.' cores' : 'No feed', 'sub' => $metricsEnabled ? 'Live usage ready via Sentinel.' : 'Enable metrics to show live CPU usage.', 'accent' => '#ee6c4d',
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 3v2.25M15 3v2.25M9 18.75V21M15 18.75V21M3 9h2.25M3 15h2.25M18.75 9H21M18.75 15H21M6.75 6.75h10.5v10.5H6.75z"/><rect x="9.75" y="9.75" width="4.5" height="4.5" rx="0.5"/>'],
                ['label' => 'RAM', 'value' => $memoryBytes ? formatBytes($memoryBytes) : 'No feed', 'sub' => $memoryBytes ? 'Installed memory on the active host.' : 'Connect server metadata to show memory size.', 'accent' => '#2a9d8f',
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 8.25h18v6H3zM6 14.25v2.25M10 14.25v2.25M14 14.25v2.25M18 14.25v2.25M6 11.25h.01M9 11.25h.01"/>'],
                ['label' => 'Disk', 'value' => $storageUsage !== null ? $storageUsage.'%' : 'Pending', 'sub' => $storageUsageLabel, 'accent' => '#e9c46a', 'pct' => $storageUsage,
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5V18a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 18V6a2.25 2.25 0 0 1 2.25-2.25H15z"/><circle cx="12" cy="13.5" r="2.25"/>'],
                ['label' => 'DB Size', 'value' => $databaseCount, 'sub' => 'Tracked databases across all active projects.', 'accent' => '#8ecae6',
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 3c4.97 0 9 1.34 9 3s-4.03 3-9 3-9-1.34-9-3 4.03-3 9-3zM21 6v6c0 1.66-4.03 3-9 3s-9-1.34-9-3V6M21 12v6c0 1.66-4.03 3-9 3s-9-1.34-9-3v-6"/>'],
                ['label' => 'Backup', 'value' => $backupState, 'sub' => 'Show last backup size and restore point next.', 'accent' => '#f4a261', 'tone' => $backupTone,
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7.5 3v5.25c0 4.5-3.15 7.5-7.5 9-4.35-1.5-7.5-4.5-7.5-9V6z"/><path stroke-linecap="round" stroke-linejoin="round" d="M9.5 12l1.75 1.75L15 9.75"/>'],
                ['label' => 'SSL / Deploy', 'value' => $sslState, 'sub' => $deployState, 'accent' => '#22c55e',
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V7.5a4.5 4.5 0 0 0-9 0v3M6.75 10.5h10.5A1.5 1.5 0 0 1 18.75 12v6.75a1.5 1.5 0 0 1-1.5 1.5H6.75a1.5 1.5 0 0 1-1.5-1.5V12a1.5 1.5 0 0 1 1.5-1.5z"/>'],
            ];
        @endphp
        <section class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-6">
            @foreach ($statCards as $i => $card)
                <div class="animate-fade-up group rounded-2xl border border-neutral-200 bg-white p-5 text-black shadow-sm transition-all duration-200 hover:-translate-y-1 hover:shadow-lg dark:border-coolgray-200 dark:bg-coolgray-100 dark:text-white"
                    style="animation-delay: {{ $i * 70 }}ms">
                    <div class="flex items-center justify-between">
                        <div class="text-xs font-semibold uppercase tracking-[0.18em] text-neutral-500 dark:text-white/45">{{ $card['label'] }}</div>
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl transition-transform duration-200 group-hover:scale-110" style="background: {{ $card['accent'] }}1f; color: {{ $card['accent'] }}">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">{!! $card['icon'] !!}</svg>
                        </span>
                    </div>
                    @if (is_int($card['value']))
                        <div class="pt-3 text-3xl font-black {{ $card['tone'] ?? '' }}" x-data="{ n: 0 }" x-init="let t = {{ $card['value'] }}, s = Math.max(1, Math.ceil(t / 24)); let iv = setInterval(() => { n += s; if (n >= t) { n = t; clearInterval(iv); } }, 22)" x-text="n">{{ $card['value'] }}</div>
                    @else
                        <div class="pt-3 text-3xl font-black {{ $card['tone'] ?? '' }}">{{ $card['value'] }}</div>
                    @endif
                    @if (isset($card['pct']) && $card['pct'] !== null)
                        <div class="mt-3 h-2 overflow-hidden rounded-full bg-neutral-100 dark:bg-coolgray-200" x-data="{ shown: false }" x-init="$nextTick(() => requestAnimationFrame(() => shown = true))">
                            <div class="h-full rounded-full transition-[width] duration-700 ease-out"
                                style="width: 0%; background: {{ $card['pct'] > 85 ? '#ef4444' : ($card['pct'] > 65 ? '#f4a261' : $card['accent']) }}"
                                :style="shown ? 'width: {{ min(100, max(2, $card['pct'])) }}%' : 'width: 0%'"></div>
                        </div>
                    @endif
                    <div class="pt-2 text-sm text-neutral-500 dark:text-white/60">{{ $card['sub'] }}</div>
                </div>
            @endforeach
        </section>

        <section class="animate-fade-up grid grid-cols-1 gap-6 xl:grid-cols-[1.35fr_0.95fr]" style="animation-delay: 120ms">
            <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-sm transition-all duration-200 hover:shadow-lg dark:border-coolgray-200 dark:bg-coolgray-100">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h3 class="text-2xl font-black">Infrastructure Mix</h3>
                        <div class="pt-1 text-sm text-neutral-500 dark:text-neutral-400">Live snapshot from what Deploy already knows today.</div>
                    </div>
                    <div class="rounded-xl bg-neutral-100 px-3 py-2 text-xs font-semibold uppercase tracking-[0.18em] text-neutral-500 dark:bg-coolgray-200 dark:text-neutral-400">
                        Nullframe-inspired telemetry
                    </div>
                </div>
                <div class="mt-6 space-y-4">
                    @foreach ($chartRows as $row)
                        <div x-data="{ shown: false }" x-init="$nextTick(() => requestAnimationFrame(() => shown = true))">
                            <div class="flex items-center justify-between pb-1 text-sm font-semibold">
                                <span>{{ $row['label'] }}</span>
                                <span x-data="{ n: 0 }" x-init="let t = {{ $row['value'] }}, s = Math.max(1, Math.ceil(t / 20)); let iv = setInterval(() => { n += s; if (n >= t) { n = t; clearInterval(iv); } }, 25)" x-text="n">{{ $row['value'] }}</span>
                            </div>
                            <div class="h-3 overflow-hidden rounded-full bg-neutral-100 dark:bg-coolgray-200">
                                <div class="h-full rounded-full {{ $row['tone'] }} transition-[width] duration-700 ease-out"
                                    :style="shown ? 'width: {{ max(8, ($row['value'] / $chartMax) * 100) }}%' : 'width: 0%'"
                                    style="width: 0%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-8 grid grid-cols-2 gap-3 lg:grid-cols-4">
                    <div class="rounded-xl border border-neutral-200 p-4 dark:border-coolgray-200">
                        <div class="text-xs uppercase tracking-[0.16em] text-neutral-500 dark:text-neutral-400">Projects</div>
                        <div class="pt-2 text-2xl font-black">{{ $projectCount }}</div>
                    </div>
                    <div class="rounded-xl border border-neutral-200 p-4 dark:border-coolgray-200">
                        <div class="text-xs uppercase tracking-[0.16em] text-neutral-500 dark:text-neutral-400">Apps</div>
                        <div class="pt-2 text-2xl font-black">{{ $applicationCount }}</div>
                    </div>
                    <div class="rounded-xl border border-neutral-200 p-4 dark:border-coolgray-200">
                        <div class="text-xs uppercase tracking-[0.16em] text-neutral-500 dark:text-neutral-400">Services</div>
                        <div class="pt-2 text-2xl font-black">{{ $serviceCount }}</div>
                    </div>
                    <div class="rounded-xl border border-neutral-200 p-4 dark:border-coolgray-200">
                        <div class="text-xs uppercase tracking-[0.16em] text-neutral-500 dark:text-neutral-400">Live</div>
                        <div class="pt-2 text-2xl font-black">{{ $runningCount }}</div>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                @php
                    $hostReachable = $firstServer?->settings?->is_reachable && ! ($firstServer?->settings?->force_disabled);
                    $hostSpecs = [
                        ['label' => 'CPU', 'value' => $cpuCores ? $cpuCores.' cores' : '—', 'accent' => '#ee6c4d',
                            'icon' => '<rect x="6.75" y="6.75" width="10.5" height="10.5" rx="1"/><path stroke-linecap="round" d="M9 3v2.25M15 3v2.25M9 18.75V21M15 18.75V21M3 9h2.25M3 15h2.25M18.75 9H21M18.75 15H21"/>'],
                        ['label' => 'Memory', 'value' => $memoryBytes ? formatBytes($memoryBytes) : '—', 'accent' => '#2a9d8f',
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 8.25h18v6H3zM6 14.25v2.25M10 14.25v2.25M14 14.25v2.25M18 14.25v2.25"/>'],
                        ['label' => 'OS', 'value' => $osName ?: '—', 'accent' => '#8ecae6',
                            'icon' => '<circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M3.5 9h17M3.5 15h17M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/>'],
                        ['label' => 'Kernel', 'value' => $kernelName ?: '—', 'accent' => '#f4a261',
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M6 3v4M10 3v4M14 3v4M18 3v4M6 17v4M10 17v4M14 17v4M18 17v4M3 6h4M3 10h4M3 14h4M3 18h4M17 6h4M17 10h4M17 14h4M17 18h4"/><rect x="7" y="7" width="10" height="10" rx="1"/>'],
                        ['label' => 'Arch', 'value' => $archName ?: '—', 'accent' => '#e9c46a',
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 3 3 8l9 5 9-5-9-5zM3 16l9 5 9-5M3 12l9 5 9-5"/>'],
                        ['label' => 'Uptime', 'value' => $uptimeHuman ?: '—', 'accent' => '#22c55e',
                            'icon' => '<circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5V12l3 2"/>'],
                    ];
                @endphp
                <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-sm transition-all duration-200 hover:shadow-lg dark:border-coolgray-200 dark:bg-coolgray-100">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <h3 class="text-xl font-black">Host &amp; VPS</h3>
                            <div class="pt-1 text-sm text-neutral-500 dark:text-neutral-400">{{ $firstServer?->name ?? 'No server connected' }}</div>
                        </div>
                        <span @class([
                            'flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-bold uppercase tracking-[0.16em]',
                            'bg-success/15 text-success' => $hostReachable,
                            'bg-error/15 text-error' => ! $hostReachable,
                        ])>
                            <span @class(['h-2 w-2 rounded-full', 'bg-success live-dot' => $hostReachable, 'bg-error' => ! $hostReachable])></span>
                            {{ $hostReachable ? 'Online' : 'Offline' }}
                        </span>
                    </div>
                    <div class="mt-5 grid grid-cols-2 gap-3">
                        @foreach ($hostSpecs as $spec)
                            <div class="flex items-center gap-3 rounded-xl border border-neutral-200 p-3 dark:border-coolgray-200">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg" style="background: {{ $spec['accent'] }}1f; color: {{ $spec['accent'] }}">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">{!! $spec['icon'] !!}</svg>
                                </span>
                                <div class="min-w-0">
                                    <div class="text-[10px] font-semibold uppercase tracking-[0.16em] text-neutral-500 dark:text-neutral-400">{{ $spec['label'] }}</div>
                                    <div class="truncate text-sm font-bold text-black dark:text-white" title="{{ $spec['value'] }}">{{ $spec['value'] }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @if ($firstServer && $metricsEnabled)
                        <a href="{{ route('server.metrics', ['server_uuid' => $firstServer->uuid]) }}" {{ wireNavigate() }}
                            class="group mt-4 flex items-center justify-between rounded-xl bg-neutral-100 px-4 py-3 transition-colors hover:bg-neutral-200 dark:bg-coolgray-200 dark:hover:bg-coolgray-300">
                            <span class="flex items-center gap-2 text-xs font-bold text-black dark:text-white">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.5 8.25 9l3.75 3 6-6M3 19.5h18"/></svg>
                                View live CPU &amp; RAM graphs
                            </span>
                            <svg class="h-4 w-4 text-neutral-500 transition-transform group-hover:translate-x-1 dark:text-neutral-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                        </a>
                    @else
                        <div class="mt-4 flex items-center justify-between rounded-xl bg-neutral-100 px-4 py-3 dark:bg-coolgray-200">
                            <div class="text-xs font-semibold text-neutral-500 dark:text-neutral-400">Metrics via Sentinel</div>
                            <span class="text-xs font-bold text-neutral-400">Disabled</span>
                        </div>
                    @endif
                </div>

                <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-sm dark:border-coolgray-200 dark:bg-coolgray-100">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <h3 class="text-xl font-black">Deploy Intake</h3>
                            <div class="pt-1 text-sm text-neutral-500 dark:text-neutral-400">Repo-first flow for owner mode.</div>
                        </div>
                        <div class="rounded-full bg-[#2a9d8f]/15 px-3 py-1 text-xs font-bold uppercase tracking-[0.18em] text-[#2a9d8f]">GitHub only</div>
                    </div>
                    @can('createAnyResource')
                        @if ($firstProject && $firstEnvironment)
                            <a class="mt-5 flex flex-col gap-2 rounded-2xl border border-neutral-200 bg-[linear-gradient(135deg,_rgba(238,108,77,0.08),_rgba(42,157,143,0.06))] p-5 transition hover:border-[#ee6c4d] dark:border-coolgray-200"
                                {{ wireNavigate() }}
                                href="{{ route('project.resource.create', [
                                    'project_uuid' => $firstProject->uuid,
                                    'environment_uuid' => $firstEnvironment->uuid,
                                ]) }}">
                                <div class="text-lg font-black">Paste repo, set domain, deploy</div>
                                <div class="text-sm text-neutral-500 dark:text-neutral-400">Drag-and-drop is removed from owner flow. Advanced resource types stay in Pro Mode.</div>
                            </a>
                        @endif
                    @endcan
                </div>
            </div>
        </section>

        <section class="animate-fade-up grid grid-cols-1 gap-6 xl:grid-cols-3" style="animation-delay: 200ms">
            <div class="xl:col-span-2">
                <div class="flex items-center justify-between pb-3">
                    <h3>Projects</h3>
                    <a class="text-sm font-bold hover:underline" {{ wireNavigate() }} href="{{ route('project.index') }}">View all</a>
                </div>
                @if ($projects->count() > 0)
                    <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
                        @foreach ($projects as $project)
                            @php
                                $applications = $project->applications;
                                $services = $project->services;
                                $projectResources = $applications->count() + $services->count();
                                $runningResources = $applications->filter(fn ($app) => str($app->status ?? '')->startsWith('running'))->count()
                                    + $services->filter(fn ($service) => str($service->status ?? '')->startsWith('running'))->count();
                                $firstApp = $applications->first();
                                $projectDbCount =
                                    $project->postgresqls_count +
                                    $project->redis_count +
                                    $project->keydbs_count +
                                    $project->dragonflies_count +
                                    $project->clickhouses_count +
                                    $project->mongodbs_count +
                                    $project->mysqls_count +
                                    $project->mariadbs_count;
                            @endphp
                            <div class="relative flex min-h-52 flex-col rounded-2xl border border-neutral-200 bg-white p-5 shadow-sm transition-all duration-200 hover:-translate-y-1 hover:shadow-lg dark:border-coolgray-200 dark:bg-coolgray-100">
                                <a href="{{ $project->navigateTo() }}" {{ wireNavigate() }} class="absolute inset-0 z-0"></a>
                                <div class="relative z-10 flex items-start justify-between gap-4">
                                    <div class="min-w-0">
                                        <div class="truncate text-xl font-black">{{ $project->name }}</div>
                                        <div class="pt-1 text-sm text-neutral-500 dark:text-neutral-400">
                                            {{ $project->description ?: 'Git deploys, domains, logs, and runtime resources.' }}
                                        </div>
                                    </div>
                                    <div @class([
                                        'shrink-0 rounded-full px-3 py-1 text-xs font-bold uppercase tracking-[0.18em]',
                                        'bg-[#2a9d8f]/15 text-[#2a9d8f]' => $runningResources > 0,
                                        'bg-[#e9c46a]/20 text-[#9c6b00]' => $runningResources === 0 && $projectResources > 0,
                                        'bg-neutral-200 text-neutral-500 dark:bg-coolgray-200 dark:text-neutral-400' => $projectResources === 0,
                                    ])>
                                        {{ $runningResources > 0 ? 'Live' : ($projectResources > 0 ? 'Check' : 'Empty') }}
                                    </div>
                                </div>
                                <div class="relative z-10 mt-6 grid grid-cols-3 gap-3 text-sm">
                                    <div class="rounded-xl bg-neutral-100 p-3 dark:bg-coolgray-200">
                                        <div class="text-[11px] uppercase tracking-[0.16em] text-neutral-500 dark:text-neutral-400">Resources</div>
                                        <div class="pt-1 text-lg font-black">{{ $projectResources }}</div>
                                    </div>
                                    <div class="rounded-xl bg-neutral-100 p-3 dark:bg-coolgray-200">
                                        <div class="text-[11px] uppercase tracking-[0.16em] text-neutral-500 dark:text-neutral-400">DB</div>
                                        <div class="pt-1 text-lg font-black">{{ $projectDbCount }}</div>
                                    </div>
                                    <div class="rounded-xl bg-neutral-100 p-3 dark:bg-coolgray-200">
                                        <div class="text-[11px] uppercase tracking-[0.16em] text-neutral-500 dark:text-neutral-400">Live</div>
                                        <div class="pt-1 text-lg font-black">{{ $runningResources }}</div>
                                    </div>
                                </div>
                                <div class="relative z-10 mt-auto flex flex-wrap gap-4 pt-6 text-sm">
                                    @if ($firstApp?->fqdn)
                                        <a class="font-bold hover:underline" href="{{ str($firstApp->fqdn)->before(',') }}" target="_blank">Open live</a>
                                    @endif
                                    <span>Project detail</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="rounded-2xl border border-dashed border-neutral-300 p-6 dark:border-coolgray-300">
                        <div class="font-black dark:text-warning">No projects found.</div>
                        <div class="pt-1 text-sm text-neutral-600 dark:text-neutral-400">Create a project, then use the repo-first deploy flow.</div>
                    </div>
                @endif
            </div>

            <div>
                <div class="flex items-center justify-between pb-3">
                    <h3>Servers</h3>
                    @if ($servers->count() > 0)
                        <a class="text-sm font-bold hover:underline" {{ wireNavigate() }} href="{{ route('server.index') }}">Manage</a>
                    @endif
                </div>
                <div class="flex flex-col gap-3">
                    @forelse ($servers as $server)
                        <a href="{{ route('server.show', ['server_uuid' => data_get($server, 'uuid')]) }}" {{ wireNavigate() }}
                            @class([
                                'rounded-2xl border bg-white p-4 shadow-sm dark:bg-coolgray-100',
                                'border-neutral-200 dark:border-coolgray-200' => $server->settings->is_reachable && ! $server->settings->force_disabled,
                                'border-red-500' => ! $server->settings->is_reachable || $server->settings->force_disabled,
                            ])>
                            <div class="flex items-center justify-between gap-3">
                                <div>
                                    <div class="font-black">{{ $server->name }}</div>
                                    <div class="text-sm text-neutral-500 dark:text-neutral-400">{{ $server->description }}</div>
                                </div>
                                <div @class([
                                    'h-3 w-3 rounded-full',
                                    'bg-success live-dot' => $server->settings->is_reachable && ! $server->settings->force_disabled,
                                    'bg-error' => ! $server->settings->is_reachable || $server->settings->force_disabled,
                                ])></div>
                            </div>
                            <div class="pt-4 text-xs uppercase tracking-[0.16em] text-neutral-500 dark:text-neutral-400">
                                {{ data_get($server->server_metadata, 'arch') ?: 'No arch data' }}
                                @if (data_get($server->server_metadata, 'os'))
                                    / {{ data_get($server->server_metadata, 'os') }}
                                @endif
                            </div>
                        </a>
                    @empty
                        <div class="rounded-2xl border border-dashed border-neutral-300 p-4 text-sm dark:border-coolgray-300">
                            No servers found yet.
                        </div>
                    @endforelse
                </div>
            </div>
        </section>
    </div>
</div>
