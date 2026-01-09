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
                <h1 class="text-2xl font-bold text-gray-900 mb-2">Mood Reports</h1>
                <p class="text-gray-500">Filter and analyze mood tracking data</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                    <div class="text-2xl font-bold text-gray-900 mb-1">{{ $stats['total'] }}</div>
                    <div class="text-sm text-gray-500">Total Entries</div>
                </div>
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                    <div class="text-2xl font-bold text-gray-900 mb-1">{{ $stats['average_score'] }}</div>
                    <div class="text-sm text-gray-500">Average Score</div>
                </div>
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                    <div class="text-2xl font-bold text-gray-900 mb-1">{{ $stats['today'] }}</div>
                    <div class="text-sm text-gray-500">Today</div>
                </div>
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                    <div class="text-2xl font-bold text-gray-900 mb-1">{{ $stats['this_week'] }}</div>
                    <div class="text-sm text-gray-500">This Week</div>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 mb-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Filters</h2>
                <form method="GET" action="{{ route('admin.reports.moods') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Start Date</label>
                        <input type="date" name="start_date" value="{{ request('start_date') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">End Date</label>
                        <input type="date" name="end_date" value="{{ request('end_date') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Mood Score</label>
                        <select name="mood_score" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">All Scores</option>
                            <option value="1" {{ request('mood_score') == '1' ? 'selected' : '' }}>1 - Terrible</option>
                            <option value="2" {{ request('mood_score') == '2' ? 'selected' : '' }}>2 - Bad</option>
                            <option value="3" {{ request('mood_score') == '3' ? 'selected' : '' }}>3 - Okay</option>
                            <option value="4" {{ request('mood_score') == '4' ? 'selected' : '' }}>4 - Good</option>
                            <option value="5" {{ request('mood_score') == '5' ? 'selected' : '' }}>5 - Great</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">User</label>
                        <select name="user_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">All Users</option>
                            @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="md:col-span-4 flex gap-2">
                        <button type="submit" class="px-6 py-2 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition-colors">
                            Apply Filters
                        </button>
                        <a href="{{ route('admin.reports.moods') }}" class="px-6 py-2 bg-gray-200 text-gray-700 font-semibold rounded-lg hover:bg-gray-300 transition-colors">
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
                                <th class="text-left py-4 px-6 text-sm font-semibold text-gray-600">Mood Score</th>
                                <th class="text-left py-4 px-6 text-sm font-semibold text-gray-600">Description</th>
                                <th class="text-left py-4 px-6 text-sm font-semibold text-gray-600">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($moods as $mood)
                            <tr class="border-t border-gray-100 hover:bg-gray-50">
                                <td class="py-4 px-6 text-sm text-gray-900">{{ $mood->user->name }}</td>
                                <td class="py-4 px-6 text-sm">
                                    <span class="px-3 py-1 rounded-full text-xs font-medium
                                        @if($mood->mood_score >= 4) bg-green-100 text-green-600
                                        @elseif($mood->mood_score == 3) bg-yellow-100 text-yellow-600
                                        @else bg-red-100 text-red-600
                                        @endif">
                                        {{ $mood->mood_score }}
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-sm text-gray-600">{{ Str::limit($mood->description, 60) }}</td>
                                <td class="py-4 px-6 text-sm text-gray-500">{{ $mood->created_at->format('M d, Y H:i') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="py-8 text-center text-gray-500">No mood entries found</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="px-6 py-4 border-t border-gray-100">
                    {{ $moods->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
