<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Password;
class UserController extends Controller
{
    use HasRoles;
    public function index(Request $request)
    {
         $period = request()->query('period', 'daily');
        $query = User::query()->with('roles');

        // 1. Search by name, email, or phone number
        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%")
                    ->orWhere('phone_number', 'LIKE', "%{$search}%");
            });
        }

        // 2. Filter by role (Spatie Laravel Permission)
        if ($request->filled('role') && $request->role !== 'all') {
            $role = $request->role;

            $query->whereHas('roles', function ($q) use ($role) {
                $q->where('name', $role);
            });
        }

        // 3. Filter by account status
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // 4. Filter by email verification
        if ($request->verification === 'verified') {
            $query->whereNotNull('email_verified_at');
        } elseif ($request->verification === 'unverified') {
            $query->whereNull('email_verified_at');
        }

        // 5. Filter by registration date
        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }

        // 6. Sorting
        $sort = $request->get('sort', 'newest');

        switch ($sort) {
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;

            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;

            case 'name_desc':
                $query->orderBy('name', 'desc');
                break;

            case 'updated':
                $query->orderBy('updated_at', 'desc');
                break;

            default:
                $query->orderBy('created_at', 'desc');
                break;
        }

        // 7. Pagination
        $users = $query->paginate(15)->withQueryString();

            $period = $request->query('period', 'daily');
            $now = Carbon::now();
            switch ($period) {
                case 'daily':
                    // Last 7 days, including today
                    $start = $now->copy()->subDays(6)->startOfDay();

                    $results = User::where('created_at', '>=', $start)
                        ->selectRaw('DATE(created_at) as period, COUNT(*) as total')
                        ->groupBy('period')
                        ->pluck('total', 'period');

                    $labels = [];
                    $data = [];

                    for ($i = 6; $i >= 0; $i--) {
                        $date = $now->copy()->subDays($i);

                        $key = $date->format('Y-m-d');

                        $labels[] = $date->format('D, M d');
                        $data[] = (int) ($results[$key] ?? 0);
                    }

                    break;

                case 'weekly':
                    // Last 8 weeks, including the current week
                    $start = $now->copy()->startOfWeek()->subWeeks(7);

                    $results = User::where('created_at', '>=', $start)
                        ->selectRaw('YEARWEEK(created_at, 1) as period, COUNT(*) as total')
                        ->groupBy('period')
                        ->pluck('total', 'period');

                    $labels = [];
                    $data = [];

                    for ($i = 7; $i >= 0; $i--) {
                        $week = $now->copy()
                            ->startOfWeek()
                            ->subWeeks($i);

                        $key = (int) $week->format('oW');

                        $labels[] = 'Week of ' . $week->format('M d');
                        $data[] = (int) ($results[$key] ?? 0);
                    }

                    break;

                case 'monthly':
                    // Last 12 months, including the current month
                    $start = $now->copy()->startOfMonth()->subMonths(11);

                    $results = User::where('created_at', '>=', $start)
                        ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as period, COUNT(*) as total")
                        ->groupBy('period')
                        ->pluck('total', 'period');

                    $labels = [];
                    $data = [];

                    for ($i = 11; $i >= 0; $i--) {
                        $month = $now->copy()
                            ->startOfMonth()
                            ->subMonths($i);

                        $key = $month->format('Y-m');

                        $labels[] = $month->format('M Y');
                        $data[] = (int) ($results[$key] ?? 0);
                    }

                    break;

                default:
                    return response()->json([
                        'message' => 'Invalid period selected.'
                    ], 422);
            }
                    $total = array_sum($data);
            return view('admin.users.index', compact('users', 'labels',
                'data',
                'total',
                'period'));
    }

    public function create()
{
    $roles = Role::where('guard_name', 'web')
        ->whereIn('name', ['customer', 'seller', 'admin'])
        ->orderBy('name')
        ->get();

    return view('admin.users.create', compact('roles'));
}

public function store(Request $request)
{
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],

        'email' => [
            'required',
            'email',
            'max:255',
            'unique:users,email',
        ],

        'phone_number' => [
            'nullable',
            'string',
            'max:20',
            'unique:users,phone_number',
        ],

        'password' => [
            'required',
            'string',
            'min:8',
            'confirmed',
        ],

        'role' => [
            'required',
            Rule::exists('roles', 'name')
                ->where('guard_name', 'web'),
            Rule::in(['customer', 'seller', 'admin']),
        ],
    ]);

    try {
        $user = DB::transaction(function () use ($validated) {

            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone_number' => $validated['phone_number'] ?? null,
                'password' => Hash::make($validated['password']),
                'status' => 'Active',
            ]);

            $user->assignRole($validated['role']);

            return $user;
        });

        try {
    $token = Password::broker()->createToken($user);

    $user->sendPasswordResetNotification($token);

    $message = 'User created successfully. Password setup email sent.';

} catch (\Throwable $e) {
    DB::rollBack();

    \Log::error('User creation failed', [
        'message' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine(),
    ]);

    return back()
        ->withInput()
        ->with('error', 'Unable to create user: ' . $e->getMessage());
}

return redirect()
    ->route('admin.users.index')
    ->with('success', $message);

        

    } catch (\Throwable $e) {

        report($e);

        return back()
            ->withInput($request->except('password', 'password_confirmation'))
            ->with('error', 'Unable to create user. Please check your configuration and try again.');
    }
}

public function verifyEmail(User $user)
{
    if ($user->email_verified_at) {
        return back()->with('info', 'This email address is already verified.');
    }

    $user->forceFill([
        'email_verified_at' => now(),
    ])->save();

    return back()->with('success', 'User email verified successfully.');
}

public function suspend(Request $request, User $user)
{
    $validated = $request->validate([
        'reason' => 'required|string|max:2000',
    ]);

    if ($user->id === auth()->id() || $user->hasRole('admin')) {
        return back()->with('error', 'You cannot suspend this account.');
    }

    if ($user->status === 'rejected') {
        return back()->with('error', 'This account has already been rejected.');
    }

    $user->status = 'suspended';
    $user->suspension_reason = $validated['reason'];
    $user->suspended_at = now();
    $user->actioned_by = auth()->id();

    $user->save();

    return redirect()
        ->route('admin.users.index')
        ->with('success', 'User account suspended successfully.');
}

public function reject(Request $request, User $user)
{
    $request->validate([
        'reason' => ['required', 'string', 'max:2000'],
    ]);

    if ($user->hasRole('admin') || $user->id === auth()->id()) {
        return back()->with('error', 'You cannot reject this account.');
    }

    if (!$user->hasRole('seller')) {
        return back()->with('error', 'Only seller accounts can be rejected.');
    }

    $user->status = "rejected";
    $user->rejection_reason = $request->reason;
    $user->actioned_by = auth()->id();
    
    $user->save();

    return back()->with('success', 'Seller account rejected successfully.');
}

public function activate(User $user)
{
   

    if ($user->id === auth()->id() || $user->hasRole('admin')) {
        return back()->with('error', 'You cannot Activate this account.');
    }

    if ($user->status === 'rejected') {
        return back()->with('error', 'This account has already been rejected.');
    }

    $user->status = 'Active';
    
    $user->actioned_by = auth()->id();

    $user->save();

    return redirect()
        ->route('admin.users.index')
        ->with('success', 'User account activated successfully.');
}

   

}