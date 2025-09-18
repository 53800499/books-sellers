<?php
namespace App\View\Components;

use Illuminate\View\Component;

class DynamicTable extends Component
{
    /**
     * The columns configuration.
     *
     * @var array
     */
    public $columns;

    /**
     * The items to display.
     *
     * @var \Illuminate\Support\Collection|array
     */
    public $items;

    /**
     * Create a new component instance.
     *
     * @param array $columns
     * @param \Illuminate\Support\Collection|array $items
     * @return void
     */
    public function __construct($columns = [], $items = [])
    {
        $this->columns = $columns;
        $this->items = $items;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|string
     */
    public function render()
    {
        return view('components.dynamic-table');
    }
}