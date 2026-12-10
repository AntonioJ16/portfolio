<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\SkillCategory;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    /**
     * Portada: los datos personales vienen de config/portfolio.php
     * y las habilidades y proyectos de la base de datos.
     */
    public function __invoke(): View
    {
        return view('home', [
            'stack' => SkillCategory::ordered()->with('skills')->get(),
            'proyectos' => Project::ordered()->get(),
        ]);
    }
}
