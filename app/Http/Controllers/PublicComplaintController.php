<?php

namespace App\Http\Controllers;

use App\Models\DocumentationItem;
use App\Models\Hamlet;
use App\Models\Report;
use App\Models\ReportCategory;
use Illuminate\Http\Request;

class PublicComplaintController extends Controller
{
    public function index(Request $request)
    {
        $hamlets = Hamlet::orderBy('name')->orderBy('rt_rw')->get();

        $categories = ReportCategory::orderBy('name')
            ->get()
            ->sortBy(function ($category) {
                return str_contains(mb_strtolower($category->name), 'lain') ? 1 : 0;
            })
            ->values();

        $documentations = DocumentationItem::with('hamlet')
            ->where('is_published', true)
            ->latest('completed_at')
            ->latest('id')
            ->take(6)
            ->get();

        $lookupType = (string) $request->query('lookup_type', 'ticket');
        $ticketQuery = strtoupper(trim((string) $request->query('ticket', '')));
        $lookupPhone = preg_replace('/\D+/', '', (string) $request->query('lookup_phone', ''));
        $lookupName = trim((string) $request->query('lookup_name', ''));

        $checkedTicket = false;
        $ticketReport = null;
        $matchedReports = collect();

        $withRelations = [
            'hamlet',
            'category',
            'followUps' => function ($query) {
                $query->orderByDesc('action_date')->orderByDesc('id');
            },
        ];

        if ($lookupType === 'contact' && $lookupPhone !== '' && $lookupName !== '') {
            $checkedTicket = true;
            $phoneSuffix = substr($lookupPhone, -8);
            $nameLower = mb_strtolower($lookupName);

            $matchedReports = Report::with($withRelations)
                ->whereNull('archived_at')
                ->whereRaw('LOWER(reporter_name) LIKE ?', ['%' . $nameLower . '%'])
                ->whereRaw(
                    "REPLACE(REPLACE(REPLACE(reporter_phone, ' ', ''), '-', ''), '+', '') LIKE ?",
                    ['%' . $phoneSuffix]
                )
                ->latest('reported_at')
                ->take(5)
                ->get();
        } elseif ($ticketQuery !== '') {
            $checkedTicket = true;
            $ticketReport = Report::with($withRelations)
                ->whereNull('archived_at')
                ->where('ticket_code', $ticketQuery)
                ->first();
        }

        return view('public.home', compact(
            'hamlets',
            'categories',
            'documentations',
            'lookupType',
            'ticketQuery',
            'lookupPhone',
            'lookupName',
            'checkedTicket',
            'ticketReport',
            'matchedReports'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'reporter_name' => ['required', 'string', 'max:120'],
            'reporter_phone' => ['required', 'string', 'max:25'],
            'hamlet_id' => ['required', 'exists:hamlets,id'],
            'report_category_id' => ['required', 'exists:report_categories,id'],
            'title' => ['required', 'string', 'max:180'],
            'location_detail' => ['required', 'string', 'max:180'],
            'description' => ['required', 'string'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('reports', 'public');
        }

        $report = Report::create([
            'ticket_code' => Report::generateTicketCode(),
            'hamlet_id' => $validated['hamlet_id'],
            'report_category_id' => $validated['report_category_id'],
            'reporter_name' => $validated['reporter_name'],
            'reporter_phone' => $validated['reporter_phone'],
            'title' => $validated['title'],
            'location_detail' => $validated['location_detail'],
            'description' => $validated['description'],
            'photo_path' => $photoPath,
            'report_source' => 'online',
            'status' => 'menunggu',
            'reported_at' => now(),
        ]);

        return redirect()
            ->route('home', ['ticket' => $report->ticket_code])
            ->with('submitted_ticket', $report->ticket_code);
    }
}