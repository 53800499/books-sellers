<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class BreadcrumbClient extends Component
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
        return view('clientPanel.components.breadcrumb-client');
    }
}