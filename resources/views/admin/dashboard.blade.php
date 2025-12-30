@extends('layouts.admin')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Users -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-blue-100">
                <i class="fas fa-users text-2xl text-blue-600"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Total Users</p>
                <p class="text-3xl font-bold text-gray-900">{{ $total_users ?? 0 }}</p>
            </div>
        </div>
    </div>

    <!-- Completed Assessments -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-green-100">
                <i class="fas fa-check-circle text-2xl text-green-600"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Completed</p>
                <p class="text-3xl font-bold text-gray-900">{{ $completed_assessments ?? 0 }}</p>
            </div>
        </div>
    </div>

    <!-- Avg AI Score -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-purple-100">
                <i class="fas fa-brain text-2xl text-purple-600"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Avg AI Score</p>
                <p class="text-3xl font-bold text-gray-900">{{ number_format($avg_score ?? 0, 1) }}/10</p>
            </div>
        </div>
    </div>

    <!-- Pending Invites -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-orange-100">
                <i class="fas fa-clock text-2xl text-orange-600"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Pending Invites</p>
                <p class="text-3xl font-bold text-gray-900">{{ $pending_invites ?? 0 }}</p>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-lg font-semibold mb-4">Recent Users</h3>
        <div class="overflow-x-auto">
            <table class="min-w-full table-auto">
                <thead>
                    <tr class="bg-gray-50">
                        <th class="px-4 py-2 text-left">Name</th>
                        <th class="px-4 py-2 text-left">Email</th>
                        <th class="px-4 py-2 text-left">Avg Score</th>
                        <th class="px-4 py-2 text-left">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recent_users ?? [] as $user)
                    <tr class="border-b">
                        <td class="px-4 py-2 font-medium">{{ $user->name }}</td>
                        <td class="px-4 py-2 text-gray-600">{{ $user->email }}</td>
                        <td class="px-4 py-2">
                            <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-sm">
                                {{ $user->avg_ai_score ?? 'N/A' }}/10
                            </span>
                        </td>
                        <td class="px-4 py-2">
                            @if($user->resume_path)
                                <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-sm">Resume OK</span>
                            @else
                                <span class="px-2 py-1 bg-orange-100 text-orange-800 rounded-full text-sm">Pending</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="px-4 py-8 text-center text-gray-500">No recent users</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Quick Actions -->
<!-- Quick Actions -->
<div class="bg-white rounded-lg shadow-md p-6">
    <h3 class="text-lg font-semibold mb-6">Quick Actions</h3>
    <div class="space-y-4">
        <a href="/admin/questions/upload" class="block w-full bg-blue-600 text-white py-3 px-4 rounded-lg hover:bg-blue-700 transition">
            <i class="fas fa-upload mr-2"></i>Upload Questions (CSV)
        </a>
        <a href="/admin/invitations" class="block w-full bg-green-600 text-white py-3 px-4 rounded-lg hover:bg-green-700 transition">
            <i class="fas fa-envelope mr-2"></i>Send Invitations
        </a>
        <a href="/admin/users" class="block w-full bg-purple-600 text-white py-3 px-4 rounded-lg hover:bg-purple-700 transition">
            <i class="fas fa-users mr-2"></i>View All Users
        </a>
    </div>
</div>

</div>
@endsection
