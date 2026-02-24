<?php

namespace App\Modules\SuperAdmin\Presentation\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Subscription;

class SubscriptionController extends Controller
{
    /**
     * Display a listing of subscriptions across all tenants.
     */
    public function index(Request $request)
    {
        $query = Subscription::with(['school', 'plan']);

        if ($request->filled('school')) {
            $query->whereHas('school', function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->school}%");
            });
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $subscriptions = $query->latest('starts_at')->paginate(10)->appends($request->all());

        return view('superadmin.subscriptions.index', compact('subscriptions'));
    }

    /**
     * Display the specified subscription.
     */
    public function show(Subscription $subscription)
    {
        $subscription->load(['school', 'plan']);
        return view('superadmin.subscriptions.show', compact('subscription'));
    }

    /**
     * Manually change the status of a subscription (e.g. Cancel)
     */
    public function update(Request $request, Subscription $subscription)
    {
        $validated = $request->validate([
            'status' => 'required|in:active,canceled,past_due,trialing'
        ]);

        $subscription->update([
            'status' => $validated['status'],
        ]);

        // Logic to suspend specific school access should be triggered here if status is canceled

        return redirect()->back()->with('success', 'Subscription status updated successfully.');
    }
}
