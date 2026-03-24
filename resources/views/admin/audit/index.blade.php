{{-- resources/views/admin/audit/index.blade.php --}}
@extends('layouts.app')

@section('title', 'System Audit & Event Logs')

@section('content')
<div class="space-y-6">
    <!-- Filter Bar -->
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 shadow-lg shadow-gray-50/50">
        <form action="{{ route('admin.audit.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div>
                <label for="user_id" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Performed By</label>
                <select name="user_id" id="user_id" class="w-full h-11 border border-gray-200 rounded-lg px-3 focus:ring-4 focus:ring-blue-100 focus:border-blue-400 outline-none transition">
                    <option value="">All Staff</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>{{ $user->name }} ({{ ucfirst($user->roles->first()?->name) }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="action" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Action Type</label>
                <select name="action" id="action" class="w-full h-11 border border-gray-200 rounded-lg px-3">
                    <option value="">All Actions</option>
                    <option value="create" {{ request('action') == 'create' ? 'selected' : '' }}>CREATED</option>
                    <option value="update" {{ request('action') == 'update' ? 'selected' : '' }}>UPDATED</option>
                    <option value="delete" {{ request('action') == 'delete' ? 'selected' : '' }}>DELETED</option>
                    <option value="login" {{ request('action') == 'login' ? 'selected' : '' }}>LOGIN</option>
                    <option value="confirm" {{ request('action') == 'confirm' ? 'selected' : '' }}>CONFIRM</option>
                </select>
            </div>
            <div>
                <label for="model_type" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Resource</label>
                <input type="text" name="model_type" value="{{ request('model_type') }}" placeholder="Order, Product..." class="w-full h-11 border border-gray-200 rounded-lg px-4 focus:ring-4 focus:ring-slate-100 focus:border-slate-400 outline-none transition uppercase text-xs font-black">
            </div>
            <div>
                <label for="date_from" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">From Date</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full h-11 border border-gray-200 rounded-lg px-3">
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full h-11 bg-slate-900 text-white font-bold rounded-lg hover:bg-slate-800 transition shadow-lg shadow-slate-100 ring-2 ring-slate-900">Execute Audit</button>
            </div>
        </form>
    </div>

    <!-- Audit Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 uppercase text-[10px] font-bold tracking-widest border-b border-gray-100">
                        <th class="px-8 py-5">Occurred At</th>
                        <th class="px-8 py-5">User Account</th>
                        <th class="px-8 py-5 text-center">Action</th>
                        <th class="px-8 py-5">Resource Type</th>
                        <th class="px-8 py-5 font-mono">Reference #</th>
                        <th class="px-8 py-5 text-right">IP Footprint</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-[13px] text-gray-700">
                    @forelse($logs as $log)
                    <tr class="hover:bg-slate-50 transition border-l-4 border-transparent hover:border-blue-500">
                        <td class="px-8 py-4 font-medium">{{ $log->created_at->format('d M Y H:i:s') }}</td>
                        <td class="px-8 py-4">
                            <div class="flex items-center">
                                <span class="h-8 w-8 rounded-full bg-slate-100 flex items-center justify-center text-[10px] font-bold text-slate-600 border border-slate-200 mr-3">{{ strtoupper(substr($log->user->name ?? 'SYS', 0, 1)) }}</span>
                                <span class="font-bold text-slate-800">{{ $log->user->name ?? 'System Process' }}</span>
                            </div>
                        </td>
                        <td class="px-8 py-4 text-center">
                            @php
                                $actionColors = [
                                    'create'  => 'bg-emerald-100 text-emerald-700',
                                    'update'  => 'bg-blue-100 text-blue-700',
                                    'delete'  => 'bg-rose-100 text-rose-700',
                                    'login'   => 'bg-purple-100 text-purple-700',
                                    'confirm' => 'bg-amber-100 text-amber-700',
                                ];
                                $color = $actionColors[strtolower($log->action)] ?? 'bg-slate-100 text-slate-700';
                            @endphp
                            <span class="px-2 py-1 rounded text-[10px] uppercase font-black {{ $color }}">
                                {{ $log->action }}
                            </span>
                        </td>
                        <td class="px-8 py-4 font-mono font-bold text-slate-500 text-xs">{{ class_basename($log->auditable_type) }}</td>
                        <td class="px-8 py-4 font-mono text-slate-400 text-xs">{{ $log->auditable_id }}</td>
                        <td class="px-8 py-4 text-right font-mono text-[11px] text-slate-500">{{ $log->ip_address }}</td>
                    </tr>
                    @empty
                    <tr>
                         <td colspan="6" class="px-8 py-20 text-center text-slate-400 italic">No forensic logs found matching the filter criteria.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($logs->hasPages())
        <div class="px-8 py-5 bg-slate-50 border-t border-slate-100">
            {{ $logs->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
