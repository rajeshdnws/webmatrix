@extends('layouts.web.app')

@section('title', 'Dashboard')

@section('content')
    <section class="bg-slate-950 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="rounded-[2rem] border border-slate-800 bg-slate-900/95 p-10 shadow-2xl">
                <div class="flex flex-col gap-8 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <p class="text-sm uppercase tracking-[0.3em] text-orange-400">Dashboard</p>
                        <h1 class="mt-4 text-4xl font-bold text-white">Welcome back, {{ auth()->user()->name }}.</h1>
                        <p class="mt-4 max-w-2xl text-slate-400">Your frontend account is active. Use the dashboard to run performance analyses, manage your profile, and track your e-commerce results.</p>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="{{ url('/analyze') }}" class="inline-flex items-center justify-center rounded-full bg-orange-500 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-orange-500/15 hover:bg-orange-400 transition">Run Speed Test</a>
                        <a href="{{ route('profile.edit') }}" class="inline-flex items-center justify-center rounded-full border border-slate-700 bg-slate-950 px-6 py-3 text-sm font-semibold text-slate-100 hover:border-orange-400 hover:text-orange-300 transition">Edit Profile</a>
                    </div>
                </div>

                <div class="mt-10 grid gap-6 md:grid-cols-3">
                    <div class="rounded-3xl border border-slate-800 bg-slate-950/80 p-6">
                        <p class="text-sm uppercase tracking-[0.3em] text-slate-500">Overview</p>
                        <p class="mt-4 text-3xl font-bold text-white">Fast insights</p>
                        <p class="mt-3 text-sm text-slate-400">Quickly access analytics and site audit tools from one place.</p>
                    </div>
                    <div class="rounded-3xl border border-slate-800 bg-slate-950/80 p-6">
                        <p class="text-sm uppercase tracking-[0.3em] text-slate-500">Profile</p>
                        <p class="mt-4 text-3xl font-bold text-white">Secure settings</p>
                        <p class="mt-3 text-sm text-slate-400">Update your account details and password anytime.</p>
                    </div>
                    <div class="rounded-3xl border border-slate-800 bg-slate-950/80 p-6">
                        <p class="text-sm uppercase tracking-[0.3em] text-slate-500">Support</p>
                        <p class="mt-4 text-3xl font-bold text-white">Always available</p>
                        <p class="mt-3 text-sm text-slate-400">Get help from our team whenever you need it.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
