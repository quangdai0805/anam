<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $categoryLabels = __('messages.categories');
        $categories = is_array($categoryLabels) ? $categoryLabels : config('exchanges.categories');

        $exchanges = collect(config('exchanges.exchanges'))
            ->map(fn (array $exchange) => [
                ...$exchange,
                'category_label' => $categories[$exchange['category']] ?? $exchange['category'],
            ]);

        return view('home', [
            'categories' => $categories,
            'exchanges' => $exchanges,
        ]);
    }
}
