<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class StudentLayout extends Component
{
    /**
     * Get the view / contents that represents the component.
     */
    public function render(): View
    {
        // هنا نخبر لارافيل أن يتوجه لملف الطالب الذي أنشأناه في الخطوة الأولى
        return view('layouts.student');
    }
}