<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(): View
    {
        $statusCounts = Shipment::selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('admin.index', [
            'totalUsers' => User::count(),
            'totalCustomers' => User::where('role', 'customer')->count(),
            'totalOperators' => User::where('role', 'operator')->count(),
            'totalShipments' => Shipment::count(),
            'pendingShipments' => Shipment::where('status', 'CREATED')->count(),
            'inTransitShipments' => Shipment::where('status', 'IN_TRANSIT')->count(),
            'delayedShipments' => Shipment::whereRaw('COALESCE(estimated_arrival_at, expected_arrival_at) > expected_arrival_at')->where('status', '!=', 'DELIVERED')->count(),
            'openExceptions' => ShipmentException::whereHas('shipment')->where('status', '!=', 'RESOLVED')->count(),
            'statusCounts' => $statusCounts,
            'carrierCounts' => Shipment::query()
                ->join('carriers', 'shipments.carrier_id', '=', 'carriers.id')
                ->selectRaw('carriers.name as label, COUNT(*) as total')
                ->groupBy('carriers.name')
                ->orderByDesc('total')
                ->limit(6)
                ->get(),
            'pendingOrders' => Shipment::with(['customer', 'origin', 'destination'])->where('status', 'CREATED')->latest()->limit(6)->get(),
            'recentShipments' => Shipment::with(['customer', 'origin', 'destination'])->latest()->limit(6)->get(),
        ]);
    }

    public function users(): View
    {
        return view('admin.users', ['users' => User::orderBy('name')->paginate(20)]);
    }

    public function createUser(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in(['admin', 'operator', 'customer'])],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
        $user = User::create(['name' => $data['name'], 'email' => $data['email'], 'role' => $data['role'], 'password' => Hash::make($data['password'])]);
        AuditLog::create(['user_id' => $request->user()->id, 'action' => 'user.created', 'entity_type' => User::class, 'entity_id' => $user->id, 'details' => ['role' => $user->role], 'ip_address' => $request->ip()]);

        return back()->with('success', "Akun {$user->email} dibuat dengan peran {$user->role}.");
    }

    public function editUser(User $user): View
    {
        return view('admin.edit-user', compact('user'));
    }

    public function updateUser(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', Rule::in(['admin', 'operator', 'customer'])],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        abort_if($user->is($request->user()) && $data['role'] !== 'admin', 422, 'Peran akun admin yang sedang digunakan tidak dapat diubah.');
        if ($user->role === 'admin' && $data['role'] !== 'admin' && User::where('role', 'admin')->count() <= 1) {
            abort(422, 'Sistem harus memiliki setidaknya satu administrator.');
        }

        $before = $user->only(['name', 'email', 'role']);
        $changes = ['name' => $data['name'], 'email' => $data['email'], 'role' => $data['role']];
        if (! empty($data['password'])) {
            $changes['password'] = Hash::make($data['password']);
        }
        $user->update($changes);
        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => 'user.updated',
            'entity_type' => User::class,
            'entity_id' => $user->id,
            'details' => ['before' => $before, 'after' => $user->only(['name', 'email', 'role']), 'password_changed' => isset($changes['password'])],
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('admin.users')->with('success', "Akun {$user->email} berhasil diperbarui.");
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate(['role' => ['required', Rule::in(['admin', 'operator', 'customer'])]]);
        abort_if($user->is($request->user()), 422, 'Peran akun yang sedang digunakan tidak dapat diubah dari halaman ini.');
        if ($user->role === 'admin' && $data['role'] !== 'admin' && User::where('role', 'admin')->count() <= 1) {
            abort(422, 'Sistem harus memiliki setidaknya satu administrator.');
        }

        $oldRole = $user->role;
        $user->update(['role' => $data['role']]);
        AuditLog::create(['user_id' => $request->user()->id, 'action' => 'user.role_changed', 'entity_type' => User::class, 'entity_id' => $user->id, 'details' => ['from' => $oldRole, 'to' => $user->role], 'ip_address' => $request->ip()]);

        return back()->with('success', "Peran {$user->email} diperbarui menjadi {$user->role}.");
    }

    public function carriers(): View
    {
        return view('admin.carriers', ['carriers' => Carrier::withTrashed()->orderBy('name')->paginate(20)]);
    }

    public function createCarrier(Request $request): RedirectResponse
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:160'], 'code' => ['required', 'alpha_dash', 'max:32', 'unique:carriers,code'], 'contact_email' => ['nullable', 'email'], 'phone' => ['nullable', 'string', 'max:32']]);
        $carrier = Carrier::create($data);
        AuditLog::create(['user_id' => $request->user()->id, 'action' => 'carrier.created', 'entity_type' => Carrier::class, 'entity_id' => $carrier->id, 'details' => ['code' => $carrier->code], 'ip_address' => $request->ip()]);

        return back()->with('success', 'Carrier berhasil ditambahkan.');
    }

    public function toggleCarrier(Request $request, Carrier $carrier): RedirectResponse
    {
        $carrier->update(['is_active' => ! $carrier->is_active]);
        AuditLog::create(['user_id' => $request->user()->id, 'action' => 'carrier.status_changed', 'entity_type' => Carrier::class, 'entity_id' => $carrier->id, 'details' => ['is_active' => $carrier->is_active], 'ip_address' => $request->ip()]);

        return back()->with('success', 'Status carrier diperbarui.');
    }

    public function locations(): View
    {
        return view('admin.locations', ['locations' => Location::withTrashed()->orderBy('name')->paginate(20)]);
    }

    public function createLocation(Request $request): RedirectResponse
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:160'], 'city' => ['nullable', 'string', 'max:100'], 'country' => ['nullable', 'string', 'size:2'], 'latitude' => ['nullable', 'numeric', 'between:-90,90'], 'longitude' => ['nullable', 'numeric', 'between:-180,180']]);
        $location = Location::create($data);
        AuditLog::create(['user_id' => $request->user()->id, 'action' => 'location.created', 'entity_type' => Location::class, 'entity_id' => $location->id, 'details' => ['name' => $location->name], 'ip_address' => $request->ip()]);

        return back()->with('success', 'Lokasi berhasil ditambahkan.');
    }

    public function audit(): View
    {
        return view('admin.audit', ['logs' => AuditLog::with('user')->latest()->paginate(30)]);
    }
}
