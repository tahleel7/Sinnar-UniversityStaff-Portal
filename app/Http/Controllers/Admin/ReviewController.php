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
        $user = auth()->user();
        $isCoordinator = $user->isProgramCoordinator() && !$user->isSuperAdmin();
        $managedDepts = $isCoordinator ? $user->getManagedDepartmentsList() : collect();
        $managedDeptIds = $managedDepts->pluck('id')->all();

        $query = ProfileUpdateRequest::with(['facultyMember.department', 'submittedBy']);

        if ($isCoordinator && !empty($managedDeptIds)) {
            $query->whereHas('facultyMember', fn ($q) => $q->whereIn('department_id', $managedDeptIds));
        }

        $requests = $query
            ->when(request('status'), fn ($q, $s) => $q->where('status', $s))
            ->when(! request('status'), fn ($q) => $q->whereIn('status', ['submitted', 'under_review']))
            ->latest('submitted_at')
            ->paginate(20);

        return view('admin.reviews.index', compact('requests', 'isCoordinator', 'managedDepts'));
    }

    public function show(string $locale, $request)
    {
        $updateRequest = $request instanceof ProfileUpdateRequest
            ? $request
            : ProfileUpdateRequest::findOrFail($request);

        $user = auth()->user();
        if ($user->isProgramCoordinator() && !$user->isSuperAdmin()) {
            $managedDeptIds = $user->getManagedDepartmentIds();
            if (!in_array($updateRequest->facultyMember?->department_id, $managedDeptIds)) {
                abort(403, __('Unauthorized: You can only review requests for your assigned programs.'));
            }
        }

        $updateRequest->load([
            'facultyMember.academicRank',
            'facultyMember.department.college',
            'facultyMember.specialization',
            'facultyMember.qualifications',
            'facultyMember.employmentHistories',
            'facultyMember.researchInterests',
            'facultyMember.publications',
            'facultyMember.academicIdentifiers',
            'submittedBy',
            'reviewedBy',
            'revisions',
            'comments.commenter',
        ]);

        // Mark as under review
        if ($updateRequest->status === 'submitted') {
            $updateRequest->update([
                'status'             => 'under_review',
                'reviewed_by_user_id' => auth()->id(),
            ]);
            $updateRequest->refresh();
        }

        return view('admin.reviews.show', ['request' => $updateRequest]);
    }

    public function approve(Request $request, string $locale, $updateRequest)
    {
        $profileRequest = $updateRequest instanceof ProfileUpdateRequest
            ? $updateRequest
            : ProfileUpdateRequest::findOrFail($updateRequest);

        $user = auth()->user();
        if ($user->isProgramCoordinator() && !$user->isSuperAdmin()) {
            $managedDeptIds = $user->getManagedDepartmentIds();
            if (!in_array($profileRequest->facultyMember?->department_id, $managedDeptIds)) {
                abort(403, __('Unauthorized'));
            }
        }

        $validated = $request->validate([
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $this->approvalService->approveRequest(
            $profileRequest,
            auth()->user(),
            $validated['notes'] ?? null
        );

        return redirect()
            ->route('admin.reviews.index', ['locale' => $locale])
            ->with('success', $locale === 'ar'
                ? 'تمت الموافقة على الطلب ونشر الملف بنجاح.'
                : 'Request approved and profile published successfully.');
    }

    public function reject(Request $request, string $locale, $updateRequest)
    {
        $profileRequest = $updateRequest instanceof ProfileUpdateRequest
            ? $updateRequest
            : ProfileUpdateRequest::findOrFail($updateRequest);

        $user = auth()->user();
        if ($user->isProgramCoordinator() && !$user->isSuperAdmin()) {
            $managedDeptIds = $user->getManagedDepartmentIds();
            if (!in_array($profileRequest->facultyMember?->department_id, $managedDeptIds)) {
                abort(403, __('Unauthorized'));
            }
        }

        $validated = $request->validate([
            'notes' => ['required', 'string', 'min:10', 'max:1000'],
        ]);

        $this->approvalService->rejectRequest(
            $profileRequest,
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
