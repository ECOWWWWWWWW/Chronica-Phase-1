@extends('layouts.app')

@section('content')

@php
    /*
        Expected dynamic data from controller:

        return view('school-head.review', [
            'lessonData' => [
                'id' => 1,
                'teacher' => 'Maria Santos',
                'learningArea' => 'Science',
                'gradeLevel' => 'Grade 9',
                'week' => '1',
                'sectionTime' => 'Gr. 9 Dalton 7:30-8:30 AM',
                'submittedDate' => '2026-04-15',
                'status' => 'pending',
                'learningCompetency' => '...',
                'objectives' => [
                    'cognitive' => [],
                    'psychomotor' => [],
                    'affective' => [],
                ],
                'learningResources' => '...',
                'emergencyResources' => '...',
                'selfCheck' => [
                    'alignedObjectives' => true,
                    'learningDesign' => true,
                    'assessmentStrategies' => true,
                    'integrationStrategies' => false,
                    'supportOpportunities' => true,
                ],
                'sessions' => [
                    'preLesson' => [],
                    'learningExperience' => [],
                ],
                'learnerEngagement' => '...',
                'integrationDescription' => '...',
                'formativeAssessment' => '...',
                'extendedLearning' => '...',
                'teachingReflections' => [],
                'aiDeclaration' => '...',
                'aiAssisted' => true,
                'preparedBy' => 'Maria Santos',
                'checkedBy' => '',
            ]
        ]);
    */

    $lessonData = $lessonData ?? [
        'id' => 1,
        'teacher' => 'Maria Santos',
        'learningArea' => 'Science',
        'gradeLevel' => 'Grade 9',
        'week' => '1',
        'sectionTime' => 'Gr. 9 Dalton 7:30-8:30 AM',
        'submittedDate' => '2026-04-15',
        'status' => 'pending',

        'learningCompetency' => 'Describe the structure and function of major and subcellular organelles (S9LT-Ia-b-1)',

        'objectives' => [
            'cognitive' => [
                'Identify the different cell organelles and their structures',
                'Explain the function of each organelle in cellular processes',
                'Compare plant and animal cell structures',
                'Analyze the relationship between organelle structure and function',
            ],
            'psychomotor' => [
                'Draw and label cell organelles accurately',
                'Use microscope to observe cell structures',
                'Create a 3D model of a cell with organelles',
                'Demonstrate proper handling of laboratory equipment',
            ],
            'affective' => [
                'Appreciate the complexity of cellular organization',
                'Work collaboratively in laboratory activities',
                'Show curiosity about microscopic life',
                'Value the importance of cells in living organisms',
            ],
        ],

        'learningResources' => "Science 9 Teacher's Guide (DepEd, 2016), pp. 12-18\nScience 9 Learner's Material (DepEd, 2016), pp. 8-15\nMicroscope and prepared slides\nCell model kits\nEducational videos on cell structure",
        'emergencyResources' => 'Printed cell diagrams, Online virtual microscope simulations, Pre-recorded video demonstrations',

        'selfCheck' => [
            'alignedObjectives' => true,
            'learningDesign' => true,
            'assessmentStrategies' => true,
            'integrationStrategies' => false,
            'supportOpportunities' => true,
        ],

        'sessions' => [
            'preLesson' => [
                'Quick review of cell theory from previous lesson. Show images of different cells.',
                'Introduce microscope parts and proper handling. Safety guidelines review.',
                'Warm-up activity: Students sketch what they know about cells.',
                'Reflection on previous sessions and preview of final assessment.',
            ],
            'learningExperience' => [
                'Lecture-discussion on cell organelles using diagrams. Interactive Q&A about organelle functions. Group activity: Match organelle to function cards.',
                'Laboratory activity: Students observe prepared slides under microscope. Sketch and label what they observe. Compare observations with partners.',
                'Hands-on activity: Build 3D cell models in groups. Present models to class explaining each organelle. Peer assessment of presentations.',
                'Final assessment: Written quiz on cell structures. Practical exam using microscope. Individual reflection on learning outcomes.',
            ],
        ],

        'learnerEngagement' => 'Students showed high interest in microscope activities. Some requested to bring specimens from home. Several students suggested creating a class cell museum.',
        'integrationDescription' => 'Integrated with Mathematics (calculating cell sizes and magnification), Art (creating detailed cell illustrations), and Technology (using digital microscopy apps)',
        'formativeAssessment' => 'Quick sketching activities after each session, Think-Pair-Share discussions, Exit tickets with 3-2-1 summary (3 things learned, 2 questions, 1 application)',
        'extendedLearning' => 'Optional: Research on stem cells and their applications, Create informational posters about cell diseases, Watch documentary on microscopic life',

        'teachingReflections' => [
            'Microscope activity was engaging but needed more time. Next time, allocate 10 more minutes.',
            'Some students struggled with drawing. Consider providing templates for struggling learners.',
            'Group work was effective. Continue using collaborative strategies in future lessons.',
            'Assessment showed good understanding. 85% of students met objectives. Need remediation for 5 students.',
        ],

        'aiDeclaration' => 'AI was used to generate alternative activity suggestions and to refine the learning objectives for clarity. AI also helped in creating differentiated assessment questions for diverse learners.',
        'aiAssisted' => true,

        'preparedBy' => 'Maria Santos',
        'checkedBy' => '',
    ];

    $objectives = $lessonData['objectives'] ?? [];
    $sessions = $lessonData['sessions'] ?? [];
    $selfCheck = $lessonData['selfCheck'] ?? [];
