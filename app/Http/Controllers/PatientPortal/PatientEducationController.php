<?php

namespace App\Http\Controllers\PatientPortal;

use App\Http\Controllers\Controller;
use App\Models\EducationArticle;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PatientEducationController extends Controller
{
    public function index(Request $request): View
    {
        $query = EducationArticle::query()
            ->where('status', 'published')
            ->when($request->filled('kategori'), fn ($builder) => $builder->where('kategori', $request->string('kategori')))
            ->latest('published_at');

        return view('patient.education.index', [
            'articles' => $query->paginate(9)->withQueryString(),
            'selectedCategory' => $request->string('kategori')->toString(),
        ]);
    }

    public function show(EducationArticle $article): View
    {
        abort_unless($article->status === 'published', 404);

        return view('patient.education.show', ['article' => $article]);
    }
}
