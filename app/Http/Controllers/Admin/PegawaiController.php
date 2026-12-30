<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\StorePegawaiRequest;
use App\Http\Requests\UpdatePegawaiRequest;
use App\Models\Tim;
use App\Models\User;
use App\Services\MasterDataUsageService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class PegawaiController extends Controller
{
    /**
     * Display a paginated list of employees.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('cari', ''));
        $timId = $request->integer('tim');
        $statusKepegawaian = $this->allowedFilter($request, 'status_kepegawaian', ['PNS', 'PPPK']);
        $role = $this->allowedFilter($request, 'role', array_column(Role::cases(), 'value'));
        $statusAkun = $this->allowedFilter($request, 'status_akun', ['aktif', 'nonaktif']);

        $pegawai = User::query()
            ->with('tim')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('nip', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('jabatan', 'like', "%{$search}%")
                        ->orWhere('unit_kerja', 'like', "%{$search}%");
                });
            })
            ->when($timId > 0, fn ($query) => $query->where('tim_id', $timId))
            ->when($statusKepegawaian !== '', fn ($query) => $query->where('status_kepegawaian', $statusKepegawaian))
            ->when($role !== '', fn ($query) => $query->where('role', $role))
            ->when($statusAkun !== '', fn ($query) => $query->where('is_active', $statusAkun === 'aktif'))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.pegawai.index', [
            'pegawai' => $pegawai,
            'daftarTim' => $this->teamOptions(),
            'search' => $search,
            'timId' => $timId,
            'statusKepegawaian' => $statusKepegawaian,
            'role' => $role,
            'statusAkun' => $statusAkun,
        ]);
    }

    /**
     * Show the form for creating an employee.
     */
    public function create(): View
    {
        return view('admin.pegawai.create', [
            'daftarTim' => $this->teamOptions(),
        ]);
    }

    /**
     * Store a new employee with "password" as the initial password.
     */
    public function store(StorePegawaiRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $data['password'] = Hash::make('password');

        User::query()->create($data);

        return redirect()
            ->route('admin.pegawai.index')
            ->with('success', 'Pegawai berhasil ditambahkan. Kata sandi awal menggunakan "password".');
    }

    /**
     * Show the form for editing an employee.
     */
    public function edit(Request $request, User $pegawai): View
    {
        return view('admin.pegawai.edit', [
            'pegawai' => $pegawai,
            'daftarTim' => $this->teamOptions(),
            'isSelf' => $pegawai->is($request->user()),
        ]);
    }

    /**
     * Update an employee.
     */
    public function update(UpdatePegawaiRequest $request, User $pegawai): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        if ($request->filled('password')) {
            $data['password'] = Hash::make((string) $data['password']);
        } else {
            unset($data['password']);
        }

        $pegawai->update($data);

        return redirect()
            ->route('admin.pegawai.index')
            ->with('success', 'Data pegawai berhasil diperbarui.');
    }

    /**
     * Soft delete an employee.
     */
    public function destroy(Request $request, User $pegawai, MasterDataUsageService $usageService): RedirectResponse
    {
        if ($pegawai->is($request->user())) {
            return redirect()
                ->route('admin.pegawai.index')
                ->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        if ($usageService->isPegawaiInUse($pegawai)) {
            return redirect()
                ->route('admin.pegawai.index')
                ->with('error', 'Data pegawai tidak dapat dihapus karena sudah digunakan pada agenda.');
        }

        $pegawai->delete();

        return redirect()
            ->route('admin.pegawai.index')
            ->with('success', 'Data pegawai berhasil dihapus.');
    }

    /**
     * Reset an employee password back to "password".
     */
    public function resetPassword(User $pegawai): RedirectResponse
    {
        $pegawai->update([
            'password' => Hash::make('password'),
        ]);

        return redirect()
            ->route('admin.pegawai.index')
            ->with('success', 'Kata sandi pegawai berhasil direset ke "password".');
    }

    /**
     * Activate or deactivate an employee account.
     */
    public function toggleStatus(Request $request, User $pegawai): RedirectResponse
    {
        if ($pegawai->is($request->user())) {
            return redirect()
                ->route('admin.pegawai.index')
                ->with('error', 'Anda tidak dapat menonaktifkan akun sendiri.');
        }

        $pegawai->update([
            'is_active' => ! $pegawai->is_active,
        ]);

        $message = $pegawai->is_active
            ? 'Akun pegawai berhasil diaktifkan.'
            : 'Akun pegawai berhasil dinonaktifkan.';

        return redirect()
            ->route('admin.pegawai.index')
            ->with('success', $message);
    }

    /**
     * Get a validated filter value from the query string.
     *
     * @param  array<int, string>  $allowed
     */
    private function allowedFilter(Request $request, string $key, array $allowed): string
    {
        $value = (string) $request->query($key, '');

        return in_array($value, $allowed, true) ? $value : '';
    }

    /**
     * Get the team list used in filters and forms.
     *
     * @return Collection<int, Tim>
     */
    private function teamOptions(): Collection
    {
        return Tim::query()->orderBy('nama')->get();
    }
}
