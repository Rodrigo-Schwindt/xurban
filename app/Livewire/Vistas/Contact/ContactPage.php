<?php

namespace App\Livewire\Vistas\Contact;

use App\Models\Contact;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.public')]
class ContactPage extends Component
{
    public function render()
    {
        return view('livewire.vistas.contact.contact-page', [
            'contact' => Contact::first(),
        ]);
    }
}
