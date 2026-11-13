@extends('layouts.app')

@section('title', $title.' — NOAD')
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($subtitle), 160))

@section('content')

<div class="noad-static-page">

    {{-- ── BARRE SYSTÈME ──────────────────────────────────────────── --}}

    <div class="static-sys-bar font-mono">
        <div class="static-sys-inner">
            <span class="sys-left">
                <span class="dot-red">■</span>
                NOAD — NO ADVANTAGE
            </span>
            <span class="sys-right">
                ALGÉRIE / COD / LIVRAISON NATIONALE
            </span>
        </div>
    </div>


    {{-- ── EN-TÊTE PAGE ───────────────────────────────────────────── --}}

    <div class="static-page-header">
        <div class="static-container">

            {{-- BREADCRUMB --}}
            <nav class="static-breadcrumb font-mono" aria-label="Fil d'Ariane">
                <a href="{{ route('home') }}">ACCUEIL</a>
                <span class="bc-sep">/</span>
                <span class="bc-current">{{ strtoupper($title) }}</span>
            </nav>

            {{-- TITRE --}}
            <h1 class="static-title">{{ $title }}</h1>

            @if(!empty($subtitle))
                <p class="static-subtitle">{{ $subtitle }}</p>
            @endif

        </div>
    </div>


    {{-- ── CORPS ──────────────────────────────────────────────────── --}}

    <div class="static-container static-body-wrap">

        <div class="static-body">
            {!! $content !!}
        </div>

        {{-- SIDEBAR NAVIGATION PAGES ──────────────────────────────── --}}
        <aside class="static-sidebar font-mono">

            <span class="sidebar-label">INFORMATIONS</span>

            <nav class="sidebar-nav">

                <a href="{{ route('shipping') }}"
                   class="{{ request()->routeIs('shipping') ? 'is-active' : '' }}">
                    LIVRAISON
                </a>

                <a href="{{ route('returns') }}"
                   class="{{ request()->routeIs('returns') ? 'is-active' : '' }}">
                    RETOURS
                </a>

                <a href="{{ route('faq') }}"
                   class="{{ request()->routeIs('faq') ? 'is-active' : '' }}">
                    FAQ
                </a>

                <a href="{{ route('cgv') }}"
                   class="{{ request()->routeIs('cgv') ? 'is-active' : '' }}">
                    CGV
                </a>

                <a href="{{ route('legal') }}"
                   class="{{ request()->routeIs('legal') ? 'is-active' : '' }}">
                    MENTIONS LÉGALES
                </a>

                <a href="{{ route('about') }}"
                   class="{{ request()->routeIs('about*') ? 'is-active' : '' }}">
                    À PROPOS
                </a>

                <a href="{{ route('contact') }}"
                   class="{{ request()->routeIs('contact*') ? 'is-active' : '' }}">
                    CONTACT
                </a>

            </nav>

        </aside>

    </div>

</div>


{{-- ── STYLES ──────────────────────────────────────────────────────── --}}

<style>

/* ── BASE ──────────────────────────────────────────────────────────── */

.noad-static-page {
    width: 100%;
    min-height: 100vh;
    background-color: #0c0c0c;
    color: #e5e5e5;
    font-family: 'Barlow Condensed', -apple-system, BlinkMacSystemFont, sans-serif;
    box-sizing: border-box;
}

.noad-static-page a {
    color: inherit;
    text-decoration: none;
}

.noad-static-page *,
.noad-static-page *::before,
.noad-static-page *::after {
    box-sizing: border-box;
}

/* ── BARRE SYSTÈME ──────────────────────────────────────────────────── */

.static-sys-bar {
    background-color: #070707;
    border-bottom: 1px solid #1a1a1a;
    padding: 10px 0;
    font-size: 10px;
    letter-spacing: 0.12em;
    color: #777777;
}

.static-sys-inner {
    max-width: 1440px;
    margin: 0 auto;
    padding: 0 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
}

.sys-left {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #999999;
}

.dot-red {
    color: #d32f2f;
    font-size: 7px;
}

