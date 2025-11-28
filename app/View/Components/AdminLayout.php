<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class AdminLayout extends Component
{
    public $title;

    /**
     * Create a new component instance.
     */
    public function __construct($title = null)
    {
        $this->title = $title ?? 'Admin Panel';
    }

    /**
     * Get the view / contents that represents the component.
     */
    public function render(): View
    {
        // Sửa dòng này để trỏ đến 'components.admin-layout'
        return view('components.admin-layout');
    }
}