@endphp

<div class="flex h-screen" style="background-color: #F3F4F6;">

    <div class="flex-1 flex flex-col overflow-hidden">

        <main class="flex-1 overflow-y-auto p-8">

            {{-- Back Button --}}
            <a href="{{ url('/school-head/dashboard') }}"
               class="flex items-center space-x-2 text-gray-600 hover:text-gray-900 mb-6 transition-colors">

                {{-- ArrowLeft Icon --}}
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path d="M19 12H5"></path>
                    <path d="M12 19l-7-7 7-7"></path>
                </svg>

                <span>Back to Dashboard</span>
            </a>

            <div class="grid grid-cols-3 gap-8">

                {{-- Left Side - Lesson Preview --}}
                <div class="col-span-2 space-y-6">

                    {{-- Status Banner --}}
                    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded">
                        <div class="flex items-center">

                            {{-- AlertCircle Icon --}}
                            <svg class="w-5 h-5 text-yellow-600 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="8" x2="12" y2="12"></line>
                                <line x1="12" y1="16" x2="12.01" y2="16"></line>
                            </svg>

                            <div>
                                <p class="text-sm font-medium text-yellow-800">Pending Review</p>
                                <p class="text-xs text-yellow-700 mt-1">
                                    Submitted on {{ $lessonData['submittedDate'] ?? '' }}
                                </p>
                            </div>

                        </div>
                    </div>

                    {{-- DLL Header --}}
                    <div class="bg-white rounded-lg shadow-md overflow-hidden">

                        <div class="text-center py-4 border-b border-gray-200" style="background-color: #1E3A8A;">
                            <h2 class="text-xl text-white">DAILY LESSON LOG</h2>
                            <p class="text-sm text-blue-100">S.Y. 2026-2027</p>
                        </div>

                        {{-- Teacher Information --}}
                        <div class="p-6 border-b border-gray-200">
                            <h3 class="text-lg mb-4" style="color: #1E3A8A;">
                                Teacher Information
                            </h3>

                            <div class="grid grid-cols-2 gap-4">

                                <div>
                                    <div class="text-sm text-gray-600">Name of Teacher</div>
                                    <div class="text-base font-medium" style="color: #111827;">
                                        {{ $lessonData['teacher'] ?? '' }}
                                    </div>
                                </div>

                                <div>
                                    <div class="text-sm text-gray-600">Learning Area</div>
                                    <div class="text-base font-medium" style="color: #111827;">
                                        {{ $lessonData['learningArea'] ?? '' }}
                                    </div>
                                </div>

                                <div>
                                    <div class="text-sm text-gray-600">Grade Level</div>
                                    <div class="text-base font-medium" style="color: #111827;">
                                        {{ $lessonData['gradeLevel'] ?? '' }}
                                    </div>
                                </div>

                                <div>
                                    <div class="text-sm text-gray-600">Week</div>
                                    <div class="text-base font-medium" style="color: #111827;">
                                        {{ $lessonData['week'] ?? '' }}
                                    </div>
                                </div>

                                <div>
                                    <div class="text-sm text-gray-600">Section and Time</div>
                                    <div class="text-base font-medium" style="color: #111827;">
                                        {{ $lessonData['sectionTime'] ?? '' }}
                                    </div>
                                </div>

                            </div>
                        </div>

                        {{-- Learning Competency --}}
                        <div class="p-6 border-b border-gray-200 bg-blue-50">
                            <h3 class="text-base font-medium mb-2" style="color: #1E3A8A;">
                                Learning Competency
                            </h3>

                            <p class="text-sm text-gray-700">
                                {{ $lessonData['learningCompetency'] ?? '' }}
                            </p>
                        </div>

                        {{-- Learning Objectives --}}
                        <div class="p-6 border-b border-gray-200">
                            <h3 class="text-lg mb-4" style="color: #1E3A8A;">
                                Learning Objectives
                            </h3>

                            <div class="overflow-x-auto">
                                <table class="w-full border border-gray-200">

                                    <thead>
                                        <tr style="background-color: #EFF6FF;">
                                            <th class="border-r border-gray-200 px-3 py-2 text-sm font-medium text-left" style="color: #1E3A8A;">Domains</th>
                                            <th class="border-r border-gray-200 px-3 py-2 text-sm font-medium" style="color: #1E3A8A;">Session 1</th>
                                            <th class="border-r border-gray-200 px-3 py-2 text-sm font-medium" style="color: #1E3A8A;">Session 2</th>
                                            <th class="border-r border-gray-200 px-3 py-2 text-sm font-medium" style="color: #1E3A8A;">Session 3</th>
                                            <th class="px-3 py-2 text-sm font-medium" style="color: #1E3A8A;">Session 4</th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        <tr class="border-b border-gray-200">
                                            <td class="border-r border-gray-200 px-3 py-2 text-sm font-medium bg-gray-50" style="color: #1E3A8A;">
                                                Cognitive
                                            </td>

                                            @foreach(($objectives['cognitive'] ?? []) as $index => $objective)
                                                <td class="border-gray-200 px-3 py-2 text-sm text-gray-700 {{ $index < 3 ? 'border-r' : '' }}">
                                                    {{ $objective }}
                                                </td>
                                            @endforeach
                                        </tr>

                                        <tr class="border-b border-gray-200">
                                            <td class="border-r border-gray-200 px-3 py-2 text-sm font-medium bg-gray-50" style="color: #1E3A8A;">
                                                Psychomotor
                                            </td>

                                            @foreach(($objectives['psychomotor'] ?? []) as $index => $objective)
                                                <td class="border-gray-200 px-3 py-2 text-sm text-gray-700 {{ $index < 3 ? 'border-r' : '' }}">
                                                    {{ $objective }}
                                                </td>
                                            @endforeach
                                        </tr>

                                        <tr>
                                            <td class="border-r border-gray-200 px-3 py-2 text-sm font-medium bg-gray-50" style="color: #1E3A8A;">
                                                Affective
                                            </td>

                                            @foreach(($objectives['affective'] ?? []) as $index => $objective)
                                                <td class="border-gray-200 px-3 py-2 text-sm text-gray-700 {{ $index < 3 ? 'border-r' : '' }}">
                                                    {{ $objective }}
                                                </td>
                                            @endforeach
                                        </tr>

                                    </tbody>

                                </table>
                            </div>
                        </div>

                        {{-- Learning Resources --}}
                        <div class="p-6 border-b border-gray-200 bg-blue-50">
                            <h3 class="text-base font-medium mb-2" style="color: #1E3A8A;">
                                Learning Resources
                            </h3>

                            <p class="text-sm text-gray-700 whitespace-pre-line">{{ $lessonData['learningResources'] ?? '' }}</p>

                            @if(!empty($lessonData['emergencyResources']))
                                <div class="mt-4">
                                    <h4 class="text-sm font-medium mb-2" style="color: #1E3A8A;">
                                        Emergency/Alternative Resources
                                    </h4>

                                    <p class="text-sm text-gray-700">
                                        {{ $lessonData['emergencyResources'] }}
                                    </p>
                                </div>
                            @endif
                        </div>

                        {{-- Self-Check --}}
                        <div class="p-6 border-b border-gray-200">
                            <h3 class="text-base font-medium mb-3" style="color: #1E3A8A;">
                                Self-Check
                            </h3>

                            <div class="space-y-2">

                                <div class="flex items-center space-x-3">
                                    <input type="checkbox" disabled class="w-4 h-4" {{ !empty($selfCheck['alignedObjectives']) ? 'checked' : '' }}>
                                    <span class="text-sm text-gray-700">Activities are aligned with the objectives</span>
                                </div>

                                <div class="flex items-center space-x-3">
                                    <input type="checkbox" disabled class="w-4 h-4" {{ !empty($selfCheck['learningDesign']) ? 'checked' : '' }}>
                                    <span class="text-sm text-gray-700">Learning Design Principles are intentionally embedded</span>
                                </div>

                                <div class="flex items-center space-x-3">
                                    <input type="checkbox" disabled class="w-4 h-4" {{ !empty($selfCheck['assessmentStrategies']) ? 'checked' : '' }}>
                                    <span class="text-sm text-gray-700">Assessment strategies help see if objectives are met</span>
                                </div>

                                <div class="flex items-center space-x-3">
                                    <input type="checkbox" disabled class="w-4 h-4" {{ !empty($selfCheck['integrationStrategies']) ? 'checked' : '' }}>
                                    <span class="text-sm text-gray-700">Integration strategies are explored and embedded</span>
                                </div>

                                <div class="flex items-center space-x-3">
                                    <input type="checkbox" disabled class="w-4 h-4" {{ !empty($selfCheck['supportOpportunities']) ? 'checked' : '' }}>
                                    <span class="text-sm text-gray-700">Support opportunities for diverse learners are present</span>
                                </div>

                            </div>
                        </div>

                        {{-- Session Activities --}}
                        <div class="p-6 border-b border-gray-200">
                            <h3 class="text-lg mb-4" style="color: #1E3A8A;">
                                Session Activities
                            </h3>

                            <div class="overflow-x-auto">
                                <table class="w-full border border-gray-200">

                                    <thead>
                                        <tr style="background-color: #EFF6FF;">
                                            <th class="border-r border-gray-200 px-3 py-2 text-sm font-medium text-left" style="color: #1E3A8A;">Session</th>
                                            <th class="border-r border-gray-200 px-3 py-2 text-sm font-medium" style="color: #1E3A8A;">1</th>
                                            <th class="border-r border-gray-200 px-3 py-2 text-sm font-medium" style="color: #1E3A8A;">2</th>
                                            <th class="border-r border-gray-200 px-3 py-2 text-sm font-medium" style="color: #1E3A8A;">3</th>
                                            <th class="px-3 py-2 text-sm font-medium" style="color: #1E3A8A;">4</th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        <tr class="border-b border-gray-200">
                                            <td class="border-r border-gray-200 px-3 py-2 text-sm font-medium bg-gray-50" style="color: #1E3A8A;">
                                                Pre-Lesson
                                            </td>

                                            @foreach(($sessions['preLesson'] ?? []) as $index => $activity)
                                                <td class="border-gray-200 px-3 py-2 text-sm text-gray-700 {{ $index < 3 ? 'border-r' : '' }}">
                                                    {{ $activity }}
                                                </td>
                                            @endforeach
                                        </tr>

                                        <tr>
                                            <td class="border-r border-gray-200 px-3 py-2 text-sm font-medium bg-gray-50" style="color: #1E3A8A;">
                                                Learning Experience
                                            </td>

                                            @foreach(($sessions['learningExperience'] ?? []) as $index => $activity)
                                                <td class="border-gray-200 px-3 py-2 text-sm text-gray-700 {{ $index < 3 ? 'border-r' : '' }}">
                                                    {{ $activity }}
                                                </td>
                                            @endforeach
                                        </tr>

                                    </tbody>

                                </table>
                            </div>
                        </div>

                    </div>

                    {{-- Additional Teaching Components --}}
                    <div class="bg-white rounded-lg shadow-md overflow-hidden">

                        <div class="px-6 py-4 border-b border-gray-200" style="background-color: #1E3A8A;">
                            <h3 class="text-lg text-white">
                                Additional Teaching Components
                            </h3>
                        </div>

                        <div class="p-6 border-b border-gray-200 bg-blue-50">
                            <h4 class="text-base font-medium mb-2" style="color: #1E3A8A;">
                                Learner Engagement & Reflection
                            </h4>

                            <p class="text-sm text-gray-700">
                                {{ $lessonData['learnerEngagement'] ?? '' }}
                            </p>
                        </div>

                        <div class="p-6 border-b border-gray-200">
                            <h4 class="text-base font-medium mb-2" style="color: #1E3A8A;">
                                Opportunities for Integration
                            </h4>

                            <p class="text-sm text-gray-700">
                                {{ $lessonData['integrationDescription'] ?? '' }}
                            </p>
                        </div>

                        <div class="p-6 border-b border-gray-200 bg-blue-50">
                            <h4 class="text-base font-medium mb-2" style="color: #1E3A8A;">
                                Formative Assessment
                            </h4>

                            <p class="text-sm text-gray-700">
                                {{ $lessonData['formativeAssessment'] ?? '' }}
                            </p>
                        </div>

                        <div class="p-6 border-b border-gray-200">
                            <h4 class="text-base font-medium mb-2" style="color: #1E3A8A;">
                                Extended Learning Opportunities
                            </h4>

                            <p class="text-sm text-gray-700">
                                {{ $lessonData['extendedLearning'] ?? '' }}
                            </p>
                        </div>

                        <div class="p-6 border-b border-gray-200">
                            <h4 class="text-base font-medium mb-3" style="color: #1E3A8A;">
                                Reflecting on Teaching Practice
                            </h4>

                            <div class="space-y-2">

                                @foreach(($lessonData['teachingReflections'] ?? []) as $index => $reflection)
                                    <div class="flex items-start space-x-2">
                                        <span class="text-sm font-medium text-gray-600">
                                            Session {{ $index + 1 }}:
                                        </span>

                                        <span class="text-sm text-gray-700">
                                            {{ $reflection }}
                                        </span>
                                    </div>
                                @endforeach

                            </div>
                        </div>

                        @if(!empty($lessonData['aiAssisted']))
                            <div class="p-6 border-b border-gray-200 bg-blue-50">
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="text-base font-medium" style="color: #1E3A8A;">
                                        Declaration of AI Use
                                    </h4>

                                    <span class="px-3 py-1 rounded-full text-xs bg-blue-200 text-blue-800">
                                        AI-Assisted
                                    </span>
                                </div>

                                <p class="text-sm text-gray-700">
                                    {{ $lessonData['aiDeclaration'] ?? '' }}
                                </p>
                            </div>
                        @endif

                        <div class="p-6">
                            <div class="grid grid-cols-2 gap-8">

                                <div>
                                    <p class="text-sm font-medium mb-2" style="color: #1E3A8A;">
                                        Prepared by:
                                    </p>

                                    <p class="text-base border-b-2 border-gray-300 pb-2">
                                        {{ $lessonData['preparedBy'] ?? '' }}
                                    </p>

                                    <p class="text-xs text-gray-600 mt-1">
                                        Subject Teacher
                                    </p>
                                </div>

                                <div>
                                    <p class="text-sm font-medium mb-2" style="color: #1E3A8A;">
                                        Checked by:
                                    </p>

                                    <p class="text-base border-b-2 border-gray-300 pb-2">
                                        {{ !empty($lessonData['checkedBy']) ? $lessonData['checkedBy'] : '(Pending Review)' }}
                                    </p>

                                    <p class="text-xs text-gray-600 mt-1">
                                        School Head
                                    </p>
                                </div>

                            </div>
                        </div>

                    </div>

                </div>

                {{-- Right Side - Approval Actions --}}
                <div class="space-y-6">

                    <div class="bg-white rounded-lg p-6 shadow-md sticky top-0">

                        <h3 class="text-lg mb-6" style="color: #111827;">
                            Review Actions
                        </h3>

                        {{-- Comment Box --}}
                        <div class="mb-6">
                            <label class="block text-sm mb-2 text-gray-700">
                                Comments / Feedback
                            </label>

                            <textarea
                                id="reviewComment"
                                name="comment"
                                placeholder="Add your comments or feedback for the teacher..."
                                class="w-full h-32 px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none"
                            ></textarea>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="space-y-3">

                            <button
                                type="button"
                                onclick="openSignatureModal('approve')"
                                class="w-full flex items-center justify-center space-x-2 py-3 rounded-lg text-white transition-all duration-200 hover:shadow-lg"
                                style="background-color: #10B981;"
                            >
                                {{-- CheckCircle2 Icon --}}
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <path d="M9 12l2 2 4-4"></path>
                                </svg>

                                <span>Approve</span>
                            </button>

                            <button
                                type="button"
                                onclick="openSignatureModal('return')"
                                class="w-full flex items-center justify-center space-x-2 py-3 rounded-lg text-white transition-all duration-200 hover:shadow-lg"
                                style="background-color: #F59E0B;"
                            >
                                {{-- MessageSquare Icon --}}
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path d="M21 15a4 4 0 0 1-4 4H7l-4 4V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4z"></path>
                                </svg>

                                <span>Return with Comment</span>
                            </button>

                            <button
                                type="button"
                                onclick="openSignatureModal('revise')"
                                class="w-full flex items-center justify-center space-x-2 py-3 rounded-lg border border-red-300 text-red-600 hover:bg-red-50 transition-colors"
                            >
                                {{-- XCircle Icon --}}
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <line x1="15" y1="9" x2="9" y2="15"></line>
                                    <line x1="9" y1="9" x2="15" y2="15"></line>
                                </svg>

                                <span>Request Revision</span>
                            </button>

                        </div>

                        {{-- Review Guidelines --}}
                        <div class="mt-6 p-4 rounded-lg" style="background-color: #F3F4F6;">

                            <h4 class="text-sm mb-2" style="color: #111827;">
                                Review Guidelines
                            </h4>

                            <ul class="text-xs text-gray-600 space-y-1">
                                <li>✓ Check alignment with DepEd curriculum</li>
                                <li>✓ Verify learning objectives clarity</li>
                                <li>✓ Assess activity appropriateness</li>
                                <li>✓ Review assessment methods</li>
                                <li>✓ Validate resource accessibility</li>
                                <li>✓ Check session structure completeness</li>
                            </ul>

                        </div>

                    </div>

                </div>

            </div>

        </main>

    </div>

    {{-- E-Signature Confirmation Modal --}}
    <div
        id="signatureModal"
        class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50"
    >
        <div class="bg-white rounded-lg p-8 max-w-md w-full mx-4 shadow-xl">

            <h3 id="modalTitle" class="text-xl mb-4" style="color: #111827;">
                Confirm Approval
            </h3>

            <p id="modalDescription" class="text-gray-600 mb-6">
                By confirming, you are approving this lesson plan. This action will be recorded with your digital signature.
            </p>

            <form
                method="POST"
                action="{{ url('/school-head/review/' . ($lessonData['id'] ?? 0) . '/action') }}"
                onsubmit="return validateSignatureForm()"
            >
                @csrf

                <input type="hidden" id="actionTypeInput" name="action_type" value="">
                <input type="hidden" id="commentInput" name="comment" value="">

                {{-- Signature Input --}}
                <div class="mb-6">
                    <label class="block text-sm mb-2 text-gray-700">
                        Digital Signature *
                    </label>

                    <input
                        id="signatureInput"
                        type="text"
                        name="signature"
                        placeholder="Type your full name"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                </div>

                <div id="feedbackPreviewBox" class="mb-6 p-3 bg-gray-50 rounded-lg hidden">
                    <p class="text-xs text-gray-600 mb-1">
                        Your feedback:
                    </p>

                    <p id="feedbackPreviewText" class="text-sm text-gray-800"></p>
                </div>

                <div class="flex space-x-3">

                    <button
                        type="button"
                        onclick="closeSignatureModal()"
                        class="flex-1 px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 transition-colors"
                    >
                        Cancel
                    </button>

                    <button
                        id="confirmButton"
                        type="submit"
                        class="flex-1 px-4 py-2 rounded-lg text-white transition-colors"
                        style="background-color: #10B981;"
                    >
                        Confirm
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

