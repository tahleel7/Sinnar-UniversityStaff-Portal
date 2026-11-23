<?php

namespace App\Http\Controllers\Faculty;

use App\Http\Controllers\Controller;
use App\Models\ProfileUpdateRequest;
use App\Services\ProfileApprovalService;
use Illuminate\Http\Request;

class UpdateRequestController extends Controller
{
    public function __construct(private ProfileApprovalService $approvalService) {}

    private function getFaculty()
    {
        return auth()->user()->facultyMember()->firstOrFail();
    }

    public function index()
    {
        $faculty = $this->getFaculty();

        // Mark unread notifications as read when opening the requests center
        $faculty->profileUpdateRequests()
            ->whereNotNull('reviewed_at')
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $requests = $faculty->profileUpdateRequests()
            ->with('reviewedBy')
            ->latest()
            ->paginate(10);

        return view('faculty.requests.index', compact('faculty', 'requests'));
    }

    public function store(Request $request)
    {
        $faculty = $this->getFaculty();

        // Prevent duplicate pending submissions
        $hasPending = $faculty->profileUpdateRequests()
            ->whereIn('status', ['submitted', 'under_review'])
            ->exists();

        if ($hasPending) {
            return redirect()
                ->route('faculty.requests.index', ['locale' => app()->getLocale()])
                ->with('warning', app()->getLocale() === 'ar'
                    ? 'لديك طلب قيد المراجعة بالفعل. يرجى الانتظار حتى يُبَت فيه.'
                    : 'You already have a pending request under review. Please wait for a decision.');
        }

        $validated = $request->validate([
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $this->approvalService->submitUpdateRequest(
            $faculty,
            $faculty->only([
                'first_name_ar','last_name_ar','first_name_en','last_name_en',
                'title_ar','title_en','gender','phone_office','office_location',
                'sub_specialization_ar','sub_specialization_en',
                'biography_ar','biography_en','photo_path','cv_path',
            ]),
            $validated['notes'] ?? null
        );

        return redirect()
            ->route('faculty.requests.index', ['locale' => app()->getLocale()])
            ->with('success', app()->getLocale() === 'ar'
                ? 'تم إرسال ملفك بنجاح للمراجعة. سيتم إخطارك عند اتخاذ القرار.'
                : 'Your profile has been submitted for review. You will be notified of the decision.');
    }

    public function show(string $locale, ProfileUpdateRequest $request)
    {
        $faculty = $this->getFaculty();
        abort_unless($request->faculty_member_id === $faculty->id, 403);

        if ($request->reviewed_at && ! $request->read_at) {
            $request->update(['read_at' => now()]);
        }

        $request->load(['reviewedBy', 'revisions', 'comments.commenter']);
        return view('faculty.requests.show', compact('faculty', 'request'));
    }
}
