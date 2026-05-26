@extends('layouts.app')

@section('content')

    @php
        $teachers = collect($teachers ?? []);
        $searchQuery = $searchQuery ?? request('search', '');
        $filterTeachingLevel = $filterTeachingLevel ?? request('teaching_level', 'all');

        function teacherInitials($name)
        {
            return collect(explode(' ', trim($name)))
                ->filter()
                ->map(fn($part) => strtoupper(substr($part, 0, 1)))
                ->join('');
        }
    @endphp

    <div class="flex h-screen overflow-hidden" style="background-color: #F3F4F6;">

        <div class="flex-1 flex flex-col overflow-hidden">

            <main class="flex-1 p-8">

                {{-- Header --}}
                <div class="mb-8">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-3xl mb-2" style="color: #111827;">
                                Teachers Management
                            </h1>

                            <p class="text-gray-600">
                                Manage teacher profiles and track performance
                            </p>
                        </div>

                        <button type="button" onclick="toggleAddTeacherForm()"
                            class="flex items-center space-x-2 px-6 py-3 rounded-lg text-white transition-all hover:shadow-lg"
                            style="background-color: #10B981;">

                            {{-- UserPlus Icon --}}
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                <circle cx="8.5" cy="7" r="4"></circle>
                                <line x1="20" y1="8" x2="20" y2="14"></line>
                                <line x1="23" y1="11" x2="17" y2="11"></line>
                            </svg>

                            <span>Add Teacher</span>
                        </button>
                    </div>
                </div>

                @if (session('success'))
                    <div class="mb-4 rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-700">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-4 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div id="addTeacherForm" class="bg-white rounded-lg p-6 shadow-md mb-8 hidden">
                    <h2 class="text-lg mb-4 text-gray-900">Add Teacher</h2>

                    <form method="POST" action="{{ route('school-head.teachers.store') }}" class="grid grid-cols-2 gap-4">
                        @csrf

                        <input type="text" name="fname" placeholder="First Name" value="{{ old('fname') }}"
                            class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>

                        <input type="text" name="lname" placeholder="Last Name" value="{{ old('lname') }}"
                            class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>

                        <select name="gender"
                            class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>
                            <option value="">Select Gender</option>
                            <option value="Male" {{ old('gender') === 'Male' ? 'selected' : '' }}>Male</option>
                            <option value="Female" {{ old('gender') === 'Female' ? 'selected' : '' }}>Female</option>
                        </select>

                        <select name="teaching_level"
                            class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>
                            <option value="">Select Teaching Level</option>
                            <option value="junior_high" {{ old('teaching_level') === 'junior_high' ? 'selected' : '' }}>
                                Junior High School
                            </option>
                            <option value="senior_high" {{ old('teaching_level') === 'senior_high' ? 'selected' : '' }}>
                                Senior High School
                            </option>
                        </select>

                        <input type="email" name="email" placeholder="Email" value="{{ old('email') }}"
                            class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>

                        <input type="password" name="password" placeholder="Temporary Password"
                            class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>

                        <input type="password" name="password_confirmation" placeholder="Confirm Temporary Password"
                            class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>

                        <div class="flex items-center space-x-3">
                            <button type="submit"
                                class="px-6 py-2 rounded-lg text-white bg-green-600 hover:bg-green-700 transition">
                                Create Teacher
                            </button>

                            <button type="button" onclick="toggleAddTeacherForm()"
                                class="px-6 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 transition">
                                Cancel
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Summary Cards --}}
                <div class="grid grid-cols-4 gap-6 mb-8">

                    <div class="bg-white rounded-lg p-6 shadow-md">
                        <div class="text-sm text-gray-600 mb-2">
                            Total Teachers
                        </div>

                        <div class="text-3xl" style="color: #111827;">
                            {{ $totalTeachers ?? 0 }}
                        </div>
                    </div>

                    <div class="bg-white rounded-lg p-6 shadow-md">
                        <div class="text-sm text-gray-600 mb-2">
                            Participating Teachers
                        </div>

                        <div class="text-3xl text-green-600">
                            {{ $participatingTeachers ?? 0 }}
                        </div>
                    </div>

                    <div class="bg-white rounded-lg p-6 shadow-md">
                        <div class="text-sm text-gray-600 mb-2">
                            Avg. Approval Rate
                        </div>

                        <div class="text-3xl" style="color: #111827;">
                            {{ $avgApprovalRate }}%
                        </div>
                    </div>

                    <div class="bg-white rounded-lg p-6 shadow-md">
                        <div class="text-sm text-gray-600 mb-2">
                            Top Performer
                        </div>

                        <div class="text-base" style="color: #111827;">
                            {{ $topPerformer['name'] ?? 'N/A' }}
                        </div>
                    </div>

                </div>

                {{-- Search and Filter --}}
                <div class="bg-white rounded-lg p-4 shadow-md mb-6">
                    <form method="GET" action="{{ url()->current() }}">
                        <div class="flex items-center space-x-4">

                            <div class="relative flex-1">

                                {{-- Search Icon --}}
                                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <path d="M21 21l-4.35-4.35"></path>
                                </svg>

                                <input type="text" name="search" value="{{ $searchQuery }}"
                                    placeholder="Search by name or email..."
                                    class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>

                            <div class="flex items-center space-x-2">

                                {{-- Filter Icon --}}
                                <svg class="w-5 h-5 text-gray-600" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon>
                                </svg>

                                <select name="teaching_level" onchange="this.form.submit()"
                                    class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="all" {{ $filterTeachingLevel === 'all' ? 'selected' : '' }}>
                                        All Teaching Levels
                                    </option>
                                    <option value="junior_high"
                                        {{ $filterTeachingLevel === 'junior_high' ? 'selected' : '' }}>
                                        Junior High School
                                    </option>
                                    <option value="senior_high"
                                        {{ $filterTeachingLevel === 'senior_high' ? 'selected' : '' }}>
                                        Senior High School
                                    </option>
                                </select>

                                <button type="submit" class="px-4 py-2 rounded-lg text-white transition-colors"
                                    style="background-color: #2563EB;">
                                    Search
                                </button>
                            </div>

                        </div>
                    </form>
                </div>

                {{-- Teachers Grid --}}
                <div class="grid grid-cols-2 gap-6">

                    @foreach ($teachers as $teacher)
                        @php
                            $rate = $teacher['approvalRate'];
                            $barColor = $rate >= 85 ? '#10B981' : ($rate >= 50 ? '#F59E0B' : '#DC2626');
                        @endphp

                        <div class="bg-white rounded-lg p-6 shadow-md hover:shadow-lg transition-all duration-200 cursor-pointer"
                            onclick='openTeacherModal(@json($teacher))'>

                            {{-- Header --}}
                            <div class="flex items-start justify-between mb-4">
                                <div class="flex items-center space-x-4">
                                    <div class="w-16 h-16 rounded-full flex items-center justify-center text-white text-xl"
                                        style="background-color: #2563EB;">
                                        {{ teacherInitials($teacher['name']) }}
                                    </div>

                                    <div>
                                        <h3 class="text-lg mb-1" style="color: #111827;">
                                            {{ $teacher['name'] }}
                                        </h3>

                                        <span class="px-3 py-1 rounded-full text-xs"
                                            style="background-color: #2563EB15; color: #2563EB;">
                                            {{ $teacher['teachingLevel'] }}
                                        </span>
                                    </div>
                                </div>

                                <span class="px-3 py-1 rounded-full text-xs bg-blue-100 text-blue-700">
                                    Teacher
                                </span>
                            </div>

                            {{-- Contact Info --}}
                            <div class="space-y-2 mb-4 pb-4 border-b border-gray-200">

                                <div class="flex items-center text-sm text-gray-600">

                                    {{-- Mail Icon --}}
                                    <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="2">
                                        <path d="M4 4h16v16H4z"></path>
                                        <path d="M22 6l-10 7L2 6"></path>
                                    </svg>

                                    <span>{{ $teacher['email'] }}</span>
                                </div>

                                <div class="flex items-center text-sm text-gray-600">

                                    {{-- Phone Icon --}}
                                    <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="2">
                                        <path
                                            d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.08 4.18 2 2 0 0 1 4.06 2h3a2 2 0 0 1 2 1.72c.12.9.33 1.77.63 2.61a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.47-1.15a2 2 0 0 1 2.11-.45c.84.3 1.71.51 2.61.63A2 2 0 0 1 22 16.92z">
                                        </path>
                                    </svg>

                                    <span>{{ $teacher['phone'] }}</span>
                                </div>
                            </div>

                            {{-- Teaching Load --}}
                            <div class="mb-4 pb-4 border-b border-gray-200">
                                <h4 class="text-sm mb-2 text-gray-600">
                                    Teaching Load
                                </h4>

                                <div class="flex flex-wrap gap-2 mb-2">
                                    @foreach ($teacher['subjects'] as $subject)
                                        <span class="px-2 py-1 rounded text-xs bg-gray-100 text-gray-700">
                                            {{ $subject }}
                                        </span>
                                    @endforeach
                                </div>

                                <div class="text-xs text-gray-600">
                                    Sections: {{ implode(', ', $teacher['sections']) }}
                                </div>
                            </div>

                            {{-- Performance Metrics --}}
                            <div class="grid grid-cols-2 gap-4 mb-4">

                                <div>
                                    <div class="text-xs text-gray-600 mb-1">
                                        Total Lessons
                                    </div>

                                    <div class="flex items-center">

                                        {{-- FileText Icon --}}
                                        <svg class="w-4 h-4 mr-1 text-blue-600" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor" stroke-width="2">
                                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                            <polyline points="14 2 14 8 20 8"></polyline>
                                            <line x1="16" y1="13" x2="8" y2="13"></line>
                                            <line x1="16" y1="17" x2="8" y2="17"></line>
                                            <line x1="10" y1="9" x2="8" y2="9"></line>
                                        </svg>

                                        <span class="text-sm" style="color: #111827;">
                                            {{ $teacher['totalLessons'] }}
                                        </span>
                                    </div>
                                </div>

                                <div>
                                    <div class="text-xs text-gray-600 mb-1">
                                        Approval Rate
                                    </div>

                                    <div class="flex items-center">

                                        {{-- Award Icon --}}
                                        <svg class="w-4 h-4 mr-1 text-green-600" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor" stroke-width="2">
                                            <circle cx="12" cy="8" r="7"></circle>
                                            <polyline points="8.21 13.89 7 22 12 19 17 22 15.79 13.88"></polyline>
                                        </svg>

                                        <span class="text-sm text-green-600">
                                            {{ $teacher['approvalRate'] }}%
                                        </span>
                                    </div>
                                </div>

                            </div>

                            {{-- Performance Bar --}}
                            <div class="mb-3">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-xs text-gray-600">Performance</span>

                                    <span class="text-xs" style="color: #111827;">
                                        {{ $teacher['approvalRate'] }}%
                                    </span>
                                </div>

                                <div class="w-full h-2 bg-gray-200 rounded-full overflow-hidden">
                                    <div class="h-full rounded-full transition-all"
                                        style="width: {{ $teacher['approvalRate'] }}%; background-color: {{ $barColor }};">
                                    </div>
                                </div>
                            </div>

                            {{-- View Details Button --}}
                            <button type="button"
                                onclick='event.stopPropagation(); openTeacherModal(@json($teacher));'
                                class="w-full py-2 rounded-lg border border-blue-500 text-blue-600 text-sm hover:bg-blue-50 transition-colors">
                                View Full Profile
                            </button>

                        </div>
                    @endforeach

                </div>

                {{-- Empty State --}}
                @if ($teachers->count() === 0)
                    <div class="bg-white rounded-lg p-12 shadow-md text-center">

                        {{-- Search Icon --}}
                        <svg class="w-16 h-16 mx-auto mb-4 text-gray-400" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path d="M21 21l-4.35-4.35"></path>
                        </svg>

                        <h3 class="text-xl mb-2" style="color: #111827;">
                            No teachers found
                        </h3>

                        <p class="text-gray-600">
                            Try adjusting your search or filters
                        </p>
                    </div>
                @endif

            </main>

        </div>

        {{-- Teacher Detail Modal --}}
        <div id="teacherDetailModal"
            class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4"
            onclick="closeTeacherModal()">
            <div class="bg-white rounded-lg max-w-3xl w-full max-h-[90vh] overflow-y-auto"
                onclick="event.stopPropagation()">

                {{-- Modal Content --}}
                <div class="p-8">

                    <div class="flex items-start justify-between mb-6">
                        <div class="flex items-center space-x-4">
                            <div id="modalTeacherInitials"
                                class="w-20 h-20 rounded-full flex items-center justify-center text-white text-2xl"
                                style="background-color: #2563EB;"></div>

                            <div>
                                <h2 id="modalTeacherName" class="text-2xl mb-1" style="color: #111827;"></h2>

                                <span id="modalTeacherDepartment" class="px-3 py-1 rounded-full text-sm"
                                    style="background-color: #2563EB15; color: #2563EB;"></span>
                            </div>
                        </div>

                        <button type="button" onclick="closeTeacherModal()"
                            class="text-gray-400 hover:text-gray-600 text-2xl">
                            ×
                        </button>
                    </div>

                    {{-- Details Grid --}}
                    <div class="grid grid-cols-2 gap-6">

                        <div class="space-y-4">
                            <h3 class="text-base mb-3" style="color: #111827;">
                                Contact Information
                            </h3>

                            <div class="flex items-center space-x-3 text-sm text-gray-700">

                                {{-- Mail Icon --}}
                                <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <path d="M4 4h16v16H4z"></path>
                                    <path d="M22 6l-10 7L2 6"></path>
                                </svg>

                                <span id="modalTeacherEmail"></span>
                            </div>

                            <div class="flex items-center space-x-3 text-sm text-gray-700">

                                {{-- Phone Icon --}}
                                <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <path
                                        d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.08 4.18 2 2 0 0 1 4.06 2h3a2 2 0 0 1 2 1.72c.12.9.33 1.77.63 2.61a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.47-1.15a2 2 0 0 1 2.11-.45c.84.3 1.71.51 2.61.63A2 2 0 0 1 22 16.92z">
                                    </path>
                                </svg>

                                <span id="modalTeacherPhone"></span>
                            </div>

                            <div class="flex items-center space-x-3 text-sm text-gray-700">

                                {{-- MapPin Icon --}}
                                <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 1 1 18 0z"></path>
                                    <circle cx="12" cy="10" r="3"></circle>
                                </svg>

                                <span>Manila, Philippines</span>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <h3 class="text-base mb-3" style="color: #111827;">
                                Performance Metrics
                            </h3>

                            <div class="space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-600">Total Lessons</span>
                                    <span id="modalTeacherTotalLessons" class="text-sm" style="color: #111827;"></span>
                                </div>

                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-600">Approved</span>
                                    <span id="modalTeacherApprovedLessons" class="text-sm text-green-600"></span>
                                </div>

                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-600">Approval Rate</span>
                                    <span id="modalTeacherApprovalRate" class="text-sm text-green-600"></span>
                                </div>

                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-600">Avg. Review Time</span>
                                    <span id="modalTeacherAvgReviewTime" class="text-sm" style="color: #111827;"></span>
                                </div>
                            </div>
                        </div>

                    </div>

                    {{-- Teaching Load --}}
                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <h3 class="text-base mb-3" style="color: #111827;">
                            Teaching Load
                        </h3>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <div class="text-sm text-gray-600 mb-2">
                                    Subjects
                                </div>

                                <div id="modalTeacherSubjects" class="flex flex-wrap gap-2"></div>
                            </div>

                            <div>
                                <div class="text-sm text-gray-600 mb-2">
                                    Sections
                                </div>

                                <div id="modalTeacherSections" class="flex flex-wrap gap-2"></div>
                            </div>
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="mt-8 flex space-x-3">
                        <a id="modalViewLessonsLink" href="#"
                            class="flex-1 px-6 py-3 rounded-lg text-white transition-all text-center"
                            style="background-color: #2563EB;">
                            View All Lessons
                        </a>

                        <a id="modalSendMessageLink" href="#"
                            class="flex-1 px-6 py-3 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 transition-colors text-center">
                            Send Message
                        </a>
                    </div>

                </div>
            </div>
        </div>

    </div>

    <script>
        function getInitials(name) {
            return name
                .split(' ')
                .map(part => part.charAt(0).toUpperCase())
                .join('');
        }

        function openTeacherModal(teacher) {
            const modal = document.getElementById('teacherDetailModal');

            document.getElementById('modalTeacherInitials').textContent = getInitials(teacher.name);
            document.getElementById('modalTeacherName').textContent = teacher.name;
            document.getElementById('modalTeacherDepartment').textContent = teacher.teachingLevel;

            document.getElementById('modalTeacherEmail').textContent = teacher.email;
            document.getElementById('modalTeacherPhone').textContent = teacher.phone;

            document.getElementById('modalTeacherTotalLessons').textContent = teacher.totalLessons;
            document.getElementById('modalTeacherApprovedLessons').textContent = teacher.approvedLessons;
            document.getElementById('modalTeacherApprovalRate').textContent = teacher.approvalRate + '%';
            document.getElementById('modalTeacherAvgReviewTime').textContent = teacher.avgReviewTime;

            const subjectContainer = document.getElementById('modalTeacherSubjects');
            subjectContainer.innerHTML = '';

            teacher.subjects.forEach(subject => {
                const span = document.createElement('span');
                span.className = 'px-3 py-1 rounded-full text-sm bg-blue-100 text-blue-700';
                span.textContent = subject;
                subjectContainer.appendChild(span);
            });

            const sectionContainer = document.getElementById('modalTeacherSections');
            sectionContainer.innerHTML = '';

            teacher.sections.forEach(section => {
                const span = document.createElement('span');
                span.className = 'px-3 py-1 rounded-full text-sm bg-gray-100 text-gray-700';
                span.textContent = section;
                sectionContainer.appendChild(span);
            });

            document.getElementById('modalViewLessonsLink').href = '/school-head/teachers/' + teacher.id + '/lessons';
            document.getElementById('modalSendMessageLink').href = '/school-head/teachers/' + teacher.id + '/message';

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeTeacherModal() {
            const modal = document.getElementById('teacherDetailModal');

            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function toggleAddTeacherForm() {
            const form = document.getElementById('addTeacherForm');
            form.classList.toggle('hidden');
        }

        @if ($errors->any())
            document.getElementById('addTeacherForm')?.classList.remove('hidden');
        @endif
    </script>

@endsection
