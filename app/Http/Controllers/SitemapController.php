<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BusinessCategory;
use App\Models\BusinessListing;
use App\Models\Location;
use Illuminate\Support\Facades\Response;

class SitemapController extends Controller
{
    public function index()
    {
        $categories = BusinessCategory::all();
        $locations = Location::all();
        $listings = BusinessListing::where('status', 'approved')->get();

        $content = view('sitemap', compact('categories', 'locations', 'listings'));

        return Response::make($content, 200, [
            'Content-Type' => 'application/xml'
        ]);
    }
}
