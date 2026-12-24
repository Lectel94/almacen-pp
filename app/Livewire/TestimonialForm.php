<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use App\Models\Order;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Validation\ValidationException;

class TestimonialForm extends Component
{
    public $rating = 0;
    public $title = '';
    public $content = '';
    public $showModal = false;
    public $showForm = false;
    public $isLoading = false;

    // Definir los IDs de estado que consideramos "completados"
    protected $completedStatusIds = [3]; // Ajusta estos valores según tu configuración

    protected $rules = [
        'rating' => 'required|integer|min:1|max:5',
        'title' => 'required|string|min:10|max:255',
        'content' => 'required|string|min:20|max:1000',
    ];

    protected $messages = [
        'rating.required' => 'store.rating_required',
        'title.required' => 'store.title_required',
        'title.min' => 'store.title_min',
        'content.required' => 'store.content_required',
        'content.min' => 'store.content_min',
    ];

    public function mount()
    {
        // Solo verificar elegibilidad si el usuario está autenticado
        if (Auth::check() && !Auth::user()->declined_testimonial) {
            $this->checkEligibility();
        }



    }

    public function checkEligibility()
    {
        $user = Auth::user();

        // Verificar si ya envió un testimonio recientemente
        $recentTestimonial = Testimonial::where('user_id', $user->id)
            ->where('created_at', '>=', now()->subDays(30))
            ->exists();

        if ($recentTestimonial) {
            return; // No mostrar nada si ya envió testimonio recientemente
        }

        // Verificar si tiene pedidos completados usando status_id
        $hasCompletedOrders = Order::where('user_id', $user->id)
            ->whereIn('status_id', $this->completedStatusIds)
            ->exists();

        if ($hasCompletedOrders) {

            // Mostrar modal después de un delay para mejor UX
            $this->dispatch('show-testimonial-modal');
        }
    }

    public function submitTestimonial()
    {
        $this->isLoading = true;

        try {
            $this->validate();

            Testimonial::create([
                'user_id' => Auth::id(),
                'rating' => $this->rating,
                'title' => $this->title,
                'content' => $this->content,
                'status' => 'pending',
                'ip_address' => request()->ip(),
            ]);

            $this->reset(['rating', 'title', 'content', 'showForm']);
            $this->isLoading = false;

            $this->dispatch('testimonial-added');
            $this->dispatch('swal', [
                'title' => __('store.testimonial_env'),
                'icon' => 'success',
                'timer' => 5000,
            ]);
            //session()->flash('testimonial_success', __('store.testimonial_env'));

        } catch (ValidationException $e) {
            $this->isLoading = false;
            throw $e;
        } catch (\Exception $e) {
            $this->isLoading = false;
            //session()->flash('testimonial_error', __('store.testimonial_error'));
            $this->dispatch('swal', [
                'title' => __('store.testimonial_error'),
                'icon' => 'warning',
                'timer' => 5000,
            ]);
        }
    }

    public function setRating($value)
    {
        $this->rating = $value;
    }

    public function acceptTestimonial()
    {
        $this->showModal = false;
        $this->showForm = true;
    }

    public function declineTestimonial()
    {
        if (Auth::check()) {
           $u=User::find(Auth::user()->id);
           $u->declined_testimonial = true;
           $u->save();
        }
        $this->showModal = false;
    }

    public function closeModal()
    {
        if (Auth::check()) {
           $u=User::find(Auth::user()->id);
           $u->declined_testimonial = true;
           $u->save();
        }
        $this->showModal = false;
    }

    public function getCompletedStatusIds()
    {
        return $this->completedStatusIds;
    }

    public function render()
    {
        return view('livewire.testimonial-form');
    }
}
