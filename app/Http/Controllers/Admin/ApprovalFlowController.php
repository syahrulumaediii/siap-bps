<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateApprovalFlowRequest;
use App\Models\ApprovalFlow;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ApprovalFlowController extends Controller
{
    /**
     * Display configured approval flows.
     */
    public function index(): View
    {
        return view('admin.persetujuan.flows', [
            'flows' => ApprovalFlow::query()
                ->with('steps')
                ->orderBy('modul')
                ->get(),
        ]);
    }

    /**
     * Show the edit form for one approval flow.
     */
    public function edit(ApprovalFlow $approvalFlow): View
    {
        return view('admin.persetujuan.flow-edit', [
            'flow' => $approvalFlow->load('steps'),
            'roles' => Role::cases(),
        ]);
    }

    /**
     * Update the flow and its ordered steps.
     */
    public function update(UpdateApprovalFlowRequest $request, ApprovalFlow $approvalFlow): RedirectResponse
    {
        $data = $request->validated();

        $approvalFlow->update([
            'nama' => $data['nama'],
            'is_active' => $request->boolean('is_active'),
        ]);

        foreach ($approvalFlow->steps as $index => $step) {
            $stepData = $data['steps'][$step->id] ?? null;

            if ($stepData === null) {
                continue;
            }

            $step->update([
                'nama_tahap' => $stepData['nama_tahap'],
                'role_penyetuju' => $stepData['role_penyetuju'],
                'is_required' => (bool) ($stepData['is_required'] ?? false),
            ]);
        }

        return redirect()
            ->route('admin.persetujuan.flows.index')
            ->with('success', 'Alur persetujuan berhasil diperbarui.');
    }
}
