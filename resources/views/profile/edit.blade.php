@extends('layouts.app')

@section('title', 'Account Security & Profile')

@section('content')
<div class="max-w-7xl mx-auto space-y-8">
    <div class="bg-white border border-gray-100 p-8 rounded-2xl shadow-sm shadow-blue-50/50">
        <h3 class="text-lg font-black text-slate-800 uppercase tracking-widest mb-6 border-b pb-4 border-slate-50 flex items-center">
            <i class="fa-solid fa-user-gear text-blue-500 me-3"></i> Profile Information
        </h3>
        <div class="max-w-xl">
            @include('profile.partials.update-profile-information-form')
        </div>
    </div>

    <div class="bg-white border border-gray-100 p-8 rounded-2xl shadow-sm shadow-blue-50/50">
        <h3 class="text-lg font-black text-slate-800 uppercase tracking-widest mb-6 border-b pb-4 border-slate-50 flex items-center">
            <i class="fa-solid fa-key text-amber-500 me-3"></i> Security Credentials
        </h3>
        <div class="max-w-xl">
            @include('profile.partials.update-password-form')
        </div>
    </div>

    <div class="bg-white border border-gray-100 p-8 rounded-2xl shadow-sm shadow-blue-50/50 border-t-4 border-t-rose-500">
        <h3 class="text-lg font-black text-rose-800 uppercase tracking-widest mb-6 border-b pb-4 border-slate-50 flex items-center">
            <i class="fa-solid fa-triangle-exclamation text-rose-500 me-3"></i> Risk Zone
        </h3>
        <div class="max-w-xl">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</div>
@endsection
