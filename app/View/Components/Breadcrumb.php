<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Breadcrumb extends Component
{
    public $title;
    public $homeUrl;

    public function __construct($title, $homeUrl = '/')
    {
        $this->title = $title;
        $this->homeUrl = $homeUrl;
    }

    public function render()
    {
        return view('adminPanel.components.breadcrumb');
    }
}