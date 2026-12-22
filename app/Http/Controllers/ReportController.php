<?php

namespace App\Http\Controllers;

use App\Models\Hamlet;
use App\Models\Report;
use App\Models\ReportCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $query = Report::with(['category', 'hamlet'])
            ->latest('reported_at')
            ->latest('id');

        $archiveFilter = $request->query('archive', 'active');
        if ($archiveFilter === 'archived') {
            $query->whereNotNull('archived_at');
        } elseif ($archiveFilter !== 'all') {
            $archiveFilter = 'active';
            $query->whereNull('archived_at');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category_id')) {
            $query->where('report_category_id', $request->category_id);
        }

        if ($request->filled('hamlet_id')) {
            $query->where('hamlet_id', $request->hamlet_id);
        }

        if ($request->filled('q')) {
            $keyword = trim($request->q);
            $query->where(function ($sub) use ($keyword) {
                $sub->where('ticket_code', 'like', "%{$keyword}%")
                    ->orWhere('title', 'like', "%{$keyword}%")
                    ->orWhere('reporter_name', 'like', "%{$keyword}%");
            });
        }

        $reports = $query->paginate(10)->withQueryString();
        $categories = ReportCategory::orderBy('name')->get();
        $hamlets = Hamlet::orderBy('name')->get();

        $activeCount = Report::whereNull('archived_at')->count();
        $archivedCount = Report::whereNotNull('archived_at')->count();
        $allCount = $activeCount + $archivedCount;

        return view('admin.reports.index', compact(
            'reports',
            'categories',
            'hamlets',
            'archiveFilter',
            'activeCount',
            'archivedCount',
            'allCount'
        ));
    }

    public function show(Report $report): View
    {
        $report->load(['category', 'hamlet', 'followUps.user']);

        return view('admin.reports.show', compact('report'));
    }

    public function archive(Request $request, Report $report): RedirectResponse
    {
        $validated = $request->validate([
            'archive_reason' => ['nullable', 'string', 'max:255'],
        ]);

        $report->forceFill([
            'archived_at' => now(),
            'archive_reason' => $validated['archive_reason'] ?: 'Diarsipkan oleh pengelola',
        ])->save();

        return redirect()
            ->route('admin.reports.show', $report)
            ->with('success', "Laporan pengaduan dengan kode tiket {$report->ticket_code} berhasil diarsipkan.");
    }

    public function restore(Report $report): RedirectResponse
    {
        $report->forceFill([
            'archived_at' => null,
            'archive_reason' => null,
        ])->save();

        return redirect()
            ->route('admin.reports.show', $report)
            ->with('success', "Laporan pengaduan dengan kode tiket {$report->ticket_code} berhasil dipulihkan.");
    }

    public function destroy(Report $report): RedirectResponse
    {
        $ticket = $report->ticket_code;
        $report->delete();

        return redirect()
            ->route('admin.reports.index')
            ->with('success', "Laporan pengaduan dengan kode tiket {$ticket} berhasil dihapus.");
    }
}