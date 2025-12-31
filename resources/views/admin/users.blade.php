@extends('layouts.admin')

@section('content')
<div class="min-h-screen bg-gray-50 py-12 px-6">
    <div class="max-w-7xl mx-auto">
        <!-- HEADER WITH STATS -->
        <div class="bg-white rounded-3xl p-8 shadow-xl border border-gray-200 mb-8">
            <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6 mb-8">
                <div>
                    <h1 class="text-4xl font-bold text-gray-900 mb-2">
                        <i class="fas fa-users mr-4 text-indigo-600"></i>
                        Candidates
                    </h1>
                    <p class="text-xl text-gray-600 font-semibold">Manage your talent pool ({{ $total_users ?? 0 }})</p>
                </div>
                <a href="/admin/invitations" 
                   class="px-8 py-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-bold text-lg shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300 flex items-center gap-3 whitespace-nowrap">
                    <i class="fas fa-plus"></i>
                    Invite New Candidates
                </a>
            </div>

            <!-- CLEAN STATS -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-md hover:shadow-lg transition-all">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-indigo-100 rounded-2xl flex items-center justify-center">
                            <i class="fas fa-file-pdf text-2xl text-indigo-600"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-600">With Resumes</p>
                            <p class="text-3xl font-black text-gray-900">{{ $users->where('resumes.count', '>', 0)->count() }}</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-md hover:shadow-lg transition-all">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-green-100 rounded-2xl flex items-center justify-center">
                            <i class="fas fa-chart-line text-2xl text-green-600"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-600">Completed Tests</p>
                            <p class="text-3xl font-black text-gray-900">{{ $users->sum(fn($u) => $u->userAssessments->where('is_completed', 1)->count()) }}</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-gray-200 shadow-md hover:shadow-lg transition-all">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-orange-100 rounded-2xl flex items-center justify-center">
                            <i class="fas fa-clock text-2xl text-orange-600"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-600">Pending Review</p>
                            <p class="text-3xl font-black text-gray-900">{{ $users->where('resumes.count', '>', 0)->where(fn($u) => $u->userAssessments->where('is_completed', 1)->count() == 0)->count() }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- CLEAN TABLE -->
        <div class="bg-white rounded-3xl shadow-xl border border-gray-200 overflow-hidden">
            <div class="p-8 border-b border-gray-200">
                <h2 class="text-2xl font-bold text-gray-900 mb-2">All Candidates</h2>
                <p class="text-gray-600">Review resumes, assessments, and manage your hiring pipeline</p>
            </div>
            
            <div class="overflow-x-auto">
                <table id="usersTable" class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-900 uppercase tracking-wider">Candidate</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-900 uppercase tracking-wider">Contact</th>
                            <th class="px-6 py-4 text-center text-xs font-bold text-gray-900 uppercase tracking-wider">Resume Status</th>
                            <th class="px-6 py-4 text-center text-xs font-bold text-gray-900 uppercase tracking-wider">Assessments</th>
                            <th class="px-6 py-4 text-right text-xs font-bold text-gray-900 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($users as $user)
                        <tr class="hover:bg-gray-50 transition-colors group">
                            <!-- Candidate -->
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-700 font-semibold text-sm">
                                        {{ strtoupper(substr($user->name, 0, 2)) }}
                                    </div>
                                    <div>
                                        <div class="font-bold text-gray-900 group-hover:text-indigo-600 transition-colors">{{ $user->name }}</div>
                                        <div class="text-sm text-gray-500">{{ $user->created_at->diffForHumans() }}</div>
                                    </div>
                                </div>
                            </td>
                            
                            <!-- Contact -->
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-gray-900 max-w-[250px] truncate">{{ $user->email }}</div>
                            </td>
                            
                            <!-- Resume Status -->
                            <td class="px-6 py-4 text-center">
                                @if($user->resumes->count() > 0)
                                    <div class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-green-100 text-green-800 text-xs font-medium rounded-full">
                                        <i class="fas fa-check-circle text-green-500 text-sm"></i>
                                        {{ $user->resumes->count() }} {{ Str::plural('Resume', $user->resumes->count()) }}
                                    </div>
                                @else
                                    <div class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-orange-100 text-orange-800 text-xs font-medium rounded-full">
                                        <i class="fas fa-clock text-orange-500 text-sm"></i>
                                        Pending
                                    </div>
                                @endif
                            </td>
                            
                            <!-- Assessments -->
                            <td class="px-6 py-4 text-center">
                                @php $completed = $user->userAssessments->where('is_completed', 1)->count(); @endphp
                                @if($completed > 0)
                                    <div class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-100 text-blue-800 text-xs font-medium rounded-full">
                                        <i class="fas fa-chart-line text-blue-500 text-sm"></i>
                                        {{ $completed }} Complete
                                    </div>
                                @else
                                    <div class="inline-flex items-center px-3 py-1.5 bg-gray-100 text-gray-600 text-xs font-medium rounded-full">
                                        <i class="fas fa-minus text-gray-400 text-sm"></i>
                                        No Tests
                                    </div>
                                @endif
                            </td>
                            
                            <!-- Actions -->
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    @if($user->resumes->count() > 0)
                                        <a href="{{ route('admin.resume.pdf', $user->id) }}" 
                                           class="p-2.5 text-green-600 hover:bg-green-50 hover:text-green-700 rounded-xl transition-all group"
                                           title="Download Latest Resume">
                                            <i class="fas fa-download text-lg"></i>
                                        </a>
                                    @endif
                                    <a href="/admin/users/{{ $user->id }}/assessments" 
                                       class="p-2.5 text-indigo-600 hover:bg-indigo-50 hover:text-indigo-700 rounded-xl transition-all group"
                                       title="View Assessments">
                                        <i class="fas fa-eye text-lg"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-20 text-center">
                                <div class="flex flex-col items-center justify-center max-w-md mx-auto">
                                    <div class="w-20 h-20 bg-gray-100 rounded-2xl flex items-center justify-center mb-6">
                                        <i class="fas fa-users text-3xl text-gray-400"></i>
                                    </div>
                                    <h3 class="text-2xl font-bold text-gray-900 mb-2">No candidates yet</h3>
                                    <p class="text-lg text-gray-600 mb-8">Start building your talent pool by inviting candidates</p>
                                    <a href="/admin/invitations" class="bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-3 rounded-xl font-bold shadow-lg hover:shadow-xl transition-all inline-flex items-center gap-2">
                                        <i class="fas fa-plus"></i>
                                        Invite Candidates Now
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('#usersTable').DataTable({
        responsive: true,
        pageLength: 10,
        dom: '<"flex flex-col sm:flex-row justify-between items-center gap-4 p-6 bg-gray-50 rounded-t-lg"lf><"overflow-x-auto px-6 pb-6"rt><"flex flex-col sm:flex-row justify-between items-center gap-4 p-6 bg-gray-50 rounded-b-lg"ip>',
        language: {
            search: "",
            searchPlaceholder: "🔍 Search candidates...",
            lengthMenu: "Show _MENU_ per page",
            info: "Showing _START_ to _END_ of _TOTAL_ candidates",
            infoEmpty: "No candidates",
            infoFiltered: "(filtered from _MAX_ total)",
            paginate: {
                first: "«",
                last: "»",
                next: "›",
                previous: "‹"
            }
        },
        columnDefs: [
            { targets: [2, 3, 4], orderable: false }
        ],
        order: [[0, 'desc']]
    });
});
</script>
@endpush
