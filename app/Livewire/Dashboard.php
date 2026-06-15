<?php

namespace App\Livewire;

use App\Models\PrivateKey;
use App\Models\Project;
use App\Models\Server;
use Illuminate\Support\Collection;
use Livewire\Component;

class Dashboard extends Component
{
    public Collection $projects;

    public Collection $servers;

    public Collection $privateKeys;

    public ?int $diskUsage = null;

    public function mount()
    {
        $this->privateKeys = PrivateKey::ownedByCurrentTeamCached();
        $this->servers = Server::ownedByCurrentTeamCached();
        $this->projects = Project::ownedByCurrentTeam()
            ->with(['environments', 'applications', 'services'])
            ->withCount(['postgresqls', 'redis', 'keydbs', 'dragonflies', 'clickhouses', 'mongodbs', 'mysqls', 'mariadbs'])
            ->get();

        $firstServer = $this->servers->first();
        if ($firstServer && $firstServer->isFunctional()) {
            try {
                $disk = $firstServer->getDiskUsage();
                $this->diskUsage = is_numeric($disk) ? (int) $disk : null;
            } catch (\Throwable $e) {
                $this->diskUsage = null;
            }
        }
    }

    public function render()
    {
        return view('livewire.dashboard');
    }
}
