<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class UserController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $query = User::query()->withCount('publications')->orderBy('id');

        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('department', 'like', "%{$search}%");
            });
        }

        if ($role = $request->query('role')) {
            if ($role !== 'all') {
                $query->where('role', User::mapLabelToRole($role));
            }
        }

        if ($status = $request->query('status')) {
            if ($status !== 'all') {
                $query->where('status', $status);
            }
        }

        $users = $query->get();

        $roleCounts = [
            'admin' => User::where('role', User::ROLE_ADMIN)->count(),
            'personnel' => User::where('role', User::ROLE_PERSONNEL)->count(),
            'contributor' => User::where('role', User::ROLE_CONTRIBUTOR)->count(),
            'student' => User::where('role', User::ROLE_STUDENT)->count(),
        ];

        if ($request->expectsJson()) {
            return response()->json([
                'data' => $users->map->toFrontendArray(),
                'roleCounts' => $roleCounts,
            ]);
        }

        return view('users.index', compact('users', 'roleCounts'));
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['nullable', 'string', 'min:8'],
            'role' => ['required', 'string'],
            'department' => ['required', 'string', 'max:255'],
            'student_or_employee_id' => ['nullable', 'string', 'max:50'],
        ]);

        $nextNumber = (User::max('id') ?? 0) + 1;

        $user = User::create([
            'user_code' => 'USR-' . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT),
            'name' => $validated['name'],
            'short_name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password'] ?? 'Chmsu@2026'),
            'role' => User::mapLabelToRole($validated['role']),
            'department' => $validated['department'],
            'student_or_employee_id' => $validated['student_or_employee_id'] ?? null,
            'status' => 'Active',
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Institutional user registered successfully.',
                'data' => $user->toFrontendArray(),
            ], 201);
        }

        return redirect()->route('users.index')->with('success', 'User account created.');
    }

    public function update(Request $request, User $user): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => ['sometimes', 'required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['sometimes', 'required', 'string'],
            'department' => ['sometimes', 'required', 'string', 'max:255'],
            'status' => ['sometimes', 'in:Active,Inactive'],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        if (isset($validated['role'])) {
            $validated['role'] = User::mapLabelToRole($validated['role']);
        }

        if (! empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'User account updated.',
                'data' => $user->fresh()->loadCount('publications')->toFrontendArray(),
            ]);
        }

        return redirect()->route('users.index')->with('success', 'User updated.');
    }

    public function toggleStatus(Request $request, User $user): JsonResponse|RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return response()->json(['message' => 'You cannot deactivate your own active administrator account.'], 422);
        }

        $user->update([
            'status' => $user->status === 'Active' ? 'Inactive' : 'Active',
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "Account status updated to {$user->status}.",
                'data' => $user->loadCount('publications')->toFrontendArray(),
            ]);
        }

        return back()->with('success', "Account status updated to {$user->status}.");
    }

    public function destroy(Request $request, User $user): JsonResponse|RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'You cannot delete your own account.'], 422);
            }

            return back()->withErrors(['user' => 'You cannot delete your own account.']);
        }

        $user->delete();

        if ($request->expectsJson()) {
            return response()->json(['message' => 'User deleted successfully.']);
        }

        return redirect()->route('users.index')->with('success', 'User deleted.');
    }

    public function exportCsv(): StreamedResponse
    {
        $filename = 'SIPMS_Users_Directory_' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['ID', 'Name', 'Email', 'Role', 'Department', 'Status', 'Publications']);

            User::withCount('publications')->orderBy('id')->chunk(200, function ($rows) use ($out) {
                foreach ($rows as $u) {
                    fputcsv($out, [
                        $u->user_code,
                        $u->name,
                        $u->email,
                        $u->role_label,
                        $u->department,
                        $u->status,
                        $u->publications_count,
                    ]);
                }
            });

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
