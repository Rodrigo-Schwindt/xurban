<?php

namespace App\Livewire;

use Livewire\Component;

class Footer extends Component
{
    public $hasSocialMedia = false;
    public $contactData;

    public function mount()
    {
        $this->contactData = \App\Models\Contact::first();
        $this->hasSocialMedia = $this->contactData &&
            ($this->contactData->insta ||
             $this->contactData->facebook ||
             $this->contactData->linkedin ||
             $this->contactData->youtube);
    }

    public function render()
    {
        return view('livewire.footer');
    }
}
