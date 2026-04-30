@extends('layouts.app')

@section('title', 'Boarding House Management System')

@section('content')
    <section class="grid min-h-[80vh] items-center gap-10 lg:grid-cols-[1.1fr_0.9fr]">
        <div>
            <div class="mb-8 inline-flex">
                <img src="{{ asset('images/unistay-logo.png') }}" alt="UniStay logo" class="landing-logo object-contain">
            </div>
            <p class="text-sm font-semibold uppercase tracking-wide text-slate-500">Group 5 Final Project</p>
            <h1 class="mt-3 max-w-3xl text-4xl font-bold tracking-tight text-slate-950 sm:text-5xl">
                UniStay Boarding House Management System
            </h1>
            <p class="mt-5 max-w-2xl text-base leading-7 text-slate-600">
                Manage rooms, tenants, monthly billing, payments, maintenance requests, reports, and tenant self-service access from one Laravel application.
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('login') }}" class="rounded-md bg-slate-900 px-5 py-3 text-sm font-semibold text-white hover:bg-slate-700">Login</a>
                <a href="{{ route('register') }}" class="rounded-md border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-800 hover:bg-white">Tenant Register</a>
            </div>
            <p class="mt-6 text-sm text-slate-500">
                Team members: Engaña, Riel Jake; Escala, Joshua G; Reboquio Jr., Albert E.
            </p>
        </div>

        <div class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <h2 class="text-lg font-semibold text-slate-950">Included modules</h2>
            <div class="mt-5 grid gap-3 sm:grid-cols-2">
                @foreach (['Room Management', 'Tenant Management', 'Billing', 'Payments', 'Maintenance', 'Reports'] as $module)
                    <div class="rounded-md border border-slate-200 px-4 py-3 text-sm font-medium text-slate-700">
                        {{ $module }}
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
