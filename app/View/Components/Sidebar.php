<?php

namespace App\View\Components;

use Illuminate\View\Component;
use App\Models\Blog;

class Sidebar extends Component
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
    public function render(): View|Closure|string
    {
        $recents = Blog::orderBy("id","desc")->limit(3)->get();
        $data = array(
            "recents"=>$recents
        );
        return view('components.sidebar',$data);
    }
}
