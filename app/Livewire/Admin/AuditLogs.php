<?php
// app/Livewire/Admin/AuditLogs.php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Support\Facades\Response;
use Carbon\Carbon;

class AuditLogs extends Component
{
    use WithPagination;

    public $search = '';
    public $actionFilter = '';
    public $userFilter = '';
    public $dateFrom = '';
    public $dateTo = '';
    public $perPage = 20;

    protected $queryString = [
        'search' => ['except' => ''],
        'actionFilter' => ['except' => ''],
        'userFilter' => ['except' => ''],
        'dateFrom' => ['except' => ''],
        'dateTo' => ['except' => ''],
    ];

    protected $listeners = [
        'refreshLogs' => '$refresh'
    ];

    public function mount()
    {
        // Aumentar límites para descargas grandes
        set_time_limit(0);
        ini_set('memory_limit', '512M');
    }

    public function render()
    {
        $logs = $this->getLogsQuery()
            ->paginate($this->perPage);

        $users = User::whereIn('id', AuditLog::distinct()->pluck('user_id'))
            ->get(['id', 'name', 'email']);

        $actions = AuditLog::distinct()->pluck('action');

        return view('livewire.admin.audit-logs', compact('logs', 'users', 'actions'));
    }

    /**
     * Obtiene la consulta base para los logs
     */
    protected function getLogsQuery()
    {
        return AuditLog::with('user')
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('description', 'like', '%' . $this->search . '%')
                      ->orWhere('model_type', 'like', '%' . $this->search . '%')
                      ->orWhere('ip_address', 'like', '%' . $this->search . '%')
                      ->orWhereHas('user', function ($userQuery) {
                          $userQuery->where('name', 'like', '%' . $this->search . '%')
                                   ->orWhere('email', 'like', '%' . $this->search . '%');
                      });
                });
            })
            ->when($this->actionFilter, function ($query) {
                $query->where('action', $this->actionFilter);
            })
            ->when($this->userFilter, function ($query) {
                $query->where('user_id', $this->userFilter);
            })
            ->when($this->dateFrom && $this->dateTo, function ($query) {
                $query->whereBetween('created_at', [
                    $this->dateFrom . ' 00:00:00',
                    $this->dateTo . ' 23:59:59'
                ]);
            })
            ->when($this->dateFrom && !$this->dateTo, function ($query) {
                $query->where('created_at', '>=', $this->dateFrom . ' 00:00:00');
            })
            ->when($this->dateTo && !$this->dateFrom, function ($query) {
                $query->where('created_at', '<=', $this->dateTo . ' 23:59:59');
            })
            ->orderBy('created_at', 'desc');
    }

    /**
     * Cuenta los logs que coinciden con los filtros
     */
    public function countFilteredLogs()
    {
        return $this->getLogsQuery()->count();
    }

    /**
     * Redirige a la ruta de descarga de logs filtrados
     */
    public function downloadFilteredLogs()
    {
        $totalLogs = $this->countFilteredLogs();

        if ($totalLogs === 0) {
            session()->flash('error', 'No hay logs que coincidan con los filtros aplicados.');
            return;
        }

        // Guardar los filtros en la sesión para usarlos en la ruta de descarga
        session([
            'download_filters' => [
                'search' => $this->search,
                'actionFilter' => $this->actionFilter,
                'userFilter' => $this->userFilter,
                'dateFrom' => $this->dateFrom,
                'dateTo' => $this->dateTo,
            ]
        ]);

        // Redirigir a la ruta de descarga
        return redirect()->route('audit-logs.download-filtered');
    }

    /**
     * Redirige a la ruta de descarga de logs antiguos
     */
    public function deleteOldLogsWithBackup()
    {
        $months = 3;
        $cutoffDate = now()->subMonths($months);
        $oldLogsCount = AuditLog::where('created_at', '<', $cutoffDate)->count();

        if ($oldLogsCount === 0) {
            session()->flash('message', "No hay logs antiguos para eliminar.");
            $this->dispatch('refreshLogs');
            return;
        }

        // Guardar la fecha de corte en la sesión
        session(['old_logs_cutoff_date' => $cutoffDate]);

        // Redirigir a la ruta de descarga
        return redirect()->route('audit-logs.download-old');
    }

    /**
     * Elimina los logs antiguos después de confirmar
     */
    public function confirmDeleteOldLogs()
    {
        $cutoffDate = now()->subMonths(3);
        $deletedCount = AuditLog::where('created_at', '<', $cutoffDate)->delete();

        session()->flash('message', "Se eliminaron {$deletedCount} logs antiguos correctamente.");
        $this->dispatch('refreshLogs');
    }

    /**
     * Elimina los logs antiguos sin backup
     */
    public function deleteOldLogs()
    {
        $cutoffDate = now()->subMonths(3);
        $deletedCount = AuditLog::where('created_at', '<', $cutoffDate)->delete();

        session()->flash('message', "Se eliminaron {$deletedCount} logs antiguos correctamente.");
        $this->dispatch('refreshLogs');
    }

    /**
     * Limpia el User Agent para evitar problemas en CSV
     */
    protected function cleanUserAgent($userAgent)
    {
        return preg_replace('/[\x00-\x1F\x7F-\x9F]/u', '', $userAgent);
    }

    /**
     * Formatea JSON para CSV
     */
    protected function formatJsonForCsv($data)
    {
        if (empty($data)) {
            return '';
        }

        if (is_string($data)) {
            $data = json_decode($data, true);
        }

        if (is_array($data)) {
            $formatted = [];
            foreach ($data as $key => $value) {
                if (is_array($value)) {
                    $value = json_encode($value, JSON_UNESCAPED_UNICODE);
                }
                $formatted[] = $key . ': ' . $value;
            }
            return implode('; ', $formatted);
        }

        return (string) $data;
    }

    // Métodos para resetear paginación cuando cambien los filtros
    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedActionFilter()
    {
        $this->resetPage();
    }

    public function updatedUserFilter()
    {
        $this->resetPage();
    }

    public function updatedDateFrom()
    {
        $this->resetPage();
    }

    public function updatedDateTo()
    {
        $this->resetPage();
    }

    public function updatedPerPage()
    {
        $this->resetPage();
    }

    public function resetFilters()
    {
        $this->reset(['search', 'actionFilter', 'userFilter', 'dateFrom', 'dateTo']);
        $this->resetPage();
    }
}
