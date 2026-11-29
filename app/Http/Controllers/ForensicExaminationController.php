<?php

namespace App\Http\Controllers;

use App\Models\Evidence;
use App\Models\ForensicExamination;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ForensicExaminationController extends Controller
{
    public function index(Evidence $evidence)
    {
        $examinations = $evidence->forensicExaminations()
            ->with('examiner')
            ->get();

        return view('examinations.index', compact(
            'evidence',
            'examinations'
        ));
    }

    public function create(Evidence $evidence)
    {
        return view('examinations.create', compact('evidence'));
    }

    public function store(
        Request $request,
        Evidence $evidence,
        AuditLogService $auditLogService
    ) {
        $validated = $request->validate([
            'examination_type' => 'required|string|max:150',
            'examination_notes' => 'required|string',
            'findings' => 'required|string',
            'examined_at' => 'required|date',
        ]);

        $examination = $evidence->forensicExaminations()->create([
            ...$validated,
            'examiner_id' => Auth::id(),
        ]);

        $auditLogService->createLog(
            'forensic_examination.created',
            ForensicExamination::class,
            $examination->id,
            ['examination_type' => $examination->examination_type]
        );

        return redirect()
            ->route('evidence.examinations.index', $evidence)
            ->with('success', 'Forensic examination record created successfully.');
    }

    public function edit(
        Evidence $evidence,
        ForensicExamination $examination
    ) {
        abort_unless(
            $examination->evidence_id === $evidence->id,
            404
        );

        return view('examinations.edit', compact(
            'evidence',
            'examination'
        ));
    }

    public function update(
        Request $request,
        Evidence $evidence,
        ForensicExamination $examination,
        AuditLogService $auditLogService
    ) {
        abort_unless(
            $examination->evidence_id === $evidence->id,
            404
        );

        $validated = $request->validate([
            'examination_type' => 'required|string|max:150',
            'examination_notes' => 'required|string',
            'findings' => 'required|string',
            'examined_at' => 'required|date',
        ]);

        $oldValues = $examination->only(array_keys($validated));

        $examination->update($validated);

        $auditLogService->createLog(
            'forensic_examination.updated',
            ForensicExamination::class,
            $examination->id,
            [
                'before' => $oldValues,
                'after' => $validated,
            ]
        );

        return redirect()
            ->route('evidence.examinations.index', $evidence)
            ->with('success', 'Forensic examination record updated successfully.');
    }

    public function destroy(
        Evidence $evidence,
        ForensicExamination $examination,
        AuditLogService $auditLogService
    ) {
        abort_unless(
            $examination->evidence_id === $evidence->id,
            404
        );

        $auditLogService->createLog(
            'forensic_examination.deleted',
            ForensicExamination::class,
            $examination->id,
            ['examination_type' => $examination->examination_type]
        );

        $examination->delete();

        return redirect()
            ->route('evidence.examinations.index', $evidence)
            ->with('success', 'Forensic examination record deleted successfully.');
    }
}
