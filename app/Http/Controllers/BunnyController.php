<?php

namespace App\Http\Controllers;

use App\Models\Bunny;
use Illuminate\View\View;

class BunnyController extends Controller
{
    /**
     * Display the bunny gallery.
     */
    public function index(): View
    {
        return view('bunnies.index', [
            'bunnies' => Bunny::query()->oldest('id')->paginate(9),
        ]);
    }

    /**
     * Display an individual bunny profile page.
     */
    public function show(Bunny $bunny): View
    {
        return view('bunnies.show', [
            'bunny' => $bunny,
        ]);
    }
}
