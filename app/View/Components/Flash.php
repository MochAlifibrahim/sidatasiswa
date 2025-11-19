<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Flash extends Component
{
    /**
     * Milliseconds before auto-hide
     *
     * @var int
     */
    public $timeout;

    /**
     * Create the component instance.
     *
     * @param int $timeout
     * @return void
     */
    public function __construct($timeout = 8000)
    {
        $this->timeout = (int) $timeout;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\View\View|string
     */
    public function render()
    {
        return view('components.flash');
    }
}
