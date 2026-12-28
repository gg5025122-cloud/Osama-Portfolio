@extends('layouts.auth')

@section('title', __('Sign-in failed'))

@section('meta-description', __('Sign-in failed'))

@section('content')

    <section class="mx-auto max-w-md border border-[var(--auth-border)] bg-[var(--auth-panel)] p-8">

        <div class="mb-6 flex items-center gap-3 border-b border-[var(--auth-border)] pb-5">
            <span class="flex h-11 w-11 items-center justify-center border border-rose-500/40
                         bg-rose-500/10 text-rose-500">
                <i data-lucide="shield-alert" class="h-5 w-5" aria-hidden="true"></i>
            </span>
            <p class="font-mono text-xs font-bold uppercase tracking-widest text-rose-500">
                AUTH // DENIED
            </p>
        </div>

        <h1 class="font-display text-3xl font-bold tracking-tight text-slate-900">
            {{ __('Sign-in failed') }}
        </h1>

        <p role="alert" class="mt-3 text-sm leading-relaxed text-slate-500">
            {{ __('Invalid login details.') }}
        </p>

        <a href="{{ route('login') }}"
           class="btn-vermilion mt-8 inline-flex w-full items-center justify-center
                  gap-2 px-6 py-3.5 font-mono text-xs font-bold uppercase tracking-wider text-white">

            <i data-lucide="refresh-cw" class="h-4 w-4" aria-hidden="true"></i>

            {{ __('Try Again') }}

        </a>

    </section>

@endsection
