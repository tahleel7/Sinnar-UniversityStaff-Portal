@extends('layouts.app')

@section('title', app()->getLocale() === 'ar' ? 'الرئيسية — بوابة أعضاء هيئة التدريس والباحثين' : 'Home — Faculty & Researchers Portal')

@push('styles')
<style>
    /* ── High Contrast Compact Stat Cards (Reduced Spacing & Polished Buttons) ── */
    .metric-cards-section {
        max-width: 1420px;
        margin: -4rem auto 2.5rem;
        padding: 0 2rem;
        position: relative;
        z-index: 25;
    }
    .metrics-grid-row {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.6rem;
    }
    .quick-gateway-card {
        position: relative;
        display: flex !important;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        background: #ffffff;
        border-radius: 20px;
        padding: 1.35rem 1.4rem 1.25rem;
        text-decoration: none !important;
        box-shadow: 0 10px 25px rgba(11, 31, 58, 0.08), 0 2px 6px rgba(11, 31, 58, 0.03);
        border: 2px solid #e2e8f0;
        transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
        overflow: hidden;
        text-align: center;
    }
    .quick-gateway-card .card-accent-bar {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: var(--card-accent, #0284c7);
        transition: height 0.3s ease;
    }
    .quick-gateway-card.card-gold {
        --card-accent: #0284c7;
        --card-accent-glow: rgba(2, 132, 199, 0.35);
        --card-icon-bg: #e0f2fe;
        --card-icon-color: #0284c7;
        --card-border-hover: #0284c7;
        --btn-bg: #f0f9ff;
        --btn-text: #0369a1;
        --btn-hover-bg: #0284c7;
    }
    .quick-gateway-card.card-blue {
        --card-accent: #0369a1;
        --card-accent-glow: rgba(3, 105, 161, 0.35);
        --card-icon-bg: #f0f5fc;
        --card-icon-color: #0369a1;
        --card-border-hover: #0369a1;
        --btn-bg: #eef4fb;
        --btn-text: #075985;
        --btn-hover-bg: #0369a1;
    }
    .quick-gateway-card.card-amber {
        --card-accent: #0284c7;
        --card-accent-glow: rgba(2, 132, 199, 0.35);
        --card-icon-bg: #e0f2fe;
        --card-icon-color: #0284c7;
        --card-border-hover: #0284c7;
        --btn-bg: #f0f9ff;
        --btn-text: #0369a1;
        --btn-hover-bg: #0284c7;
    }
    .quick-gateway-card .gateway-icon-box {
        width: 52px;
        height: 52px;
        border-radius: 50%;
        background: var(--card-icon-bg);
        color: var(--card-icon-color);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        margin: 0 auto 0.55rem;
        transition: all 0.35s ease;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.04);
        border: 2px solid rgba(255, 255, 255, 0.95);
    }
    .quick-gateway-card .gateway-stat-num {
        font-size: 2.35rem;
        font-weight: 900;
        color: #071527;
        line-height: 1;
        margin-bottom: 0.25rem;
        font-family: 'Plus Jakarta Sans', sans-serif;
        letter-spacing: -0.02em;
    }
    .quick-gateway-card .gateway-title {
        color: #0b1f3a;
        font-size: 1.05rem;
        font-weight: 800;
        line-height: 1.3;
        margin: 0 0 0.75rem 0;
        transition: color 0.3s ease;
    }
    .quick-gateway-card .gateway-action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.45rem;
        background: var(--btn-bg);
        color: var(--btn-text);
        font-size: 0.82rem;
        font-weight: 800;
        padding: 0.42rem 1.15rem;
        border-radius: 20px;
        border: 1px solid rgba(0, 0, 0, 0.05);
        transition: all 0.25s ease;
        width: auto;
    }
    .quick-gateway-card .gateway-action-btn i {
        font-size: 0.74rem;
        transition: transform 0.25s ease;
    }
    .quick-gateway-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(7, 21, 39, 0.16), 0 0 0 2px var(--card-border-hover);
        border-color: transparent;
    }
    .quick-gateway-card:hover .card-accent-bar {
        height: 7px;
    }
    .quick-gateway-card:hover .gateway-icon-box {
        background: var(--card-accent);
        color: #ffffff;
        transform: scale(1.1);
        box-shadow: 0 8px 20px var(--card-accent-glow);
    }
    .quick-gateway-card:hover .gateway-title {
        color: var(--card-accent);
    }
    .quick-gateway-card:hover .gateway-stat-num {
        color: var(--card-accent);
    }
    .quick-gateway-card:hover .gateway-action-btn {
        background: var(--btn-hover-bg);
        color: #ffffff;
        box-shadow: 0 4px 12px var(--card-accent-glow);
    }
    html[dir="rtl"] .quick-gateway-card:hover .gateway-action-btn i {
        transform: translateX(-3px);
    }
    html[dir="ltr"] .quick-gateway-card:hover .gateway-action-btn i {
        transform: translateX(3px);
    }

    /* ── Section Header Luxury Styling (Exact Replica from Main Site 8001) ── */
    .portal-section-header {
        text-align: center;
        margin-bottom: 35px;
        position: relative;
    }
    .portal-section-tag {
        display: inline-block;
        font-size: 0.82rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #0284c7;
        background: #e0f2fe;
        padding: 6px 18px;
        border-radius: var(--radius-pill);
        margin-bottom: 12px;
        border: 1.5px solid #bae6fd;
    }
    .portal-section-header h2 {
        font-size: clamp(1.8rem, 3vw, 2.5rem);
        font-weight: 900;
        color: #071527;
        position: relative;
        margin-bottom: 12px;
        line-height: 1.3;
    }
    .portal-section-header p {
        font-size: 1.02rem;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto 16px;
        line-height: 1.6;
    }
    .portal-section-header-line {
        width: 70px;
        height: 3.5px;
        background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
        margin: 0 auto;
        border-radius: 4px;
    }

    /* Section Sub Header Flex Controls */
    .section-title-wrap {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 2rem;
        gap: 1rem;
        flex-wrap: wrap;
    }

    /* Faculty Cards Grid - Modern Academic Luxury Styling */
    .faculty-cards-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.75rem;
        margin-bottom: 3.5rem;
    }
    .fajr-member-box {
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 25px -4px rgba(11, 31, 58, 0.08), 0 2px 8px -2px rgba(11, 31, 58, 0.04);
        transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
        display: flex;
        flex-direction: column;
        position: relative;
    }
    .fajr-member-box::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
        transition: height 0.3s ease;
        z-index: 2;
    }
    .fajr-member-box:hover {
        transform: translateY(-8px);
        box-shadow: 0 22px 45px -8px rgba(7, 21, 39, 0.14), 0 0 0 1.5px #0284c7;
        border-color: transparent;
    }
    .fajr-member-box:hover::before {
        height: 6px;
    }
    .member-top-banner {
        padding: 2.25rem 1.5rem 1.25rem;
        text-align: center;
        background: linear-gradient(180deg, #f0f9ff 0%, #ffffff 100%);
        border-bottom: 1px solid #e0f2fe;
        position: relative;
    }
    .member-photo-frame {
        position: relative;
        width: 120px;
        height: 120px;
        margin: 0 auto 1.25rem;
    }
    .member-photo-circle {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        object-fit: cover;
        border: 3.5px solid #0284c7;
        box-shadow: 0 8px 24px rgba(2, 132, 199, 0.25);
        background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
        transition: transform 0.4s ease, box-shadow 0.4s ease;
        display: block;
    }
    .fajr-member-box:hover .member-photo-circle {
        transform: scale(1.05);
        box-shadow: 0 12px 28px rgba(2, 132, 199, 0.40);
    }
    .member-verified-badge {
        position: absolute;
        bottom: 2px;
        {{ app()->getLocale() === 'ar' ? 'left: 6px;' : 'right: 6px;' }}
        width: 28px;
        height: 28px;
        background: #0284c7;
        color: #ffffff;
        border: 2.5px solid #ffffff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.75rem;
        box-shadow: 0 2px 8px rgba(2, 132, 199, 0.35);
    }
    .member-name-text {
        font-size: 1.22rem;
        font-weight: 800;
        color: #071527;
        line-height: 1.35;
        margin-bottom: 0.4rem;
        transition: color 0.25s ease;
    }
    .fajr-member-box:hover .member-name-text {
        color: #0284c7;
    }
    .member-rank-badge {
        display: inline-flex;
        align-items: center;
        background: #f0f9ff;
        color: #0369a1;
        font-size: 0.82rem;
        font-weight: 800;
        padding: 0.28rem 0.95rem;
        border-radius: 20px;
        margin-bottom: 0.5rem;
        border: 1px solid #bae6fd;
        box-shadow: 0 2px 6px rgba(2, 132, 199, 0.08);
    }
    .member-dept-label {
        font-size: 0.86rem;
        color: #475569;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.45rem;
    }
    .member-info-content {
        padding: 1.35rem 1.5rem 1.5rem;
        flex: 1;
        display: flex;
        flex-direction: column;
    }
    .member-spec-line {
        font-size: 0.85rem;
        color: #1e293b;
        font-weight: 700;
        margin-bottom: 0.85rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        line-height: 1.4;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 0.45rem 0.85rem;
    }
    .member-pills-row {
        display: flex;
        flex-wrap: wrap;
        gap: 0.4rem;
        margin-bottom: 1.25rem;
    }
    .tag-badge-pill {
        background: #f0f9ff;
        color: #0369a1;
        font-size: 0.78rem;
        font-weight: 700;
        padding: 0.28rem 0.8rem;
        border-radius: 20px;
        border: 1px solid #bae6fd;
        transition: all 0.25s ease;
    }
    .fajr-member-box:hover .tag-badge-pill {
        background: #e0f2fe;
        color: #0284c7;
        border-color: #7dd3fc;
    }
    .member-box-bottom {
        margin-top: auto;
        padding-top: 1rem;
        border-top: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .member-stat-pub {
        font-size: 0.82rem;
        font-weight: 800;
        color: #334155;
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        border-radius: 20px;
        padding: 0.38rem 0.85rem;
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
    }
    .member-stat-pub i {
        color: #0284c7;
    }
    .btn-view-profile {
        background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
        color: #ffffff !important;
        font-size: 0.86rem;
        font-weight: 800;
        padding: 0.48rem 1.2rem;
        border-radius: 20px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        box-shadow: 0 4px 14px rgba(2, 132, 199, 0.32);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .btn-view-profile:hover {
        background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%);
        color: #ffffff !important;
        box-shadow: 0 6px 18px rgba(2, 132, 199, 0.5);
        transform: translateY(-2px);
    }

    /* ── Modern Academic Program Cards (Smart Blue Luxury Theme) ── */
    .depts-grid-cards {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.6rem;
        margin-bottom: 3.5rem;
    }
    .dept-card-item {
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 20px;
        padding: 1.5rem 1.6rem 1.35rem;
        box-shadow: 0 10px 25px -4px rgba(11, 31, 58, 0.07), 0 2px 8px -2px rgba(11, 31, 58, 0.03);
        text-decoration: none !important;
        color: inherit;
        transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
        overflow: hidden;
    }
    .dept-card-item::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
        transition: height 0.3s ease;
        z-index: 2;
    }
    .dept-card-item:hover {
        border-color: transparent;
        transform: translateY(-6px);
        box-shadow: 0 20px 40px -8px rgba(2, 132, 199, 0.22), 0 0 0 1.5px #0284c7;
    }
    .dept-card-item:hover::before {
        height: 6px;
    }
    .dept-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1rem;
    }
    .dept-card-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        background: #e0f2fe;
        color: #0284c7;
        border: 1.5px solid #bae6fd;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        flex-shrink: 0;
        transition: all 0.3s ease;
    }
    .dept-card-item:hover .dept-card-icon {
        background: #0284c7;
        color: #ffffff;
        box-shadow: 0 6px 18px rgba(2, 132, 199, 0.35);
        transform: scale(1.08);
    }
    .dept-code-badge {
        font-family: 'Fira Code', monospace;
        font-size: 0.76rem;
        font-weight: 800;
        color: #0369a1;
        background: #f0f9ff;
        border: 1px solid #bae6fd;
        padding: 0.22rem 0.65rem;
        border-radius: 8px;
        letter-spacing: 0.04em;
    }
    .dept-card-name {
        font-size: 1.12rem;
        font-weight: 800;
        color: #071527;
        line-height: 1.4;
        margin-bottom: 0.5rem;
        transition: color 0.25s ease;
    }
    .dept-card-item:hover .dept-card-name {
        color: #0284c7;
    }
    .dept-card-specs {
        font-size: 0.82rem;
        color: #64748b;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.45rem;
        margin-bottom: 1.15rem;
    }
    .dept-card-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-top: 0.95rem;
        border-top: 1px solid #f1f5f9;
        margin-top: auto;
    }
    .dept-faculty-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        background: #f0f9ff;
        color: #0369a1;
        border: 1px solid #bae6fd;
        font-size: 0.82rem;
        font-weight: 800;
        padding: 0.35rem 0.85rem;
        border-radius: 20px;
        transition: all 0.25s ease;
    }
    .dept-card-item:hover .dept-faculty-pill {
        background: #e0f2fe;
        color: #0284c7;
        border-color: #7dd3fc;
    }
    .dept-action-arrow {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        color: #0284c7;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.78rem;
        transition: all 0.3s ease;
    }
    .dept-card-item:hover .dept-action-arrow {
        background: #0284c7;
        color: #ffffff;
        border-color: #0284c7;
        transform: translateX({{ app()->getLocale() === 'ar' ? '-4px' : '4px' }});
        box-shadow: 0 4px 12px rgba(2, 132, 199, 0.35);
    }

    /* ── Publications Cards Showcase (Smart Blue Theme) ── */
    .pubs-grid-cards {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.6rem;
        margin-bottom: 2rem;
    }
    .pub-clean-card {
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 20px;
        padding: 1.45rem 1.6rem 1.35rem;
        box-shadow: 0 10px 25px -4px rgba(11, 31, 58, 0.06), 0 2px 8px -2px rgba(11, 31, 58, 0.02);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
        overflow: hidden;
        transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .pub-clean-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
        transition: height 0.3s ease;
        z-index: 2;
    }
    .pub-clean-card:hover {
        border-color: #0284c7;
        transform: translateY(-6px);
        box-shadow: 0 20px 38px -8px rgba(2, 132, 199, 0.20), 0 0 0 1.5px #0284c7;
    }
    .pub-clean-card:hover::before {
        height: 5px;
    }
    .pub-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        margin-bottom: 1.1rem;
    }
    .pub-type-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        background: #f0f9ff;
        color: #0369a1;
        border: 1px solid #bae6fd;
        font-size: 0.8rem;
        font-weight: 800;
        padding: 0.32rem 0.85rem;
        border-radius: 20px;
        transition: all 0.25s ease;
    }
    .pub-clean-card:hover .pub-type-badge {
        background: #e0f2fe;
        color: #0284c7;
        border-color: #7dd3fc;
    }
    .pub-year-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        background: #f8fafc;
        color: #475569;
        border: 1.5px solid #e2e8f0;
        font-size: 0.82rem;
        font-weight: 800;
        padding: 0.3rem 0.8rem;
        border-radius: 20px;
        font-family: 'Fira Code', monospace;
        letter-spacing: 0.02em;
        transition: all 0.25s ease;
    }
    .pub-clean-card:hover .pub-year-badge {
        background: #0284c7;
        color: #ffffff;
        border-color: #0284c7;
    }
    .pub-card-title {
        font-size: 1.08rem;
        font-weight: 800;
        color: #071527;
        line-height: 1.55;
        margin-bottom: 1.15rem;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: 4.8rem;
    }
    .pub-card-title a {
        color: inherit;
        text-decoration: none !important;
        transition: color 0.25s ease;
    }
    .pub-clean-card:hover .pub-card-title a {
        color: #0284c7;
    }
    .pub-card-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        padding-top: 0.95rem;
        border-top: 1px solid #f1f5f9;
        margin-top: auto;
    }
    .pub-venue-text {
        font-size: 0.8rem;
        color: #64748b;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.4rem;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        max-width: 75%;
    }
    .pub-venue-text i {
        color: #0284c7;
        font-size: 0.72rem;
        flex-shrink: 0;
    }
    .pub-card-action {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        color: #0284c7;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.78rem;
        text-decoration: none !important;
        transition: all 0.3s ease;
        flex-shrink: 0;
    }
    .pub-clean-card:hover .pub-card-action {
        background: #0284c7;
        color: #ffffff;
        border-color: #0284c7;
        transform: translateX({{ app()->getLocale() === 'ar' ? '-4px' : '4px' }});
        box-shadow: 0 4px 12px rgba(2, 132, 199, 0.35);
    }

    @media (max-width: 1200px) {
        .metric-cards-section {
            padding: 0 1.5rem;
            margin-top: -3.5rem;
        }
        .metrics-grid-row {
            gap: 1.2rem;
        }
    }
    @media (max-width: 992px) {
        .metric-cards-section {
            margin-top: -3rem;
            padding: 0 1.25rem;
        }
        .metrics-grid-row {
            grid-template-columns: repeat(3, 1fr);
            gap: 0.85rem;
        }
        .quick-gateway-card {
            padding: 1.15rem 0.85rem 1.05rem;
        }
        .quick-gateway-card .gateway-icon-box {
            width: 44px;
            height: 44px;
            font-size: 19px;
            margin-bottom: 0.4rem;
        }
        .quick-gateway-card .gateway-stat-num {
            font-size: 2rem;
        }
        .quick-gateway-card .gateway-title {
            font-size: 0.92rem;
            margin-bottom: 0.55rem;
        }
        .quick-gateway-card .gateway-action-btn {
            font-size: 0.75rem;
            padding: 0.35rem 0.85rem;
        }
        .faculty-cards-grid { grid-template-columns: 1fr 1fr; }
        .depts-grid-cards { grid-template-columns: 1fr 1fr; }
        .pubs-grid-cards { grid-template-columns: 1fr 1fr; }
    }
    @media (max-width: 768px) {
        .metric-cards-section {
            margin-top: -2.2rem;
            padding: 0 1.25rem;
        }
        .metrics-grid-row {
            grid-template-columns: 1fr;
            gap: 1rem;
            max-width: 420px;
            margin: 0 auto;
        }
        .quick-gateway-card {
            padding: 1.3rem 1.25rem 1.15rem;
        }
        .quick-gateway-card .gateway-icon-box {
            width: 50px;
            height: 50px;
            font-size: 21px;
        }
        .quick-gateway-card .gateway-stat-num {
            font-size: 2.25rem;
        }
        .quick-gateway-card .gateway-title {
            font-size: 1.02rem;
        }
        .quick-gateway-card .gateway-action-btn {
            font-size: 0.82rem;
            padding: 0.4rem 1.1rem;
        }
    }
    @media (max-width: 640px) {
        .metric-cards-section {
            margin-top: -1.8rem;
            padding: 0 1rem;
        }
        .faculty-cards-grid { grid-template-columns: 1fr; }
        .depts-grid-cards { grid-template-columns: 1fr; }
        .pubs-grid-cards { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')

{{-- ── 1. Hero Wave Section (Clean Luxury Focus) ── --}}
<section class="hero-wave-wrapper">
    <div class="hero-wave-container">
        {{-- Text & CTAs (Right in RTL, Left in LTR) with High Contrast Typography --}}
        <div class="hero-text-content">
            <h1 class="hero-main-title">
                <span class="hero-title-light">{{ app()->getLocale() === 'ar' ? 'بوابة أعضاء هيئة التدريس' : 'Faculty & Researchers' }}</span>
                <span class="hero-title-gradient">{{ app()->getLocale() === 'ar' ? 'والباحثين المعتمدين' : 'Official Portal' }}</span>
            </h1>

            <p class="hero-sub-title">
                {{ app()->getLocale() === 'ar'
                    ? 'اكتشف الكفاءات الأكاديمية وتصفح الملفات الشخصية المعتمدة للأساتذة والباحثين، واستعرض الإنتاج العلمي والمشاريع البحثية لمجتمع كلية الفجر للعلوم والتكنولوجيا.'
                    : 'Discover academic competencies, browse verified faculty & researcher profiles, and explore scholarly publications of our academic community.'
                }}
            </p>

            <div class="hero-cta-buttons">
                <a href="{{ route('public.faculty.index', ['locale' => app()->getLocale()]) }}" class="btn-cta-gold">
                    <i class="fas fa-user-friends"></i>
                    <span>{{ app()->getLocale() === 'ar' ? 'تصفح دليل الأساتذة' : 'Browse Faculty Directory' }}</span>
                </a>
                <a href="{{ route('public.publications.index', ['locale' => app()->getLocale()]) }}" class="btn-cta-outline">
                    <i class="fas fa-book-open"></i>
                    <span>{{ app()->getLocale() === 'ar' ? 'الأبحاث والمنشورات' : 'Research & Publications' }}</span>
                </a>
            </div>
        </div>

        {{-- Campus / Faculty Grand Circular Portal Frame (Left in RTL, Right in LTR) --}}
        <div class="hero-circular-frame-wrap">
            {{-- Grand Circular Luxury Showcase Portal --}}
            <div class="hero-circular-portal">
                <img src="{{ asset('images/faculty-members-hero.jpg') }}" alt="{{ app()->getLocale() === 'ar' ? 'أعضاء هيئة التدريس والباحثين — كلية الفجر للعلوم والتكنولوجيا' : 'Faculty Members & Researchers — Al Fajr College of Science and Technology' }}">
            </div>
        </div>
    </div>

    {{-- The Signature Curved Wave with Golden Stroke (Exact curve from image 2) --}}
    <div class="hero-curved-wave">
        <svg viewBox="0 0 1440 95" preserveAspectRatio="none">
            {{-- Gold decorative outline curve --}}
            <path class="wave-accent-stroke" d="M0,60 C400,90 900,10 1440,70 L1440,95 L0,95 Z"></path>
            {{-- Main solid background fill curve --}}
            <path class="wave-fill-bg" d="M0,64 C400,94 900,14 1440,74 L1440,95 L0,95 Z"></path>
        </svg>
    </div>
</section>

{{-- ── 2. High Contrast Compact Metric Cards (Clean, Bold, Focused) ── --}}
<section class="metric-cards-section">
    <div class="metrics-grid-row">
        {{-- Card 1: Academic Programs --}}
        <a href="{{ route('public.departments.index', ['locale' => app()->getLocale()]) }}" class="quick-gateway-card card-gold">
            <div class="card-accent-bar"></div>
            <div class="gateway-icon-box">
                <i class="fas fa-graduation-cap"></i>
            </div>
            <div class="gateway-stat-num">{{ $stats['departments'] ?? 5 }}</div>
            <h3 class="gateway-title">{{ app()->getLocale() === 'ar' ? 'البرامج الأكاديمية' : 'Academic Programs' }}</h3>
            <span class="gateway-action-btn">
                <span>{{ app()->getLocale() === 'ar' ? 'استكشف البرامج' : 'Explore Programs' }}</span>
                <i class="fas fa-arrow-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}"></i>
            </span>
        </a>

        {{-- Card 2: Faculty Members --}}
        <a href="{{ route('public.faculty.index', ['locale' => app()->getLocale()]) }}" class="quick-gateway-card card-blue">
            <div class="card-accent-bar"></div>
            <div class="gateway-icon-box">
                <i class="fas fa-user-tie"></i>
            </div>
            <div class="gateway-stat-num">{{ $stats['faculty'] ?? 2 }}</div>
            <h3 class="gateway-title">{{ app()->getLocale() === 'ar' ? 'أعضاء هيئة التدريس' : 'Faculty Members' }}</h3>
            <span class="gateway-action-btn">
                <span>{{ app()->getLocale() === 'ar' ? 'تصفح الدليل الأكاديمي' : 'Browse Directory' }}</span>
                <i class="fas fa-arrow-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}"></i>
            </span>
        </a>

        {{-- Card 3: Research & Journal --}}
        <a href="{{ route('public.publications.index', ['locale' => app()->getLocale()]) }}" class="quick-gateway-card card-amber">
            <div class="card-accent-bar"></div>
            <div class="gateway-icon-box">
                <i class="fas fa-microscope"></i>
            </div>
            <div class="gateway-stat-num">{{ $stats['publications'] ?? 3 }}</div>
            <h3 class="gateway-title">{{ app()->getLocale() === 'ar' ? 'أبحاث ومنشورات محكمة' : 'Scholarly Publications' }}</h3>
            <span class="gateway-action-btn">
                <span>{{ app()->getLocale() === 'ar' ? 'دليل الأبحاث والمجلة' : 'Explore Research' }}</span>
                <i class="fas fa-arrow-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}"></i>
            </span>
        </a>
    </div>
</section>

{{-- ── 3. Faculty Members Showcase Section ── --}}
<div class="container" style="max-width:1560px; padding:0 2.5rem; margin-bottom:5rem;">
    {{-- Main Luxury Section Header (Oxford/Main Site Style) --}}
    <div class="portal-section-header">
        <span class="portal-section-tag">{{ app()->getLocale() === 'ar' ? 'نخبة الكفاءات' : 'Faculty Competencies' }}</span>
        <h2>{{ app()->getLocale() === 'ar' ? 'أعضاء هيئة التدريس والباحثين' : 'Faculty Members & Researchers' }}</h2>
        <p>{{ app()->getLocale() === 'ar' ? 'الملفات الأكاديمية والمهنية المعتمدة لنخبة الأساتذة والباحثين في كلية الفجر للعلوم والتكنولوجيا' : 'Verified academic and professional portfolios of esteemed faculty members and researchers' }}</p>
        <div class="portal-section-header-line"></div>
    </div>

    <div class="section-title-wrap">
        <span style="font-size:0.92rem; font-weight:700; color:#64748b;">
            <i class="fas fa-user-check" style="color:#0284c7;"></i>
            {{ app()->getLocale() === 'ar' ? 'الملفات الأكاديمية النشطة والمحدثة' : 'Active and verified faculty profiles' }}
        </span>
        <a href="{{ route('public.faculty.index', ['locale' => app()->getLocale()]) }}" class="btn-cta-gold" style="font-size:.88rem; padding:.55rem 1.4rem;">
            <span>{{ app()->getLocale() === 'ar' ? 'عرض الدليل الأكاديمي كاملاً' : 'View Full Directory' }}</span>
            <i class="fas fa-arrow-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}"></i>
        </a>
    </div>

    <div class="faculty-cards-grid">
        @foreach($featuredFaculty as $member)
        <div class="fajr-member-box">
            <div class="member-top-banner">
                <div class="member-photo-frame">
                    <img src="{{ $member->photo_url }}" alt="{{ $member->full_name }}" class="member-photo-circle">
                    <span class="member-verified-badge" title="{{ app()->getLocale() === 'ar' ? 'عضو معتمد' : 'Verified Faculty' }}">
                        <i class="fas fa-check"></i>
                    </span>
                </div>
                <h3 class="member-name-text">{{ $member->full_name }}</h3>
                @if($member->academicRank)
                <div>
                    <span class="member-rank-badge">
                        <i class="fas fa-award" style="margin-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}: 4px; color:#0284c7;"></i>
                        {{ app()->getLocale() === 'ar' ? $member->academicRank?->name_ar : $member->academicRank?->name_en }}
                    </span>
                </div>
                @endif
                <div class="member-dept-label">
                    <i class="fas fa-university" style="font-size:.78rem; color:#0284c7;"></i>
                    <span>{{ app()->getLocale() === 'ar' ? $member->department?->name_ar : $member->department?->name_en }}</span>
                </div>
            </div>

            <div class="member-info-content">
                @if($member->sub_specialization)
                <div class="member-spec-line">
                    <i class="fas fa-brain" style="color:#0284c7; font-size:.82rem;"></i>
                    <span>{{ $member->sub_specialization }}</span>
                </div>
                @endif

                @if($member->researchInterests->isNotEmpty())
                <div class="member-pills-row">
                    @foreach($member->researchInterests->take(3) as $interest)
                    <span class="tag-badge-pill">{{ app()->getLocale() === 'ar' ? $interest->name_ar : $interest->name_en }}</span>
                    @endforeach
                </div>
                @endif

                <div class="member-box-bottom">
                    <span class="member-stat-pub">
                        <i class="fas fa-file-lines"></i>
                        <span>{{ $member->publications->count() }} {{ app()->getLocale() === 'ar' ? 'بحث موثق' : 'Publications' }}</span>
                    </span>
                    <a href="{{ route('public.faculty.show', ['locale' => app()->getLocale(), 'slug' => $member->slug]) }}" class="btn-view-profile">
                        <span>{{ app()->getLocale() === 'ar' ? 'عرض الملف' : 'View Profile' }}</span>
                        <i class="fas fa-arrow-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}" style="font-size:.75rem;"></i>
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- ── 4. Academic Programs Showcase ── --}}
    <div id="departments-section" class="portal-section-header" style="margin-top:4rem;">
        <span class="portal-section-tag" style="background:#e0f2fe; color:#0284c7; border-color:#bae6fd;">{{ app()->getLocale() === 'ar' ? 'البرامج الأكاديمية' : 'Academic Programs' }}</span>
        <h2>{{ app()->getLocale() === 'ar' ? 'البرامج الأكاديمية' : 'Academic Programs' }}</h2>
        <p>{{ app()->getLocale() === 'ar' ? 'استعرض الكادر التدريسي والأبحاث المعتمدة مصنفة وفق البرامج الأكاديمية بكلية الفجر' : 'Explore faculty staff and scientific publications categorized by academic program' }}</p>
        <div class="portal-section-header-line"></div>
    </div>

    <div class="section-title-wrap">
        <span style="font-size:0.92rem; font-weight:700; color:#64748b;">
            <i class="fas fa-layer-group" style="color:#0284c7;"></i>
            {{ app()->getLocale() === 'ar' ? 'البرامج التخصصية المعتمدة' : 'Accredited academic programs' }}
        </span>
        <a href="{{ route('public.departments.index', ['locale' => app()->getLocale()]) }}" class="btn-lang-pill">
            <span>{{ app()->getLocale() === 'ar' ? 'جميع البرامج الأكاديمية' : 'All Academic Programs' }}</span>
            <i class="fas fa-arrow-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}"></i>
        </a>
    </div>

    <div class="depts-grid-cards">
        @foreach($departments as $dept)
        @php
            $icons = [
                'CSIT' => 'fa-laptop-code',
                'EEE'  => 'fa-bolt',
                'MLS'  => 'fa-microscope',
                'AFS'  => 'fa-chart-pie',
                'BSC'  => 'fa-atom',
            ];
            $icon = $icons[$dept->code] ?? 'fa-graduation-cap';
        @endphp
        <a href="{{ route('public.departments.show', ['locale' => app()->getLocale(), 'slug' => $dept->slug]) }}" class="dept-card-item">
            <div>
                <div class="dept-card-header">
                    <div class="dept-card-icon">
                        <i class="fas {{ $icon }}"></i>
                    </div>
                    @if($dept->code)
                    <span class="dept-code-badge">{{ $dept->code }}</span>
                    @endif
                </div>

                <div class="dept-card-name">
                    {{ app()->getLocale() === 'ar' ? $dept->name_ar : $dept->name_en }}
                </div>

                @if($dept->specializations_count > 0)
                <div class="dept-card-specs">
                    <i class="fas fa-layer-group" style="color:#0284c7; font-size:.78rem;"></i>
                    <span>{{ $dept->specializations_count }} {{ app()->getLocale() === 'ar' ? 'تخصصات دقيقة معتمدة' : 'Specializations' }}</span>
                </div>
                @endif
            </div>

            <div class="dept-card-footer">
                <span class="dept-faculty-pill">
                    <i class="fas fa-user-graduate"></i>
                    <span>{{ $dept->faculty_members_count }} {{ app()->getLocale() === 'ar' ? ($dept->faculty_members_count == 1 ? 'عضو هيئة تدريس' : ($dept->faculty_members_count == 2 ? 'عضوان بهيئة التدريس' : ($dept->faculty_members_count >= 3 && $dept->faculty_members_count <= 10 ? 'أعضاء هيئة تدريس' : 'عضو هيئة تدريس'))) : 'Faculty Members' }}</span>
                </span>
                <span class="dept-action-arrow">
                    <i class="fas fa-arrow-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}"></i>
                </span>
            </div>
        </a>
        @endforeach
    </div>

    {{-- ── 5. Scholarly Research & Publications Showcase ── --}}
    <div id="publications-section" class="portal-section-header" style="margin-top:4.5rem;">
        <span class="portal-section-tag" style="background:#e0f2fe; color:#0284c7; border-color:#bae6fd;">{{ app()->getLocale() === 'ar' ? 'الإنتاج العلمي' : 'Scholarly Output' }}</span>
        <h2>{{ app()->getLocale() === 'ar' ? 'الأبحاث والمنشورات' : 'Research & Publications' }}</h2>
        <p>{{ app()->getLocale() === 'ar' ? 'أحدث الأبحاث العلمية والأوراق المحكمة المنشورة لأعضاء هيئة التدريس والباحثين' : 'Latest peer-reviewed scientific research and publications by faculty members' }}</p>
        <div class="portal-section-header-line"></div>
    </div>

    <div class="section-title-wrap">
        <span style="font-size:0.92rem; font-weight:700; color:#64748b;">
            <i class="fas fa-microscope" style="color:#0284c7;"></i>
            {{ app()->getLocale() === 'ar' ? 'أحدث الأبحاث العلمية المعتمدة' : 'Recent Verified Publications' }}
        </span>
        <a href="{{ route('public.publications.index', ['locale' => app()->getLocale()]) }}" class="btn-lang-pill">
            <span>{{ app()->getLocale() === 'ar' ? 'جميع الأبحاث والمنشورات' : 'All Research & Publications' }}</span>
            <i class="fas fa-arrow-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}"></i>
        </a>
    </div>

    <div class="pubs-grid-cards">
        @forelse($recentPublications as $pub)
        @php
            $typeIcons = [
                'journal_article'  => 'fa-newspaper',
                'conference_paper' => 'fa-chalkboard-teacher',
                'book'             => 'fa-book',
                'book_chapter'     => 'fa-book-open',
                'thesis'           => 'fa-graduation-cap',
            ];
            $typeIcon = $typeIcons[$pub->publication_type] ?? 'fa-file-lines';
            $pubUrl = $pub->doi ? "https://doi.org/{$pub->doi}" : route('public.publications.index', ['locale' => app()->getLocale(), 'search' => $pub->title]);
        @endphp
        <div class="pub-clean-card">
            <div>
                {{-- Top: Type Badge & Year Badge --}}
                <div class="pub-card-top">
                    <span class="pub-type-badge">
                        <i class="fas {{ $typeIcon }}"></i>
                        <span>{{ $pub->type_label }}</span>
                    </span>
                    <span class="pub-year-badge">
                        <i class="far fa-calendar-alt"></i>
                        <span>{{ $pub->publication_year }}</span>
                    </span>
                </div>

                {{-- Title --}}
                <h4 class="pub-card-title">
                    <a href="{{ $pubUrl }}" @if($pub->doi) target="_blank" rel="noopener noreferrer" @endif title="{{ $pub->title }}">
                        {{ $pub->title }}
                    </a>
                </h4>
            </div>

            {{-- Footer: Venue & Action Link --}}
            <div class="pub-card-footer">
                @if($pub->journal_or_conference_name)
                <span class="pub-venue-text" title="{{ $pub->journal_or_conference_name }}">
                    <i class="fas fa-bookmark"></i>
                    <span>{{ Str::limit($pub->journal_or_conference_name, 40) }}</span>
                </span>
                @else
                <span class="pub-venue-text" style="color:#94a3b8;">
                    <i class="fas fa-university"></i>
                    <span>كلية الفجر للعلوم والتكنولوجيا</span>
                </span>
                @endif

                <a href="{{ $pubUrl }}" @if($pub->doi) target="_blank" rel="noopener noreferrer" @endif class="pub-card-action" title="{{ app()->getLocale() === 'ar' ? 'عرض البحث' : 'View Publication' }}">
                    <i class="fas fa-arrow-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}"></i>
                </a>
            </div>
        </div>
        @empty
        <div style="grid-column: 1 / -1; text-align: center; padding: 3rem; background: #f8fafc; border: 1.5px dashed #cbd5e1; border-radius: 18px; color: #64748b;">
            <i class="fas fa-book-open" style="font-size: 2.2rem; color: #94a3b8; margin-bottom: 0.8rem;"></i>
            <p style="font-size: 1rem; font-weight: 700; margin: 0;">{{ app()->getLocale() === 'ar' ? 'لا توجد أبحاث منشورة حالياً' : 'No publications available yet' }}</p>
        </div>
        @endforelse
    </div>
</div>

@endsection

