import re

# Read current show.blade.php
with open('resources/views/admin/reviews/show.blade.php', 'r', encoding='utf-8') as f:
    content = f.read()

# 1. Add style block right before line 99 (-- Top Navigation --)
style_block = """
<style>
    /* Executive Responsive Grid System */
    .review-layout-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 350px;
        gap: 1.75rem;
        align-items: start;
    }
    .review-main-col {
        min-width: 0;
    }
    .review-sidebar-col {
        position: sticky;
        top: 1.5rem;
        z-index: 20;
    }
    .review-tab-btn {
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .review-tab-btn:hover {
        transform: translateY(-1px);
    }
    /* Responsive Adjustments for Tablet & Mobile */
    @media (max-width: 1024px) {
        .review-layout-grid {
            grid-template-columns: 1fr !important;
            gap: 1.25rem !important;
        }
        .review-sidebar-col {
            position: static !important;
        }
    }
    @media (max-width: 640px) {
        .review-tabs-bar {
            flex-direction: column !important;
        }
        .review-tab-btn {
            width: 100% !important;
            justify-content: center !important;
        }
        .review-header-flex {
            flex-direction: column !important;
            align-items: stretch !important;
        }
    }
</style>

"""

if '<style>' not in content[:3000]:
    content = content.replace("{{-- ── Top Navigation & Quick Link Bar ── --}}", style_block + "{{-- ── Top Navigation & Quick Link Bar ── --}}", 1)

# 2. Replace grid open tag
old_grid_open = '<div style="display:grid; grid-template-columns:2.1fr 1fr; gap:1.75rem; align-items:start;">'
new_grid_open = '<div class="review-layout-grid">\n\n    {{-- ══════════════════════════════════════════════════════════════════════\n         LEFT COLUMN: Tabs (Diff Review vs Full Profile Dossier)\n         ══════════════════════════════════════════════════════════════════════ --}}\n    <div class="review-main-col">'

content = content.replace(old_grid_open + "\n\n    {{-- ══════════════════════════════════════════════════════════════════════\n         LEFT COLUMN: Tabs (Diff Review vs Full Profile Dossier)\n         ══════════════════════════════════════════════════════════════════════ --}}\n    <div>", new_grid_open, 1)

# 3. Fix Card 7 comments row closing div, card closing, left column closing, right column opening
old_card7_section = """            <div class="card-body" style="padding:1.4rem;">
                @forelse($request->comments as $comment)
                <div style="display:flex; gap:.85rem; margin-bottom:1.15rem; padding-bottom:1.15rem; border-bottom:1px solid #f1f5f9;">
                    <div style="width:38px; height:38px; border-radius:50%; background:linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color:#ffffff; display:flex; align-items:center; justify-content:center; font-weight:900; font-size:.9rem; flex-shrink:0;">
                        {{ Str::upper(Str::substr($comment->commenter?->name ?? 'A', 0, 1)) }}
                    </div>
                    <div style="flex:1;">
                        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:.3rem;">
                            <span style="font-weight:800; font-size:.88rem; color:#071527;">{{ $comment->commenter?->name }}</span>
                            <span style="font-size:.76rem; color:#64748b;">{{ $comment->created_at?->diffForHumans() }}</span>
                        </div>
                        <p style="font-size:.88rem; color:#334155; margin:0; line-height:1.5;">{{ $comment->comment_text }}</p>
                    </div>
                @empty
                <p style="color:#94a3b8; font-size:.88rem; text-align:center; padding:1rem 0; margin:0;">
                    <i class="far fa-comment-dots" style="font-size:1.5rem; display:block; margin-bottom:.4rem; opacity:.6;"></i>
                    {{ app()->getLocale() === 'ar' ? 'لا توجد تعليقات إدارية سابقة على هذا الطلب' : 'No comments recorded on this request' }}
                </p>
                @endforelse
        </div>

    </div>

    {{-- ══════════════════════════════════════════════════════════════════
         RIGHT COLUMN: Decision & Approval Action Panel (لوحة القرار)
         ══════════════════════════════════════════════════════════════════ --}}
    <div>"""

new_card7_section = """            <div class="card-body" style="padding:1.4rem;">
                @forelse($request->comments as $comment)
                <div style="display:flex; gap:.85rem; margin-bottom:1.15rem; padding-bottom:1.15rem; border-bottom:1px solid #f1f5f9;">
                    <div style="width:38px; height:38px; border-radius:50%; background:linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color:#ffffff; display:flex; align-items:center; justify-content:center; font-weight:900; font-size:.9rem; flex-shrink:0;">
                        {{ Str::upper(Str::substr($comment->commenter?->name ?? 'A', 0, 1)) }}
                    </div>
                    <div style="flex:1;">
                        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:.3rem;">
                            <span style="font-weight:800; font-size:.88rem; color:#071527;">{{ $comment->commenter?->name }}</span>
                            <span style="font-size:.76rem; color:#64748b;">{{ $comment->created_at?->diffForHumans() }}</span>
                        </div>
                        <p style="font-size:.88rem; color:#334155; margin:0; line-height:1.5;">{{ $comment->comment_text }}</p>
                    </div>
                </div>
                @empty
                <p style="color:#94a3b8; font-size:.88rem; text-align:center; padding:1rem 0; margin:0;">
                    <i class="far fa-comment-dots" style="font-size:1.5rem; display:block; margin-bottom:.4rem; opacity:.6;"></i>
                    {{ app()->getLocale() === 'ar' ? 'لا توجد تعليقات إدارية سابقة على هذا الطلب' : 'No comments recorded on this request' }}
                </p>
                @endforelse
            </div>
        </div>

    </div>

    {{-- ══════════════════════════════════════════════════════════════════
         RIGHT COLUMN: Decision & Approval Action Panel (لوحة القرار)
         ══════════════════════════════════════════════════════════════════ --}}
    <div class="review-sidebar-col">"""

