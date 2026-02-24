<?php

namespace App\Modules\Auth\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class VerificationController extends Controller
{
    /**
     * Show the email verification notice.
     */
    public function show(Request $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            $dashboardUrl = $request->user()->isSuperAdmin() ? url('/central/dashboard') : url('/dashboard');
            return redirect()->to($dashboardUrl);
        }
        return view('modules.auth.verify-email');
    }

    /**
     * Mark the authenticated user's email address as verified.
     */
    public function verify(Request $request)
    {
        if (! $request->hasValidSignature()) {
            abort(403);
        }

        if ($request->user()->hasVerifiedEmail()) {
            $dashboardUrl = $request->user()->isSuperAdmin() ? url('/central/dashboard') : url('/dashboard');
            return redirect()->to($dashboardUrl);
        }

        if ($request->user()->markEmailAsVerified()) {
            event(new \Illuminate\Auth\Events\Verified($request->user()));
        }

        $dashboardUrl = $request->user()->isSuperAdmin() ? url('/central/dashboard') : url('/dashboard');
        return redirect()->to($dashboardUrl)->with('verified', true);
    }

    /**
     * Resend the email verification notification.
     */
    public function resend(Request $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            $dashboardUrl = $request->user()->isSuperAdmin() ? url('/central/dashboard') : url('/dashboard');
            return redirect()->to($dashboardUrl);
        }

        $request->user()->sendEmailVerificationNotification();

        return back()->with('resent', true);
    }
}
