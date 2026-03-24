{{-- resources/views/admin/users/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Create New Staff Account')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
        <div class="p-8 border-b border-gray-100">
            <h2 class="text-xl font-bold text-gray-900">User Account Details</h2>
            <p class="text-sm text-gray-500 mt-1">Fill in the fields below to create a new personnel account and assign appropriate permissions.</p>
        </div>

        <form action="{{ route('admin.users.store') }}" method="POST" class="p-8 space-y-6">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="name" class="block text-xs font-semibold text-gray-500 uppercase tracking-widest mb-2">FullName</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" class="w-full h-11 border border-gray-200 rounded-lg px-4 focus:ring-2 focus:ring-blue-100 focus:border-blue-400 outline-none transition" required>
                    @error('name')<span class="text-xs text-red-500 mt-1">{{ $message }}</span>@enderror
                </div>
                <div>
                    <label for="email" class="block text-xs font-semibold text-gray-500 uppercase tracking-widest mb-2">Email Address</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" class="w-full h-11 border border-gray-200 rounded-lg px-4 focus:ring-2 focus:ring-blue-100 focus:border-blue-400 outline-none transition" required>
                    @error('email')<span class="text-xs text-red-500 mt-1">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="role" class="block text-xs font-semibold text-gray-500 uppercase tracking-widest mb-2">System Role</label>
                    <select name="role" id="role" class="w-full h-11 border border-gray-200 rounded-lg px-4 focus:ring-2 focus:ring-blue-100 focus:border-blue-400 outline-none transition" required>
                        <option value="">Select Role</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->name }}" {{ old('role') == $role->name ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $role->name)) }}</option>
                        @endforeach
                    </select>
                    @error('role')<span class="text-xs text-red-500 mt-1">{{ $message }}</span>@enderror
                </div>
                <div>
                    <label for="rdc_center_id" class="block text-xs font-semibold text-gray-500 uppercase tracking-widest mb-2">RDC Center (Optional)</label>
                    <select name="rdc_center_id" id="rdc_center_id" class="w-full h-11 border border-gray-200 rounded-lg px-4 focus:ring-2 focus:ring-blue-100 focus:border-blue-400 outline-none transition">
                        <option value="">N/A (HQ Multi-region)</option>
                        @foreach($rdcCenters as $rdc)
                            <option value="{{ $rdc->id }}" {{ old('rdc_center_id') == $rdc->id ? 'selected' : '' }}>{{ $rdc->name }}</option>
                        @endforeach
                    </select>
                    @error('rdc_center_id')<span class="text-xs text-red-500 mt-1">{{ $message }}</span>@enderror
                </div>
            </div>

            <div>
                <label for="phone" class="block text-xs font-semibold text-gray-500 uppercase tracking-widest mb-2">Contact Number</label>
                <input type="text" name="phone" id="phone" value="{{ old('phone') }}" class="w-full h-11 border border-gray-200 rounded-lg px-4 focus:ring-4 focus:ring-blue-50/50 focus:border-blue-400 outline-none transition" placeholder="+94 XX XXX XXXX">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 p-6 bg-slate-50 rounded-xl border border-slate-200">
                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-600 uppercase tracking-widest mb-2">Password</label>
                    <input type="password" name="password" id="password" class="w-full h-11 border border-slate-300 rounded-lg px-4 focus:ring-2 focus:ring-blue-200 focus:border-blue-500 outline-none transition shadow-sm" required>
                    @error('password')<span class="text-xs text-red-500 mt-1">{{ $message }}</span>@enderror
                </div>
                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold text-slate-600 uppercase tracking-widest mb-2">Confirm Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="w-full h-11 border border-slate-300 rounded-lg px-4 focus:ring-2 focus:ring-blue-200 focus:border-blue-500 outline-none transition shadow-sm" required>
                </div>
            </div>

            <div class="pt-6 flex justify-end space-x-3">
                <a href="{{ route('admin.users.index') }}" class="px-6 py-2.5 bg-gray-100 text-gray-700 font-bold rounded-lg hover:bg-gray-200 transition">Cancel</a>
                <button type="submit" class="px-8 py-2.5 bg-slate-900 text-white font-bold rounded-lg hover:bg-slate-800 transition shadow-lg shadow-gray-200">Create Account</button>
            </div>
        </form>
    </div>
</div>
@endsection