/* ── EN-TÊTE ────────────────────────────────────────────────────────── */

.static-page-header {
    padding: 48px 0 40px;
    border-bottom: 1px solid #1a1a1a;
}

.static-container {
    max-width: 1440px;
    margin: 0 auto;
    padding: 0 40px;
}

.static-breadcrumb {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 10px;
    letter-spacing: 0.15em;
    color: #666666;
    margin-bottom: 24px;
}

.static-breadcrumb a:hover { color: #ffffff; }
.bc-sep { color: #333333; }
.bc-current { color: #aaaaaa; }

.static-title {
    font-size: clamp(40px, 5vw, 64px);
    font-weight: 900;
    letter-spacing: 0.04em;
    line-height: 0.95;
    margin: 0 0 16px;
    color: #ffffff;
    text-transform: uppercase;
}

.static-subtitle {
    font-size: 15px;
    color: #888888;
    max-width: 640px;
    margin: 0;
    line-height: 1.55;
}

/* ── CORPS + SIDEBAR ────────────────────────────────────────────────── */

.static-body-wrap {
    display: grid;
    grid-template-columns: 1fr 240px;
    gap: 64px;
    padding-top: 56px;
    padding-bottom: 80px;
    align-items: start;
}

/* ── CORPS TEXTE ────────────────────────────────────────────────────── */

.static-body {
    min-width: 0;
}

/* Sections de contenu */
.static-body .page-section {
    margin-bottom: 48px;
    padding-bottom: 48px;
    border-bottom: 1px solid #161616;
}

.static-body .page-section:last-child {
    border-bottom: none;
    margin-bottom: 0;
}

.static-body .section-kicker {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    font-family: 'SFMono-Regular', Consolas, Menlo, monospace;
    font-size: 10px;
    letter-spacing: 0.18em;
    color: #d32f2f;
    margin-bottom: 12px;
}

.static-body h2 {
    font-size: 22px;
    font-weight: 900;
    letter-spacing: 0.04em;
    margin: 0 0 16px;
    color: #ffffff;
    text-transform: uppercase;
}

.static-body h3 {
    font-family: 'SFMono-Regular', Consolas, Menlo, monospace;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.15em;
    color: #aaaaaa;
    margin: 24px 0 10px;
    text-transform: uppercase;
}

.static-body p {
    font-size: 15px;
    color: #999999;
    line-height: 1.65;
    margin: 0 0 14px;
}

.static-body ul,
.static-body ol {
    padding-left: 20px;
    margin: 0 0 14px;
}

.static-body li {
    font-size: 15px;
    color: #999999;
    line-height: 1.65;
    margin-bottom: 6px;
}

.static-body strong {
    color: #cccccc;
    font-weight: 700;
}

/* Boîtes info */
.static-body .info-box {
    background: #101010;
    border: 1px solid #242424;
    border-left: 3px solid #d32f2f;
    padding: 20px 24px;
    margin: 24px 0;
}

.static-body .info-box p {
    margin: 0;
    font-size: 13px;
    color: #aaaaaa;
}

/* Tableau */
.static-body .data-table {
    width: 100%;
    border-collapse: collapse;
    margin: 20px 0;
}

.static-body .data-table th,
.static-body .data-table td {
    text-align: left;
    padding: 10px 16px;
    font-size: 13px;
    border-bottom: 1px solid #1a1a1a;
}

.static-body .data-table th {
    font-family: 'SFMono-Regular', Consolas, Menlo, monospace;
    font-size: 10px;
    letter-spacing: 0.12em;
    color: #666666;
    background: #0a0a0a;
}

.static-body .data-table td {
    color: #aaaaaa;
}

.static-body .data-table tr:last-child td {
    border-bottom: none;
}

/* FAQ accordéon */
.static-body .faq-item {
    border-bottom: 1px solid #1a1a1a;
    padding: 20px 0;
}

.static-body .faq-q {
    font-size: 15px;
    font-weight: 700;
    color: #e5e5e5;
    cursor: pointer;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 16px;
}

.static-body .faq-q::after {
    content: '+';
    font-family: 'SFMono-Regular', Consolas, Menlo, monospace;
    font-size: 18px;
    color: #d32f2f;
    flex-shrink: 0;
    transition: transform 0.2s;
}

.static-body .faq-item.is-open .faq-q::after {
    transform: rotate(45deg);
}

.static-body .faq-a {
    display: none;
    padding-top: 12px;
    font-size: 14px;
    color: #888888;
    line-height: 1.65;
}

.static-body .faq-item.is-open .faq-a {
    display: block;
}

/* Contact block */
.static-body .contact-channel {
    display: flex;
    align-items: flex-start;
    gap: 20px;
    padding: 24px;
    border: 1px solid #1e1e1e;
    margin-bottom: 16px;
    background: #0d0d0d;
}

.static-body .contact-channel__icon {
    font-family: 'SFMono-Regular', Consolas, Menlo, monospace;
    font-size: 11px;
    letter-spacing: 0.12em;
    color: #d32f2f;
    padding: 8px 10px;
    border: 1px solid #2a1010;
    white-space: nowrap;
    flex-shrink: 0;
}

.static-body .contact-channel__label {
    font-family: 'SFMono-Regular', Consolas, Menlo, monospace;
    font-size: 10px;
    letter-spacing: 0.15em;
    color: #666666;
    display: block;
    margin-bottom: 4px;
}

.static-body .contact-channel__value {
    font-size: 15px;
    color: #e5e5e5;
    font-weight: 700;
}

.static-body .contact-channel__note {
    font-size: 12px;
    color: #666666;
    margin-top: 4px;
    display: block;
}

/* ── SIDEBAR ────────────────────────────────────────────────────────── */

.static-sidebar {
    position: sticky;
    top: 100px;
}

.sidebar-label {
    display: block;
    font-size: 9px;
    letter-spacing: 0.18em;
    color: #555555;
    margin-bottom: 16px;
    padding-bottom: 10px;
    border-bottom: 1px solid #1a1a1a;
}

.sidebar-nav {
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.sidebar-nav a {
    display: block;
    font-size: 11px;
    letter-spacing: 0.14em;
    color: #666666;
    padding: 8px 12px;
    border-left: 2px solid transparent;
    transition: all 0.15s;
}

.sidebar-nav a:hover {
    color: #cccccc;
    border-left-color: #333333;
}

.sidebar-nav a.is-active {
    color: #ffffff;
    border-left-color: #d32f2f;
    font-weight: 700;
}

/* ── RESPONSIVE ─────────────────────────────────────────────────────── */

@media (max-width: 1024px) {
    .static-body-wrap {
        grid-template-columns: 1fr;
        gap: 48px;
    }

    .static-sidebar {
        position: static;
        order: -1;
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        align-items: center;
    }

    .sidebar-label {
        margin-bottom: 0;
        padding-bottom: 0;
        border-bottom: none;
        width: 100%;
    }

    .sidebar-nav {
        flex-direction: row;
        flex-wrap: wrap;
        gap: 4px;
    }

    .sidebar-nav a {
        border-left: none;
        border-bottom: 2px solid transparent;
        padding: 6px 10px;
    }

    .sidebar-nav a:hover {
        border-left-color: transparent;
        border-bottom-color: #333333;
    }

    .sidebar-nav a.is-active {
        border-left-color: transparent;
        border-bottom-color: #d32f2f;
    }
}

@media (max-width: 640px) {
    .static-sys-inner,
    .static-container {
        padding-left: 20px;
        padding-right: 20px;
    }

    .static-page-header {
        padding: 32px 0 28px;
    }

    .static-body-wrap {
        padding-top: 36px;
        padding-bottom: 60px;
    }

    .static-sys-inner {
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
    }
}

</style>


{{-- ── SCRIPT FAQ ACCORDÉON ──────────────────────────────────────────── --}}

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.faq-item').forEach(function (item) {
        var q = item.querySelector('.faq-q');
        if (q) {
            q.addEventListener('click', function () {
                item.classList.toggle('is-open');
            });
        }
    });
});
</script>

@endsection
