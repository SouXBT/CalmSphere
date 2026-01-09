<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-8">
                <a href="{{ route('admin.dashboard') }}" class="text-blue-600 hover:text-blue-800 flex items-center gap-2 mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Back to Dashboard
                </a>
                <h1 class="text-2xl font-bold text-gray-900 mb-2">Appointment Reports</h1>
                <p class="text-gray-500">Filter and analyze therapy appointment data</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                    <div class="text-2xl font-bold text-gray-900 mb-1">{{ $stats['total'] }}</div>
                    <div class="text-sm text-gray-500">Total</div>
                </div>
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                    <div class="text-2xl font-bold text-blue-600 mb-1">{{ $stats['scheduled'] }}</div>
                    <div class="text-sm text-gray-500">Scheduled</div>
                </div>
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                    <div class="text-2xl font-bold text-green-600 mb-1">{{ $stats['completed'] }}</div>
                    <div class="text-sm text-gray-500">Completed</div>
                </div>
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                    <div class="text-2xl font-bold text-red-600 mb-1">{{ $stats['cancelled'] }}</div>
                    <div class="text-sm text-gray-500">Cancelled</div>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 mb-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Filters</h2>
                <form method="GET" action="{{ route('admin.reports.appointments') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Start Date</label>
                        <input type="date" name="start_date" value="{{ request('start_date') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">End Date</label>
                        <input type="date" name="end_date" value="{{ request('end_date') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">All Status</option>
                            <option value="scheduled" {{ request('status') == 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Therapist</label>
                        <select name="therapist_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">All Therapists</option>
                            @foreach($therapists as $therapist)
                            <option value="{{ $therapist->id }}" {{ request('therapist_id') == $therapist->id ? 'selected' : '' }}>{{ $therapist->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="md:col-span-4 flex gap-2">
                        <button type="submit" class="px-6 py-2 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition-colors">
                            Apply Filters
                        </button>
                        <a href="{{ route('admin.reports.appointments') }}" class="px-6 py-2 bg-gray-200 text-gray-700 font-semibold rounded-lg hover:bg-gray-300 transition-colors">
                            Clear
                        </a>
                    </div>
                </form>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="text-left py-4 px-6 text-sm font-semibold text-gray-600">User</th>
                                <th class="text-left py-4 px-6 text-sm font-semibold text-gray-600">Therapist</th>
                                <th class="text-left py-4 px-6 text-sm font-semibold text-gray-600">Date & Time</th>
                                <th class="text-left py-4 px-6 text-sm font-semibold text-gray-600">Type</th>
                                <th class="text-left py-4 px-6 text-sm font-semibold text-gray-600">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($appointments as $appointment)
                            <tr class="border-t border-gray-100 hover:bg-gray-50">
                                <td class="py-4 px-6 text-sm text-gray-900">{{ $appointment->user->name }}</td>
                                <td class="py-4 px-6 text-sm text-gray-900">{{ $appointment->therapist->name }}</td>
                                <td class="py-4 px-6 text-sm text-gray-600">{{ $appointment->appointment_time->format('M d, Y H:i') }}</td>
                                <td class="py-4 px-6 text-sm">
                                    <span class="px-3 py-1 bg-purple-100 text-purple-600 rounded-full text-xs font-medium">
                                        {{ ucfirst($appointment->type) }}
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-sm">
                                    <span class="px-3 py-1 rounded-full text-xs font-medium
                                        @if($appointment->status == 'completed') bg-green-100 text-green-600
                                        @elseif($appointment->status == 'scheduled') bg-blue-100 text-blue-600
                                        @else bg-red-100 text-red-600
                                        @endif">
                                        {{ ucfirst($appointment->status) }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-gray-500">No appointments found</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="px-6 py-4 border-t border-gray-100">
                    {{ $appointments->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
