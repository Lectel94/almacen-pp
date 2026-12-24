<?php

namespace App\Livewire;

use App\Models\BugReport;
use App\Mail\BugReportMail;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\App;

class BugReportForm extends Component
{
    use WithFileUploads;

    public $title = '';
    public $description = '';
    public $url = '';
    public $browser = '';
    public $image = null;
    public $temporaryImageUrl = null;
    public $showModal = false;
    public $successMessage = '';

    protected $rules = [
        'title' => 'required|string|min:3|max:255',
        'description' => 'required|string|min:10',
        'url' => 'nullable|url|max:255',
        'browser' => 'nullable|string|max:255',
        'image' => 'nullable|image|max:2048',
    ];

    protected $messages = [];

    public function __construct()
    {
        $this->messages = [
            'title.required' => __('store.title_required'),
            'title.min' => __('store.title_min'),
            'description.required' => __('store.description_required'),
            'description.min' => __('store.description_min'),
            'url.url' => __('store.invalid_url'),
            'image.image' => __('store.invalid_image'),
            'image.max' => __('store.image_max_size'),
        ];
    }

    public function mount()
    {
        $this->url = url()->current();
        $this->browser = $this->getBrowserInfo();
        $this->showModal = false;
        $this->successMessage = '';
    }

    public function openModal()
    {
        $this->resetValidation();
        $this->reset(['title', 'description', 'image', 'temporaryImageUrl', 'successMessage']);
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetValidation();
        $this->reset(['title', 'description', 'image', 'temporaryImageUrl', 'successMessage']);
    }

    public function updatedImage()
    {
        $this->validateOnly('image');
        $this->temporaryImageUrl = $this->image->temporaryUrl();
    }

    public function removeImage()
    {
        $this->image = null;
        $this->temporaryImageUrl = null;
        $this->resetValidation('image');
    }

    public function submit()
    {
        $this->validate();

        $imagePath = null;

        if ($this->image) {
            $imagePath = $this->image->store('bug-reports', 'public');
        }

        // Crear el reporte
        $bugReport = BugReport::create([
            'user_id' => Auth::id(),
            'title' => $this->title,
            'description' => $this->description,
            'url' => $this->url,
            'browser' => $this->browser,
            'image_path' => $imagePath,
            'status' => 'pending',
        ]);

        // Enviar correo al administrador
        try {
            Mail::to('rayfonticiella@gmail.com')->send(new BugReportMail($bugReport));
        } catch (\Exception $e) {
            Log::error('Error al enviar correo de bug report: ' . $e->getMessage());
        }

        // Limpiar formulario
        $this->reset(['title', 'description', 'image', 'temporaryImageUrl']);
        $this->resetValidation();

        // Mostrar mensaje de éxito con traducción
        $this->dispatch('swal', [
            'title' => __('store.success_message'),
            'icon' => 'success',
            'timer' => 4000
        ]);

        // Cerrar el modal después de 3 segundos
        $this->dispatch('report-sent');
    }

    private function getBrowserInfo()
    {
        $userAgent = request()->header('User-Agent');

        if (str_contains($userAgent, 'Chrome')) {
            return 'Chrome';
        } elseif (str_contains($userAgent, 'Firefox')) {
            return 'Firefox';
        } elseif (str_contains($userAgent, 'Safari')) {
            return 'Safari';
        } elseif (str_contains($userAgent, 'Edge')) {
            return 'Edge';
        } elseif (str_contains($userAgent, 'Opera')) {
            return 'Opera';
        }

        return 'Otro';
    }

    protected function getListeners()
    {
        return [
            'closeModal' => 'closeModal',
        ];
    }

    public function render()
    {
        return view('livewire.bug-report-form');
    }
}
