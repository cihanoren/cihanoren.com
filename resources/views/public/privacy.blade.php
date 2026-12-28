@extends('layouts.public')

@section('title', __('messages.privacy_title') . ' — CihanÖren')

@section('content')

@php
    $linkClass = 'text-white underline decoration-white/30 underline-offset-4 hover:decoration-white transition-colors';
    $googlePolicyUrl = 'https://developers.google.com/terms/api-services-user-data-policy';
    $permissionsUrl = 'https://myaccount.google.com/permissions';
    $contactEmail = 'cihanoren1@gmail.com';

    // Escape the translated sentence first, then swap in our own link markup for :link.
    $withLink = function (string $key, string $href, string $text, bool $external) use ($linkClass) {
        $attrs = $external ? ' target="_blank" rel="noopener"' : '';
        $link = '<a href="' . e($href) . '"' . $attrs . ' class="' . $linkClass . '">' . e($text) . '</a>';

        return str_replace(':link', $link, e(__('messages.' . $key)));
    };

    $sections = [
        ['h' => 'privacy_who_h',       'body' => e(__('messages.privacy_who_body'))],
        ['h' => 'privacy_access_h',    'body' => e(__('messages.privacy_access_body'))],
        ['h' => 'privacy_use_h',       'body' => e(__('messages.privacy_use_body'))],
        ['h' => 'privacy_storage_h',   'body' => e(__('messages.privacy_storage_body'))],
        ['h' => 'privacy_sharing_h',   'body' => e(__('messages.privacy_sharing_body'))],
        ['h' => 'privacy_google_h',    'body' => $withLink('privacy_google_body', $googlePolicyUrl, __('messages.privacy_google_h'), true)],
        ['h' => 'privacy_retention_h', 'body' => $withLink('privacy_retention_body', $permissionsUrl, $permissionsUrl, true)],
        ['h' => 'privacy_contact_h',   'body' => $withLink('privacy_contact_body', 'mailto:' . $contactEmail, $contactEmail, false)],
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
                <span class="mono text-[12px] tracking-[0.18em] uppercase text-zinc-400">{{ __('messages.privacy_updated') }}</span>
            </div>
            <h1 class="boot b2 display font-semibold text-white leading-[0.98] mb-5 max-w-3xl"
                style="font-size: clamp(2.6rem, 6.5vw, 5rem);">
                {{ __('messages.privacy_title') }}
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
