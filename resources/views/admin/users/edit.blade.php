{{-- resources/views/admin/users/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Editing User Account')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
        <div class="p-8 border-b border-gray-100 flex items-center bg-gray-50/50">
            <div class="h-16 w-16 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold text-2xl mr-5 shadow-xl">
                 {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div>
                 <h2 class="text-xl font-bold text-gray-900">{{ $user->name }}</h2>
                 <p class="text-xs text-gray-500 font-mono mt-1">{{ $user->email }}</p>
            </div>
        </div>

        <form action="{{ route('admin.users.update', $user) }}" method="POST" class="p-8 space-y-6">
            @csrf @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="name" class="block text-xs font-semibold text-gray-500 uppercase tracking-widest mb-2">Name</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" class="w-full h-11 border border-gray-200 rounded-lg px-4 focus:ring-2 focus:ring-blue-100 focus:border-blue-400 outline-none transition" required>
                    @error('name')<span class="text-xs text-red-500 mt-1">{{ $message }}</span>@enderror
                </div>
                <div>
                    <label for="email" class="block text-xs font-semibold text-gray-500 uppercase tracking-widest mb-2">Email Address</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" class="w-full h-11 border border-gray-200 rounded-lg px-4 focus:ring-2 focus:ring-blue-100 focus:border-blue-400 outline-none transition" required>
                    @error('email')<span class="text-xs text-red-500 mt-1">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="role" class="block text-xs font-semibold text-gray-500 uppercase tracking-widest mb-2">System Role</label>
                    <select name="role" id="role" class="w-full h-11 border border-gray-200 rounded-lg px-4 focus:ring-2 focus:ring-blue-100 focus:border-blue-400 outline-none transition" required>
                        @foreach($roles as $role)
                            <option value="{{ $role->name }}" {{ old('role', $user->roles->first()?->name) == $role->name ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $role->name)) }}</option>
                        @endforeach
                    </select>
                    @error('role')<span class="text-xs text-red-500 mt-1">{{ $message }}</span>@enderror
                </div>
                <div>
                    <label for="rdc_center_id" class="block text-xs font-semibold text-gray-500 uppercase tracking-widest mb-2">RDC Center</label>
                    <select name="rdc_center_id" id="rdc_center_id" class="w-full h-11 border border-gray-200 rounded-lg px-4 focus:ring-2 focus:ring-blue-100 focus:border-blue-400 outline-none transition">
                        <option value="">N/A (HQ Multi-region)</option>
                        @foreach($rdcCenters as $rdc)
                            <option value="{{ $rdc->id }}" {{ old('rdc_center_id', $user->rdc_center_id) == $rdc->id ? 'selected' : '' }}>{{ $rdc->name }}</option>
                        @endforeach
                    </select>
                    @error('rdc_center_id')<span class="text-xs text-red-500 mt-1">{{ $message }}</span>@enderror
                </div>
            </div>

            <div>
                <label for="phone" class="block text-xs font-semibold text-gray-500 uppercase tracking-widest mb-2">Contact Number</label>
                <input type="text" name="phone" id="phone" value="{{ old('phone', $user->phone) }}" class="w-full h-11 border border-gray-200 rounded-lg px-4 focus:ring-2 focus:ring-blue-100 focus:border-blue-400 outline-none transition shadow-sm">
            </div>

            <div class="p-8 bg-amber-50 rounded-xl border border-amber-200 space-y-4 shadow-inner">
                <h3 class="text-xs font-bold text-amber-800 uppercase tracking-widest">Update Credentials</h3>
                <p class="text-xs text-amber-700 italic border-l-2 border-amber-300 pl-3">Leave password fields blank if you do not want to change the existing login credentials.</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                    <div>
                        <label for="password" class="block text-xs font-semibold text-slate-700 uppercase tracking-widest mb-2">New Password</label>
                        <input type="password" name="password" id="password" class="w-full h-11 border border-amber-300 rounded-lg px-4 focus:ring-2 focus:ring-amber-200 focus:border-amber-500 outline-none transition shadow-sm">
                        @error('password')<span class="text-xs text-red-500 mt-1">{{ $message }}</span>@enderror
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 uppercase tracking-widest mb-2">Confirm New Password</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" class="w-full h-11 border border-amber-300 rounded-lg px-4 focus:ring-2 focus:ring-amber-200 focus:border-amber-500 outline-none transition shadow-sm">
                    </div>
                </div>
            </div>

            <div class="pt-6 flex justify-end space-x-3">
                <a href="{{ route('admin.users.index') }}" class="px-6 py-2.5 bg-gray-100 text-gray-700 font-bold rounded-lg hover:bg-gray-200 transition focus:ring-2 focus:ring-gray-300">Cancel Changes</a>
                <button type="submit" class="px-8 py-2.5 bg-slate-900 text-white font-bold rounded-lg hover:bg-slate-800 transition shadow-lg shadow-gray-200">Update Account</button>
            </div>
        </form>
    </div>
</div>
@endsection
