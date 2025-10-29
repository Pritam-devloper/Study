<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Welcome Message -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-2xl font-bold mb-2">Welcome, {{ Auth::user()->name }}!</h3>
                    <p class="text-gray-600">Start your learning journey with Study Buddy</p>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="bg-blue-100 p-6 rounded-lg shadow">
                    <h4 class="text-lg font-semibold text-blue-800">Courses</h4>
                    <p class="text-3xl font-bold text-blue-900">{{ $courses->count() }}</p>
                </div>
                <div class="bg-green-100 p-6 rounded-lg shadow">
                    <h4 class="text-lg font-semibold text-green-800">Notes</h4>
                    <p class="text-3xl font-bold text-green-900">{{ $recentNotes->count() }}</p>
                </div>
                <div class="bg-yellow-100 p-6 rounded-lg shadow">
                    <h4 class="text-lg font-semibold text-yellow-800">Quizzes</h4>
                    <p class="text-3xl font-bold text-yellow-900">{{ $recentQuizzes->count() }}</p>
                </div>
                <div class="bg-purple-100 p-6 rounded-lg shadow">
                    <h4 class="text-lg font-semibold text-purple-800">Discussions</h4>
                    <p class="text-3xl font-bold text-purple-900">{{ $recentDiscussions->count() }}</p>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-4">Quick Actions</h3>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('courses.index') }}" class="bg-blue-500 text-white px-6 py-3 rounded-lg hover:bg-blue-600">Browse Courses</a>
                        <a href="{{ route('notes.index') }}" class="bg-green-500 text-white px-6 py-3 rounded-lg hover:bg-green-600">View Notes</a>
                        <a href="{{ route('quizzes.index') }}" class="bg-yellow-500 text-white px-6 py-3 rounded-lg hover:bg-yellow-600">Take Quizzes</a>
                        <a href="{{ route('discussions.index') }}" class="bg-purple-500 text-white px-6 py-3 rounded-lg hover:bg-purple-600">Join Discussions</a>
                    </div>
                </div>
            </div>

            <!-- Recent Courses -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-4">Recent Courses</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        @forelse($courses as $course)
                            <div class="border rounded-lg p-4 hover:shadow-lg transition">
                                <h4 class="font-semibold text-lg mb-2">{{ $course->title }}</h4>
                                <p class="text-gray-600 text-sm mb-3">{{ Str::limit($course->description, 100) }}</p>
                                <a href="{{ route('courses.show', $course) }}" class="text-blue-500 hover:underline">View Course →</a>
                            </div>
                        @empty
                            <p class="text-gray-500">No courses available yet.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Recent Discussions -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-4">Recent Discussions</h3>
                    <div class="space-y-3">
                        @forelse($recentDiscussions as $discussion)
                            <div class="border-b pb-3">
                                <h4 class="font-semibold">{{ $discussion->topic }}</h4>
                                <p class="text-sm text-gray-600">by {{ $discussion->user->name }} • {{ $discussion->created_at->diffForHumans() }}</p>
                                <a href="{{ route('discussions.show', $discussion) }}" class="text-blue-500 hover:underline text-sm">Join Discussion →</a>
                            </div>
                        @empty
                            <p class="text-gray-500">No discussions yet.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
