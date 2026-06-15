<?php

namespace App\Livewire\Project;

use App\Models\PrivateKey;
use App\Models\Project;
use App\Models\Server;
use Livewire\Component;

class Index extends Component
{
    public $projects;

    public $servers;

    public $private_keys;

    public ?array $storage = null;

    public ?array $memory = null;

    public ?string $serverName = null;

    public function mount()
    {
        $this->private_keys = PrivateKey::ownedByCurrentTeamCached();
        $this->projects = Project::ownedByCurrentTeamCached();
        $this->servers = Server::ownedByCurrentTeamCached();

        $firstServer = $this->servers->first();
        if ($firstServer && $firstServer->isFunctional()) {
            $this->serverName = $firstServer->name;

            // Disk usage
            try {
                $raw = instant_remote_process(['df -B1 / --output=size,used,avail,pcent | tail -1'], $firstServer, false);
                $parts = preg_split('/\s+/', trim((string) $raw));
                if (count($parts) >= 4 && is_numeric($parts[0])) {
                    $this->storage = [
                        'total' => (int) $parts[0],
                        'used' => (int) $parts[1],
                        'free' => (int) $parts[2],
                        'percent' => (int) str_replace('%', '', $parts[3]),
                    ];
                }
            } catch (\Throwable $e) {
                $this->storage = null;
            }

            // Memory usage (total + available -> used)
            try {
                $rawMem = instant_remote_process(["free -b | awk '/Mem:/{print \$2\" \"\$7}'"], $firstServer, false);
                $mem = preg_split('/\s+/', trim((string) $rawMem));
                if (count($mem) >= 2 && is_numeric($mem[0]) && (int) $mem[0] > 0) {
                    $total = (int) $mem[0];
                    $available = (int) $mem[1];
                    $used = max(0, $total - $available);
                    $this->memory = [
                        'total' => $total,
                        'used' => $used,
                        'free' => $available,
                        'percent' => (int) round($used / $total * 100),
                    ];
                }
            } catch (\Throwable $e) {
                $this->memory = null;
            }
        }
    }

    public function render()
    {
        return view('livewire.project.index');
    }
}
