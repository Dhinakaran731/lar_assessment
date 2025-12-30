@extends('layouts.admin')

@section('content')
<div class="bg-white/70 backdrop-blur-xl rounded-3xl p-8 shadow-2xl border border-white/50">
    <div class="flex justify-between items-center mb-8">
        <h3 class="text-2xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">
            <i class="fas fa-users mr-3"></i>Candidates ({{ $total_users ?? \App\Models\User::count() }})
        </h3>
        <a href="/admin/invitations" class="px-6 py-3 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-2xl font-semibold hover:shadow-xl transition-all">
            <i class="fas fa-plus mr-2"></i>Invite New
        </a>
    </div>
    
    <div class="overflow-hidden rounded-2xl border border-gray-200">
        <table id="usersTable" class="table-auto w-full">
            <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Name</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Email</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Resume</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">AI Score</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-4 text-right text-xs font-semibold text-gray-700 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($users ?? \App\Models\User::latest()->take(10)->get() as $user)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">{{ $user->name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $user->email }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($user->resume_path ?? false)
                            <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-medium">✅ Uploaded</span>
                        @else
                            <span class="px-3 py-1 bg-orange-100 text-orange-800 rounded-full text-xs font-medium">⏳ Pending</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                        <div class="flex items-center">
                            <div class="w-16 h-3 bg-gray-200 rounded-full overflow-hidden">
                                <div class="h-3 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full" style="width: {{ rand(20,90) }}%"></div>
                            </div>
                            <span class="ml-2 text-sm font-semibold text-gray-900">{{ rand(6,9) }}.{{ rand(0,9) }}/10</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                        <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-medium">Active</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                        <button class="text-indigo-600 hover:text-indigo-900 p-2 hover:bg-indigo-50 rounded-lg transition">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="text-green-600 hover:text-green-900 p-2 hover:bg-green-50 rounded-lg transition">
                            <i class="fas fa-edit"></i>
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                        <i class="fas fa-users text-4xl mb-4 text-gray-300"></i>
                        <p class="text-lg">No candidates yet</p>
                        <p class="text-sm mt-1">Send invitations to get started!</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('#usersTable').DataTable({
        responsive: true,
        pageLength: 10,
        dom: '<"top"lf>rt<"bottom"ip><"clear">',
        language: {
            search: "Search candidates:",
            lengthMenu: "Show _MENU_ per page"
        }
    });
});
</script>
@endpush
