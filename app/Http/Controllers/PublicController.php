<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PublicController extends Controller
{
    
    private $service = [
        ['name'=> 'Sviluppo Web', 'slug' => 'sviluppo-web', 'description' => 'lorem ipsum'],
        ['name'=> 'UI/UX design', 'slug' => 'uiux', 'description' => 'lorem ipsum'],
        ['name'=> 'Hosting', 'slug' => 'hosting', 'description' => 'lorem ipsum'],
        ];
        
        
        
        public function homepage()
        {
            $title ="Benvenuto";
            $services = $this->service;
            
            return view('welcome', compact('title', 'services'));
        

    
    }

    public function serviceDetail($slug)
    {
        foreach ($this->service as $service) {
            if ($service['slug'] == $slug) {
                return view('service-detail', compact('service'));
            }
        }

        abort(404);
    }
}
