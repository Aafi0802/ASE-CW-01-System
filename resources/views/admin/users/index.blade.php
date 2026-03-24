{{-- resources/views/admin/users/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Manage Staff & Users')

@section('content')
<div class="space-y-6">
    <!-- Filter Bar -->
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <form action="{{ route('admin.users.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label for="search" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Search</label>
                <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Name or email..." class="w-full h-10 border border-gray-200 rounded-lg px-3 focus:ring-2 focus:ring-blue-100 focus:border-blue-400 outline-none transition">
            </div>
            <div>
                <label for="role" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Role</label>
                <select name="role" id="role" class="w-full h-10 border border-gray-200 rounded-lg px-3 focus:ring-2 focus:ring-blue-100 focus:border-blue-400 outline-none transition">
                    <option value="">All Roles</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->name }}" {{ request('role') == $role->name ? 'selected' : '' }}>{{ ucfirst($role->name) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="rdc_center_id" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">RDC Center</label>
                <select name="rdc_center_id" id="rdc_center_id" class="w-full h-10 border border-gray-200 rounded-lg px-3 focus:ring-2 focus:ring-blue-100 focus:border-blue-400 outline-none transition">
                    <option value="">All Regions</option>
                    @foreach($rdcCenters as $rdc)
                        <option value="{{ $rdc->id }}" {{ request('rdc_center_id') == $rdc->id ? 'selected' : '' }}>{{ $rdc->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end space-x-2">
                <button type="submit" class="flex-1 h-10 bg-slate-900 text-white font-semibold rounded-lg hover:bg-slate-800 transition">Filter</button>
                <a href="{{ route('admin.users.create') }}" class="h-10 px-4 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition flex items-center justify-center">+ New User</a>
            </div>
        </form>
    </div>

    <!-- Users Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="bg-gray-50 text-gray-500 uppercase text-[10px] font-bold tracking-widest border-b border-gray-100">
                        <th class="px-6 py-4">User</th>
                        <th class="px-6 py-4">Role</th>
                        <th class="px-6 py-4">RDC</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($users as $user)
                    <tr class="hover:bg-gray-50/50 transition whitespace-nowrap">
                        <td class="px-6 py-5">
                            <div class="flex items-center">
                                <div class="h-10 w-10 rounded-full bg-slate-100 border border-gray-200 flex items-center justify-center text-slate-600 font-bold mr-3 shadow-sm">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <p class="font-bold text-gray-900">{{ $user->name }}</p>
                                    <p class="text-[11px] text-gray-500">{{ $user->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-5">
                            @foreach($user->roles as $role)
                                <span class="px-2 py-1 rounded bg-slate-100 text-slate-700 text-[10px] font-bold uppercase tracking-tight">{{ $role->name }}</span>
                            @endforeach
                        </td>
                        <td class="px-6 py-5 text-gray-600 truncate max-w-[150px]">{{ $user->rdcCenter->name ?? 'N/A' }}</td>
                        <td class="px-6 py-5 text-center">
                            @if($user->is_active)
                                <span class="px-2 py-1 rounded-full bg-green-100 text-green-700 text-[10px] font-bold uppercase">Active</span>
                            @else
                                <span class="px-2 py-1 rounded-full bg-red-100 text-red-700 text-[10px] font-bold uppercase">Inactive</span>
                            @endif
                        </td>
                        <td class="px-6 py-5">
                            <div class="flex items-center justify-end space-x-3">
                                @can('update', $user)
                                <a href="{{ route('admin.users.edit', $user) }}" class="p-1.5 text-blue-600 hover:bg-blue-50 rounded transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </a>
                                @endcan

                                @can('toggleActive', $user)
                                <form action="{{ route('admin.users.toggle-active', $user) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="p-1.5 text-amber-600 hover:bg-amber-50 rounded transition" title="{{ $user->is_active ? 'Deactivate' : 'Activate' }}">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path></svg>
                                    </button>
                                </form>
                                @endcan

                                @can('delete', $user)
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" 
                                      x-data 
                                      @submit.prevent="if(confirm('Are you sure you want to delete this user?')) $el.submit()">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-1.5 text-red-600 hover:bg-red-50 rounded transition" title="Delete User">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                                @endcan
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-500">No users found matching your criteria.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100">
            {{ $users->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
