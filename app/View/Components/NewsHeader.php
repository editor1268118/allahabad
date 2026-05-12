<?php

namespace App\View\Components;
use App\Models\NewsCategory ;
use Illuminate\View\Component;
use Carbon\Carbon;


class NewsHeader extends Component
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
        $categories = NewsCategory::all();
        $currentDateTime = Carbon::now('Asia/Kolkata');
      // Format the datetime in 12-hour format with AM/PM
        $currentDateTimeFormatted = $currentDateTime->format('Y-m-d h:i:s A');
        $data = array("categories"=>$categories,"currentDateTime"=>$currentDateTime,"currentDateTimeFormatted"=>$currentDateTimeFormatted);
        return view('components.news-header',$data);
    }
}