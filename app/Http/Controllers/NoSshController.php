<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View as ViewFactory;
use Illuminate\View\View;

/**
 * Hidden asprak guide: PIN screen, then a page that fills the T2–T7 commands in the browser.
 * Student data never reaches the server; only the PIN is posted. The guide views are not in git (see config/asprak.php).
 */
class NoSshController extends Controller
{
    public function show(Request $request): View
    {
        $this->ensureEnabled();

        $unlocked = $request->session()->get('asprak_until', 0) > now()->timestamp;

        return view($unlocked ? 'no-ssh::guide' : 'no-ssh.pin');
    }

    public function unlock(Request $request): RedirectResponse
    {
        $this->ensureEnabled();

        $pin = (string) $request->input('pin', '');

        if (! hash_equals(config('asprak.pin'), $pin)) {
            return back()->withErrors(['pin' => 'PIN salah.']);
        }

        $request->session()->regenerate();
        $request->session()->put('asprak_until', now()->addMinutes(config('asprak.unlock_minutes'))->timestamp);

        return redirect()->route('no-ssh');
    }

    public function lock(Request $request): RedirectResponse
    {
        $request->session()->forget('asprak_until');

        return redirect()->route('no-ssh');
    }

    private function ensureEnabled(): void
    {
        abort_if(config('asprak.pin') === '' || ! is_file(config('asprak.guide_path').'/guide.blade.php'), 404);

        ViewFactory::addNamespace('no-ssh', config('asprak.guide_path'));
    }
}
