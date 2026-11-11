<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProfileUpdateRequest;
use App\Services\ProfileApprovalService;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function __construct(private ProfileApprovalService $approvalService) {}

    public function index()
    {
        $requests = ProfileUpdateRequest::with(['facultyMember.department', 'submittedBy'])
            ->when(request('status'), fn ($q, $s) => $q->where('status', $s))
            ->when(! request('status'), fn ($q) => $q->whereIn('status', ['submitted', 'under_review']))
            ->latest('submitted_at')
            ->paginate(20);

        return view('admin.reviews.index', compact('requests'));
    }

    public function show(string $locale, ProfileUpdateRequest $request)
    {
        $request->load([
            'facultyMember.academicRank',
            'facultyMember.department',
            'submittedBy',
            'reviewedBy',
            'revisions',
            'comments.commenter',
        ]);

        // Mark as under review
        if ($request->status === 'submitted') {
            $request->update([
                'status'             => 'under_review',
                'reviewed_by_user_id' => auth()->id(),
            ]);
            $request->refresh();
        }

        return view('admin.reviews.show', compact('request'));
    }

    public function approve(Request $request, string $locale, ProfileUpdateRequest $updateRequest)
    {
        $validated = $request->validate([
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $this->approvalService->approveRequest(
            $updateRequest,
            auth()->user(),
            $validated['notes'] ?? null
        );

        return redirect()
            ->route('admin.reviews.index', ['locale' => $locale])
            ->with('success', $locale === 'ar'
                ? 'تمت الموافقة على الطلب ونشر الملف بنجاح.'
                : 'Request approved and profile published successfully.');
    }

    public function reject(Request $request, string $locale, ProfileUpdateRequest $updateRequest)
    {
        $validated = $request->validate([
            'notes' => ['required', 'string', 'min:10', 'max:1000'],
        ]);

        $this->approvalService->rejectRequest(
            $updateRequest,
            auth()->user(),
            $validated['notes']
        );

        return redirect()
            ->route('admin.reviews.index', ['locale' => $locale])
            ->with('success', $locale === 'ar'
                ? 'تم رفض الطلب مع إرسال الملاحظات للعضو.'
                : 'Request rejected with notes sent to faculty member.');
    }
}
