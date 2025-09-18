<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class CategoryModal extends Component
{
    public $category;
    public $action;
    public $show;

    /**
     * Crée une nouvelle instance du composant.
     *
     * @param mixed $category Catégorie à éditer (null si ajout)
     * @param string $action URL du formulaire
     * @param string $show Variable AlpineJS pour afficher le modal
     */
    public function __construct($category = null, $action = '#', $show = 'showAddCategory')
    {
        $this->category = $category;
        $this->action = $action;
        $this->show = $show;
    }

    /**
     * Retourne la vue représentant le composant.
     */
    public function render(): View|Closure|string
    {
        return view('components.category-modal');
    }
}
