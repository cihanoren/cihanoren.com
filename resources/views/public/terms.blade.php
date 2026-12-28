@extends('layouts.public')

@section('title', __('messages.terms_title') . ' — CihanÖren')

@section('content')

@php
    $linkClass = 'text-white underline decoration-white/30 underline-offset-4 hover:decoration-white transition-colors';
    $permissionsUrl = 'https://myaccount.google.com/permissions';
    $contactEmail = 'cihanoren1@gmail.com';

    // Escape the translated sentence first, then swap in our own link markup for :link.
    $withLink = function (string $key, string $href, string $text, bool $external) use ($linkClass) {
        $attrs = $external ? ' target="_blank" rel="noopener"' : '';
        $link = '<a href="' . e($href) . '"' . $attrs . ' class="' . $linkClass . '">' . e($text) . '</a>';

        return str_replace(':link', $link, e(__('messages.' . $key)));
    };

    $sections = [
        ['h' => 'terms_who_h',     'body' => e(__('messages.terms_who_body'))],
        ['h' => 'terms_does_h',    'body' => e(__('messages.terms_does_body'))],
        ['h' => 'terms_asis_h',    'body' => e(__('messages.terms_asis_body'))],
        ['h' => 'terms_access_h',  'body' => $withLink('terms_access_body', $permissionsUrl, $permissionsUrl, true)],
        ['h' => 'terms_data_h',    'body' => e(__('messages.terms_data_body'))],
        ['h' => 'terms_changes_h', 'body' => e(__('messages.terms_changes_body'))],
        ['h' => 'terms_contact_h', 'body' => $withLink('terms_contact_body', 'mailto:' . $contactEmail, $contactEmail, false)],
    ];
@endphp

<div class="lux -mt-20">

    {{-- ambient --}}
    <div class="aurora" style="top:-8%; right:-8%; width:48vw; height:48vw; max-width:740px; max-height:740px;
         background: radial-gradient(circle at 50% 50%, rgba(129,140,248,.16), transparent 62%); animation: drift1 22s ease-in-out infinite;"></div>
    <div class="grain"></div>

    {{-- ── Hero band ─────────────────────────────────────────────────── --}}
    <section class="relative" style="z-index:2;">
        <div class="relative max-w-7xl mx-auto px-6 pt-28 pb-8" style="z-index:2;">
            <div class="boot b1 flex items-center gap-4 mb-8">
                <span class="h-px w-12 bg-white/25"></span>
                <span class="mono text-[12px] tracking-[0.18em] uppercase text-zinc-400">{{ __('messages.terms_updated') }}</span>
            </div>
            <h1 class="boot b2 display font-semibold text-white leading-[0.98] mb-5 max-w-3xl"
                style="font-size: clamp(2.6rem, 6.5vw, 5rem);">
                {{ __('messages.terms_title') }}
            </h1>
        </div>
    </section>

    {{-- ── Body ──────────────────────────────────────────────────────── --}}
    <section class="relative" style="z-index:2;">
        <div class="max-w-7xl mx-auto px-6 pb-32 pt-6">
            <div class="max-w-3xl space-y-10">
                @foreach($sections as $section)
                    <div>
                        <h2 class="display text-xl md:text-2xl font-semibold text-white mb-3">{{ __('messages.' . $section['h']) }}</h2>
                        {{-- body is pre-escaped above; only our own link markup is unescaped --}}
                        <p class="text-zinc-300 text-base leading-relaxed">{!! $section['body'] !!}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

</div>

@endsection
