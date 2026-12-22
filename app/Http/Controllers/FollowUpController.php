<?php

namespace App\Http\Controllers;

use App\Models\FollowUp;
use App\Models\Report;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class FollowUpController extends Controller
{
    public function store(Request $request, Report $report): RedirectResponse
    {
        $validated = $request->validate([
            'action_date' => ['required', 'date'],
            'result_status' => ['required', 'in:diproses,selesai'],
            'note' => ['required', 'string', 'max:2000'],
            'proof_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $photoPath = null;
        if ($request->hasFile('proof_photo')) {
            $photoPath = $request->file('proof_photo')->store('follow-ups', 'public');
        }

        DB::transaction(function () use ($report, $validated, $photoPath) {
            $payload = [
                'report_id' => $report->id,
                'user_id' => auth()->id(),
                'action_date' => $validated['action_date'],
                'result_status' => $validated['result_status'],
                'note' => $validated['note'],
            ];

            if ($photoPath !== null) {
                $payload['proof_photo'] = $photoPath;
            }

            FollowUp::create($payload);

            $report->update([
                'status' => $validated['result_status'],
            ]);
        });

        return redirect()
            ->route('admin.reports.show', $report)
            ->with('success', 'Catatan tindak lanjut tersimpan dan status laporan telah diperbarui.');
    }

    public function edit(FollowUp $followUp): View
    {
        $followUp->load('report.category', 'report.hamlet');

        return view('admin.follow_ups.edit', compact('followUp'));
    }

    public function update(Request $request, FollowUp $followUp): RedirectResponse
    {
        $validated = $request->validate([
            'action_date' => ['required', 'date'],
            'result_status' => ['required', 'in:diproses,selesai'],
            'note' => ['required', 'string', 'max:2000'],
            'proof_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $photoPath = $followUp->proof_photo;

        if ($request->hasFile('proof_photo')) {
            if (! empty($photoPath)) {
                $oldClean = ltrim(preg_replace('#^storage/#', '', $photoPath), '/');
                Storage::disk('public')->delete($oldClean);
            }
            $photoPath = $request->file('proof_photo')->store('follow-ups', 'public');
        }

        DB::transaction(function () use ($followUp, $validated, $photoPath) {
            $followUp->update([
                'action_date' => $validated['action_date'],
                'result_status' => $validated['result_status'],
                'note' => $validated['note'],
                'proof_photo' => $photoPath,
            ]);

            if ($followUp->report) {
                $followUp->report->syncStatusFromFollowUps();
            }
        });

        return redirect()
            ->route('admin.reports.show', $followUp->report_id)
            ->with('success', 'Catatan tindak lanjut berhasil diperbarui.');
    }

    public function destroy(FollowUp $followUp): RedirectResponse
    {
        $report = $followUp->report;
        $photoPath = $followUp->proof_photo ?? $followUp->photo_path ?? $followUp->photo ?? null;

        DB::transaction(function () use ($followUp, $report, $photoPath) {
            if (! empty($photoPath)) {
                $cleanPath = ltrim(preg_replace('#^storage/#', '', $photoPath), '/');
                Storage::disk('public')->delete($cleanPath);
            }

            $followUp->delete();

            if ($report) {
                if (method_exists($report, 'syncStatusFromFollowUps')) {
                    $report->syncStatusFromFollowUps();
                } else {
                    $latestFollowUp = $report->followUps()->latest('id')->first();
                    $report->update([
                        'status' => $latestFollowUp?->result_status ?? 'menunggu',
                    ]);
                }
            }
        });

        return back()->with('success', 'Catatan tindak lanjut berhasil dihapus.');
    }
}