<?php

namespace App\Livewire\Admin;

use App\Models\BugReport;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Storage;

class BugReports extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';
    public $selectedReport = null;
    public $showDetailsModal = false; // Cambiar nombre para evitar conflicto
    public $showImageModal = false;
    public $adminNotes = '';
    public $newStatus = '';

    protected $queryString = ['search', 'statusFilter'];

    public function mount()
    {
        $this->newStatus = 'pending';
        $this->showDetailsModal = false; // Inicializar como false
        $this->showImageModal = false;
    }

    public function viewDetails($reportId)
    {
        $this->selectedReport = BugReport::with('user')->find($reportId);
        $this->adminNotes = $this->selectedReport->admin_notes;
        $this->newStatus = $this->selectedReport->status;
        $this->showDetailsModal = true;
    }

    public function updateReport()
    {
        if ($this->selectedReport) {
            $this->selectedReport->update([
                'status' => $this->newStatus,
                'admin_notes' => $this->adminNotes,
            ]);

            session()->flash('message', 'Reporte actualizado correctamente');
            $this->showDetailsModal = false;
            $this->selectedReport = null;
        }
    }

    public function deleteReport($reportId)
    {
        $report = BugReport::find($reportId);
        if ($report) {
            // Eliminar la imagen asociada si existe
            if ($report->image_path && Storage::disk('public')->exists($report->image_path)) {
                Storage::disk('public')->delete($report->image_path);
            }
            $report->delete();
            session()->flash('message', 'Reporte eliminado correctamente');
        }
    }

    public function viewImage()
    {
        $this->showImageModal = true;
    }

    public function closeDetailsModal()
    {
        $this->showDetailsModal = false;
        $this->selectedReport = null;
    }

    public function closeImageModal()
    {
        $this->showImageModal = false;
    }

    public function render()
    {
        $reports = BugReport::with('user')
            ->when($this->search, function($query) {
                $query->where('title', 'like', '%' . $this->search . '%')
                      ->orWhere('description', 'like', '%' . $this->search . '%')
                      ->orWhereHas('user', function($q) {
                          $q->where('name', 'like', '%' . $this->search . '%')
                            ->orWhere('email', 'like', '%' . $this->search . '%');
                      });
            })
            ->when($this->statusFilter, function($query) {
                $query->where('status', $this->statusFilter);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.admin.bug-reports', [
            'reports' => $reports,
            'statuses' => ['pending', 'in_progress', 'resolved', 'closed']
        ]);
    }
}
