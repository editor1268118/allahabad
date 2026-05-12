<?php

namespace App\View\Components;

use Illuminate\View\Component;
use App\Models\NewsCategory;

class NewsFooter extends Component
{
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        $categories = NewsCategory::limit(6)->get();
        $data = array("categories"=>$categories);
        return view('components.news-footer',$data);
    }
}
