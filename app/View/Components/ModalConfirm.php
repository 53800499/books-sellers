<?php

namespace App\View\Components;

use Illuminate\View\Component;

class ModalConfirm extends Component
{
    public $title;
    public $message;
    public $confirmText;
    public $cancelText;
    public $action;

    public function __construct($title = 'Confirmation', $message = 'Êtes-vous sûr ?', $confirmText = 'Confirmer', $cancelText = 'Annuler', $action = '#')
    {
        $this->title = $title;
        $this->message = $message;
        $this->confirmText = $confirmText;
        $this->cancelText = $cancelText;
        $this->action = $action;
    }

    public function render()
    {
        return view('components.modal-confirm');
    }
}