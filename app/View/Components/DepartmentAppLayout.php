<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class DepartmentAppLayout extends Component
{
    /**
     * Get the view / contents that represents the component.
     */
    public function render(): View
    {
        return view('department.layouts.app');
    }
}
