<aside class="sidebar">
    <div class="sidebar-header">
        <img src="{{ $faculty->photo_url }}" alt="" class="sidebar-avatar">
        <div class="sidebar-name">{{ app()->getLocale() === 'ar' ? $faculty->full_name_ar : $faculty->full_name_en }}</div>
        <div class="sidebar-rank">{{ app()->getLocale() === 'ar' ? $faculty->academicRank->name_ar : $faculty->academicRank->name_en }}</div>
    </div>
    <nav class="sidebar-nav" aria-label="Portal navigation">
        <a href="{{ route('faculty.dashboard', ['locale' => app()->getLocale()]) }}"
           class="{{ request()->routeIs('faculty.dashboard') ? 'active' : '' }}">
            <i class="fas fa-tachometer-alt"></i>
            {{ app()->getLocale() === 'ar' ? 'لوحة التحكم' : 'Dashboard' }}
        </a>

        <div class="sidebar-divider"></div>
        <div style="padding:.25rem 1rem; font-size:.7rem; font-weight:700; color:var(--gray-400); text-transform:uppercase; letter-spacing:.06em;">
            {{ app()->getLocale() === 'ar' ? 'الملف الشخصي' : 'Profile' }}
        </div>

        <a href="{{ route('faculty.profile.personal', ['locale' => app()->getLocale()]) }}"
           class="{{ request()->routeIs('faculty.profile.personal') ? 'active' : '' }}">
            <i class="fas fa-user"></i> {{ app()->getLocale() === 'ar' ? 'المعلومات الشخصية' : 'Personal Info' }}
        </a>
        <a href="{{ route('faculty.profile.bio', ['locale' => app()->getLocale()]) }}"
           class="{{ request()->routeIs('faculty.profile.bio') ? 'active' : '' }}">
            <i class="fas fa-align-left"></i> {{ app()->getLocale() === 'ar' ? 'السيرة الذاتية' : 'Biography' }}
        </a>
        <a href="{{ route('faculty.profile.academic', ['locale' => app()->getLocale()]) }}"
           class="{{ request()->routeIs('faculty.profile.academic') ? 'active' : '' }}">
            <i class="fas fa-id-badge"></i> {{ app()->getLocale() === 'ar' ? 'البيانات الأكاديمية' : 'Academic Data' }}
        </a>

        <div class="sidebar-divider"></div>
        <div style="padding:.25rem 1rem; font-size:.7rem; font-weight:700; color:var(--gray-400); text-transform:uppercase; letter-spacing:.06em;">
            {{ app()->getLocale() === 'ar' ? 'السجل الأكاديمي' : 'Academic Record' }}
        </div>

        <a href="{{ route('faculty.qualifications.index', ['locale' => app()->getLocale()]) }}"
           class="{{ request()->routeIs('faculty.qualifications.*') ? 'active' : '' }}">
            <i class="fas fa-graduation-cap"></i> {{ app()->getLocale() === 'ar' ? 'المؤهلات العلمية' : 'Qualifications' }}
        </a>
        <a href="{{ route('faculty.employment.index', ['locale' => app()->getLocale()]) }}"
           class="{{ request()->routeIs('faculty.employment.*') ? 'active' : '' }}">
            <i class="fas fa-briefcase"></i> {{ app()->getLocale() === 'ar' ? 'السيرة الوظيفية' : 'Employment History' }}
        </a>
        <a href="{{ route('faculty.interests', ['locale' => app()->getLocale()]) }}"
           class="{{ request()->routeIs('faculty.interests') ? 'active' : '' }}">
            <i class="fas fa-flask"></i> {{ app()->getLocale() === 'ar' ? 'الاهتمامات البحثية' : 'Research Interests' }}
        </a>
        <a href="{{ route('faculty.identifiers', ['locale' => app()->getLocale()]) }}"
           class="{{ request()->routeIs('faculty.identifiers') ? 'active' : '' }}">
            <i class="fas fa-id-card"></i> {{ app()->getLocale() === 'ar' ? 'المعرّفات الأكاديمية' : 'Academic Identifiers' }}
        </a>

        <div class="sidebar-divider"></div>
        <div style="padding:.25rem 1rem; font-size:.7rem; font-weight:700; color:var(--gray-400); text-transform:uppercase; letter-spacing:.06em;">
            {{ app()->getLocale() === 'ar' ? 'البحث العلمي' : 'Research' }}
        </div>

        <a href="{{ route('faculty.publications.index', ['locale' => app()->getLocale()]) }}"
           class="{{ request()->routeIs('faculty.publications.*') ? 'active' : '' }}">
            <i class="fas fa-book-open"></i> {{ app()->getLocale() === 'ar' ? 'الأبحاث والمنشورات' : 'Publications' }}
        </a>

        <div class="sidebar-divider"></div>

        <a href="{{ route('faculty.requests.index', ['locale' => app()->getLocale()]) }}"
           class="{{ request()->routeIs('faculty.requests.*') ? 'active' : '' }}">
            <i class="fas fa-paper-plane"></i> {{ app()->getLocale() === 'ar' ? 'طلبات التحديث' : 'Update Requests' }}
        </a>
        <a href="{{ route('faculty.profile.preview', ['locale' => app()->getLocale()]) }}" style="color:var(--gold) !important;">
            <i class="fas fa-eye"></i> {{ app()->getLocale() === 'ar' ? 'معاينة الملف' : 'Preview Profile' }}
        </a>
    </nav>
</aside>
