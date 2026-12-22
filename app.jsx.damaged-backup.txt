
<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Customer;
use App\Models\FollowUp;

// Dashboard statistics
Route::get('/dashboard', function () {
    return response()->json([
        'total_customers' => Customer::count(),

        'active_customers' => Customer::where('status', 'active')->count(),

        'pending_reminders' => FollowUp::where('status', 'pending')
            ->whereNotNull('follow_up_at')
            ->where('follow_up_at', '>=', now())
            ->count(),

        'completed_follow_ups' => FollowUp::where('status', 'completed')->count(),
    ]);
});

// Customers
Route::get('/customers', function () {
    return response()->json(Customer::withMax('followUps', 'follow_up_at')->latest()->get());
});

Route::post('/customers', function (Request $request) {
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'company' => 'nullable|string|max:255',
        'email' => 'nullable|email|max:255|unique:customers,email',
        'phone' => 'nullable|string|max:50',
        'address' => 'nullable|string',
        'status' => 'nullable|in:active,inactive',
        'notes' => 'nullable|string',
    ]);

    $customer = Customer::create($validated);

    return response()->json($customer, 201);
});

Route::get('/customers/{customer}', function (Customer $customer) {
    return response()->json($customer);
});

Route::put('/customers/{customer}', function (Request $request, Customer $customer) {
    $validated = $request->validate([
        'name' => 'sometimes|required|string|max:255',
        'company' => 'nullable|string|max:255',
        'email' => 'nullable|email|max:255|unique:customers,email,' . $customer->id,
        'phone' => 'nullable|string|max:50',
        'address' => 'nullable|string',
        'status' => 'nullable|in:active,inactive',
        'notes' => 'nullable|string',
    ]);

    $customer->update($validated);

    return response()->json($customer);
});

Route::delete('/customers/{customer}', function (Customer $customer) {
    $customer->delete();

    return response()->json([
        'message' => 'Customer deleted successfully.',
    ]);
});

// Follow-up history
Route::get('/customers/{customer}/follow-ups', function (Customer $customer) {
    return response()->json(
        $customer->followUps()->latest()->get()
    );
});

Route::post('/customers/{customer}/follow-ups', function (Request $request, Customer $customer) {
    $validated = $request->validate([
        'type' => 'required|in:call,email,meeting,note',
        'description' => 'required|string',
        'follow_up_at' => 'nullable|date',
        'status' => 'nullable|in:pending,completed',
    ]);

    $followUp = $customer->followUps()->create($validated);

    return response()->json($followUp, 201);
});

// Reminders
Route::get('/reminders', function () {
    return response()->json(
        FollowUp::with('customer')
            ->where('status', 'pending')
            ->whereNotNull('follow_up_at')
            ->where('follow_up_at', '>=', now())
            ->orderBy('follow_up_at')
            ->get()
    );
});

// Complete reminder
Route::patch('/follow-ups/{followUp}/complete', function (FollowUp $followUp) {
    $followUp->update([
        'status' => 'completed',
    ]);

    return response()->json($followUp);
});

// Bulk update customer status
Route::patch('/customers/bulk-status', function (Request $request) {
    $validated = $request->validate([
        'ids' => 'required|array|min:1|max:100',
        'ids.*' => 'required|integer|distinct|exists:customers,id',
        'status' => 'required|in:active,inactive',
    ]);

    $updated = Customer::whereIn('id', $validated['ids'])
        ->update(['status' => $validated['status']]);

    return response()->json([
        'message' => 'Customer statuses updated successfully.',
        'updated_count' => $updated,
    ]);
});

// Bulk delete customers
Route::post('/customers/bulk-delete', function (Request $request) {
    $validated = $request->validate([
        'ids' => 'required|array|min:1|max:100',
        'ids.*' => 'required|integer|distinct|exists:customers,id',
    ]);

    $deleted = Customer::whereIn('id', $validated['ids'])->delete();

    return response()->json([
        'message' => 'Customers deleted successfully.',
        'deleted_count' => $deleted,
    ]);
});