<script>
    function openSignatureModal(type) {
        const modal = document.getElementById('signatureModal');
        const title = document.getElementById('modalTitle');
        const description = document.getElementById('modalDescription');
        const actionTypeInput = document.getElementById('actionTypeInput');
        const commentInput = document.getElementById('commentInput');
        const confirmButton = document.getElementById('confirmButton');
        const reviewComment = document.getElementById('reviewComment');
        const feedbackPreviewBox = document.getElementById('feedbackPreviewBox');
        const feedbackPreviewText = document.getElementById('feedbackPreviewText');

        actionTypeInput.value = type;
        commentInput.value = reviewComment.value;

        if (reviewComment.value.trim() !== '') {
            feedbackPreviewText.textContent = reviewComment.value;
            feedbackPreviewBox.classList.remove('hidden');
        } else {
            feedbackPreviewText.textContent = '';
            feedbackPreviewBox.classList.add('hidden');
        }

        if (type === 'approve') {
            title.textContent = 'Confirm Approval';
            description.textContent = 'By confirming, you are approving this lesson plan. This action will be recorded with your digital signature.';
            confirmButton.style.backgroundColor = '#10B981';
        }

        if (type === 'return') {
            title.textContent = 'Confirm Return';
            description.textContent = 'The lesson plan will be returned to the teacher with your comments for revision.';
            confirmButton.style.backgroundColor = '#F59E0B';
        }

        if (type === 'revise') {
            title.textContent = 'Confirm Revision Request';
            description.textContent = 'This lesson plan will be marked for revision. Please ensure you have provided feedback to the teacher.';
            confirmButton.style.backgroundColor = '#DC2626';
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeSignatureModal() {
        const modal = document.getElementById('signatureModal');
        const signatureInput = document.getElementById('signatureInput');

        modal.classList.add('hidden');
        modal.classList.remove('flex');

        signatureInput.value = '';
    }

    function validateSignatureForm() {
        const signatureInput = document.getElementById('signatureInput');

        if (signatureInput.value.trim() === '') {
            alert('Please enter your digital signature');
            return false;
        }

        return true;
    }
</script>

@endsection