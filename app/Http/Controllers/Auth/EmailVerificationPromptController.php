<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmailVerificationPromptController extends Controller
{
    /**
     * Display the email verification prompt.
     */
    public function __invoke(Request $request): RedirectResponse|View
    {
        return $request->user()->hasVerifiedEmail()
                    ? redirect()->intended(route($this->homeRouteName($request), [], false))
                    : view('auth.verify-email');
    }

    private function homeRouteName(Request $request): string
    {
        return match ($request->user()->role) {
            'admin' => 'admin.dashboard',
            'school_head' => 'head.dashboard',
            default => 'teacher.dashboard',
        };
    }
}
