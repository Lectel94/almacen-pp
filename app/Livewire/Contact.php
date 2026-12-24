<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Mail;
use Livewire\Component;

class Contact extends Component
{

    // Propiedades del formulario
    public $name = '';
    public $email = '';
    public $message = '';

    // Validaciones
    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'message' => 'required|string|max:2000',
    ];

    // Enviar formulario
    public function send()
    {
         // Validar datos
            $this->validate();
        // Intentar validar y enviar, capturando cualquier error
        try {


            // Aquí puedes enviar email, guardar en base, etc.
            // Ejemplo enviando email
            Mail::send('Store.emails.contact', [
                'name' => $this->name,
                'email' => $this->email,
                'messageContent' => $this->message,
            ], function ($mail) {
                $mail->to('rayfonticiella@gmail.com') // cambiar por tu dirección
                    ->subject(__('store.nuevo_mens_contacto'));
            });

            // Limpiar formulario después del envío
            $this->reset(['name', 'email', 'message']);

            // Mostrar mensaje de éxito
            session()->flash('success', __('store.mens_enviado_exito'));

            // Opcional: devolver un valor o señal de éxito
            //return true;
        } catch (\Throwable $e) {
            // Registrar el error para depuración
            // Si tienes un logger, úsalo
            // logger()->error('Error al enviar el formulario de contacto: '.$e->getMessage(), [
            //     'exception' => $e
            // ]);

            // Enviar mensaje de error al usuario
            session()->flash('error', __('store.mens_error_envio') ?? 'Se produjo un error al enviar. Por favor, inténtalo de nuevo.');

            // Si quieres conservar el formulario con datos ingresados, evita resetear aquí.
            // Opcional: asignar un mensaje de error específico
            // $this->errorMessages['send'] = $e->getMessage();

            //return false;
        }
    }


    public function render()
    {
        return view('livewire.contact');
    }
}