assert old_card7_section in content, "old_card7_section not found in content!"
content = content.replace(old_card7_section, new_card7_section, 1)

# 4. Fix Decision card closing div for @if and @else
old_decision_end = """                    <button type="button" onclick="openRejectModal()" class="btn" style="width:100%; background:#dc2626; color:#ffffff; font-weight:800; font-size:.9rem; padding:.75rem; border-radius:12px; border:none; box-shadow:0 4px 12px rgba(220,38,38,0.25); cursor:pointer; display:flex; align-items:center; justify-content:center; gap:.5rem; transition:all .2s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
                        <i class="fas fa-times-circle"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'رفض الطلب مع إرسال الأسباب' : 'Reject Request' }}</span>
                    </button>
                </form>

            </div>
        @else
        {{-- Decision History Card --}}
        <div class="card" style="margin-bottom:1.5rem; border-radius:20px; border:1.5px solid #e2e8f0;">
            <div class="card-body" style="padding:1.5rem; text-align:center;">
                <div style="font-size:2.2rem; margin-bottom:.5rem;">
                    @if($request->status === 'approved')
                        <i class="fas fa-circle-check" style="color:#059669;"></i>
                    @else
                        <i class="fas fa-circle-xmark" style="color:#dc2626;"></i>
                    @endif
                </div>

                <h3 style="font-size:1.15rem; font-weight:900; color:#071527; margin-bottom:.35rem;">
                    {{ $request->status === 'approved' ? (app()->getLocale() === 'ar' ? 'تمت الموافقة ونشر الملف' : 'Approved & Published') : (app()->getLocale() === 'ar' ? 'تم رفض هذا الطلب' : 'Request Rejected') }}
                </h3>

                @if($request->review_decision_notes)
                <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:1rem; margin-top:1rem; text-align:{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}; font-size:.85rem; color:#334155; line-height:1.5;">
                    <strong style="font-weight:800; display:block; color:#071527; margin-bottom:.2rem;">{{ app()->getLocale() === 'ar' ? 'الملاحظات الإدارية المسجلة:' : 'Decision Notes:' }}</strong>
                    {{ $request->review_decision_notes }}
                </div>
                @endif

                <div style="font-size:.78rem; color:#64748b; margin-top:.85rem;">
                    {{ app()->getLocale() === 'ar' ? 'تم اتخاذ القرار بواسطة:' : 'Reviewed by:' }} <strong style="color:#0f172a;">{{ $request->reviewedBy?->name ?? 'Admin' }}</strong><br>
                    <span>{{ $request->reviewed_at?->format('d M Y · H:i') }}</span>
                </div>
        @endif"""

new_decision_end = """                    <button type="button" onclick="openRejectModal()" class="btn" style="width:100%; background:#dc2626; color:#ffffff; font-weight:800; font-size:.9rem; padding:.75rem; border-radius:12px; border:none; box-shadow:0 4px 12px rgba(220,38,38,0.25); cursor:pointer; display:flex; align-items:center; justify-content:center; gap:.5rem; transition:all .2s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
                        <i class="fas fa-times-circle"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'رفض الطلب مع إرسال الأسباب' : 'Reject Request' }}</span>
                    </button>
                </form>

            </div>
        </div>
        @else
        {{-- Decision History Card --}}
        <div class="card" style="margin-bottom:1.5rem; border-radius:20px; border:1.5px solid #e2e8f0;">
            <div class="card-body" style="padding:1.5rem; text-align:center;">
                <div style="font-size:2.2rem; margin-bottom:.5rem;">
                    @if($request->status === 'approved')
                        <i class="fas fa-circle-check" style="color:#059669;"></i>
                    @else
                        <i class="fas fa-circle-xmark" style="color:#dc2626;"></i>
                    @endif
                </div>

                <h3 style="font-size:1.15rem; font-weight:900; color:#071527; margin-bottom:.35rem;">
                    {{ $request->status === 'approved' ? (app()->getLocale() === 'ar' ? 'تمت الموافقة ونشر الملف' : 'Approved & Published') : (app()->getLocale() === 'ar' ? 'تم رفض هذا الطلب' : 'Request Rejected') }}
                </h3>

                @if($request->review_decision_notes)
                <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:1rem; margin-top:1rem; text-align:{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}; font-size:.85rem; color:#334155; line-height:1.5;">
                    <strong style="font-weight:800; display:block; color:#071527; margin-bottom:.2rem;">{{ app()->getLocale() === 'ar' ? 'الملاحظات الإدارية المسجلة:' : 'Decision Notes:' }}</strong>
                    {{ $request->review_decision_notes }}
                </div>
                @endif

                <div style="font-size:.78rem; color:#64748b; margin-top:.85rem;">
                    {{ app()->getLocale() === 'ar' ? 'تم اتخاذ القرار بواسطة:' : 'Reviewed by:' }} <strong style="color:#0f172a;">{{ $request->reviewedBy?->name ?? 'Admin' }}</strong><br>
                    <span>{{ $request->reviewed_at?->format('d M Y · H:i') }}</span>
                </div>
            </div>
        </div>
        @endif"""

assert old_decision_end in content, "old_decision_end not found!"
content = content.replace(old_decision_end, new_decision_end, 1)

# Write to file
with open('resources/views/admin/reviews/show.blade.php', 'w', encoding='utf-8') as f:
    f.write(content)

print("Replacement successful!")
