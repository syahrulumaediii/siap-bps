<?php

namespace App\Http\Controllers;

use App\Http\Requests\ApprovalActionRequest;
use App\Models\Agenda;
use App\Services\ApprovalWorkflowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class AgendaApprovalController extends Controller
{
    /**
     * Submit an agenda to its approval flow.
     */
    public function ajukan(
        Agenda $agenda,
        ApprovalActionRequest $request,
        ApprovalWorkflowService $workflow
    ): RedirectResponse {
        Gate::authorize('update', $agenda);

        $workflow->submit('agenda', $agenda, $request->user(), $request->validated('catatan'));

        return back()->with('success', 'Agenda berhasil diajukan untuk persetujuan.');
    }
}
