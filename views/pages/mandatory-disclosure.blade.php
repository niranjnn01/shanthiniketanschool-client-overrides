@extends('layouts.guest')

@section('content')


@php
    $generalInfo = [
        ['label' => 'Name of the School', 'value' => 'Shanthiniketan School', 'break_all' => false],
        ['label' => 'Affiliation No', 'value' => '930727', 'break_all' => false],
        ['label' => 'School Code', 'value' => '75732', 'break_all' => false],
        [
            'label' => 'Address',
            'value' => "Kunnumpuram, Vilappil P. O.\nThiruvananthapuram - 695 543",
            'align_top' => true,
            'break_all' => false,
        ],
        ['label' => 'Principal Name', 'value' => 'Ms. Anitha Rinu George', 'break_all' => false],
        ['label' => 'Principal Qualification', 'value' => 'M.Sc, M.Ed', 'break_all' => false],
        ['label' => 'School Email ID', 'value' => 'info@shanthiniketanschool.com', 'break_all' => true],
        [
            'label' => 'Name of Society',
            'value' => 'Shanthiniketan Educational & Cultural Society',
            'break_all' => false,
        ],
        ['label' => 'Contact No', 'value' => '8606477227', 'break_all' => false],
        ['label' => 'Contact No (mob)', 'value' => '9061559572', 'break_all' => false],
    ];

    $facilities = [
        ['label' => 'Building blocks', 'value' => '3 Nos'],
        ['label' => 'Total area of school', 'value' => '9308 Square metres'],
        ['label' => 'Play grounds', 'value' => '2 Nos'],
        ['label' => 'Total area of play ground', 'value' => '3500 Square metres'],
        ['label' => 'Class Rooms', 'value' => '32(17/15) 36 sq.m/48 sq.m'],
        ['label' => 'Libraries', 'value' => '1 Nos'],
        ['label' => 'Internet Facility', 'value' => 'Yes'],
        ['label' => 'Auditoriums', 'value' => '1 Nos'],
        ['label' => 'Digital classrooms', 'value' => '2 Nos'],
        ['label' => 'Computers', 'value' => '17 Nos'],
        ['label' => 'No. of Girls Toilets', 'value' => '25'],
        ['label' => 'No. of Boys Toilets', 'value' => '21'],
        ['label' => 'No. of CWSN Toilets', 'value' => '1'],
        [
            'label' => 'Link of YouTube video of the inspection of school covering the infrastructure of the school',
            'url' => 'https://www.youtube.com/@shanthiniketanschooltrivan2901',
            'align_top' => true,
        ],
    ];

    $documents = [
        ['title' => 'GENERAL INFORMATION', 'path' => 'uploads/mandatory_disclosure/2026/general-information.pdf'],
        ['title' => 'STAFF (TEACHING)', 'path' => 'uploads/mandatory_disclosure/2026/staff-teaching.pdf'],
        ['title' => 'SCHOOL INFRASTRUCTURE', 'path' => 'uploads/mandatory_disclosure/2026/school-infrastructure.pdf'],
        ['title' => 'AFFILIATION EXTENSION CERTIFICATE', 'path' => 'uploads/mandatory_disclosure/2026/affiliation-extension-certificate.pdf'],
        ['title' => 'SOCIETY', 'path' => 'uploads/mandatory_disclosure/2026/society.pdf'],
        ['title' => 'NO OBJECTION CERTIFICATE', 'path' => 'uploads/mandatory_disclosure/2026/no-objection-certificate.pdf'],
        ['title' => 'PROVISIONAL RECOGNITION CERTIFICATE', 'path' => 'uploads/mandatory_disclosure/2026/provisional-recognition-certificate.pdf'],
        ['title' => 'BUILDING FITNESS CERTIFICATE', 'path' => 'uploads/mandatory_disclosure/2026/building-fitness-certificate.pdf'],
        ['title' => 'FIRE AND SAFETY CERTIFICATE', 'path' => 'uploads/mandatory_disclosure/2026/fire-and-safety-certificate.pdf'],
        ['title' => 'SELF CERTIFICATION BY SCHOOL', 'path' => 'uploads/mandatory_disclosure/2026/self-certification-by-school.pdf'],
        ['title' => 'WATER TEST REPORT', 'path' => 'uploads/mandatory_disclosure/2026/water-test-report.pdf'],
        ['title' => 'SANITARY FITNESS CERTIFICATE', 'path' => 'uploads/mandatory_disclosure/2026/sanitary-fitness-certificate.pdf'],
        ['title' => 'FEE STRUCTURE', 'path' => 'uploads/mandatory_disclosure/2026/fee-structure.pdf'],
        ['title' => 'ANNUAL ACADEMIC CALENDAR 2024 25', 'path' => 'uploads/mandatory_disclosure/2026/academic-calendar.pdf'],
        ['title' => 'SCHOOL MANAGEMENT COMMITTEE', 'path' => 'uploads/mandatory_disclosure/2026/school-management-committee.pdf'],
        ['title' => 'PTA MEMBERS', 'path' => 'uploads/mandatory_disclosure/2026/pta-members.pdf'],
        ['title' => '3 YEAR RESULT', 'path' => 'uploads/mandatory_disclosure/2026/3-year-result.pdf'],
    ];
@endphp

<x-container>
    <div class="flex flex-col md:flex-row gap-6">
        <div class="w-full md:w-2/3 space-y-6">
            <!-- General Information -->
            <section>
                <x-headings.two class="text-start">
                    General Information
                </x-headings.two>

                <table class="w-full border-collapse text-base md:text-xl text-gray-800">
                    <tbody>
                        @foreach ($generalInfo as $row)
                            <tr class="border-b border-gray-300">
                                <th
                                    scope="row"
                                    @class([
                                        'w-[35%] px-1.5 py-2 text-left font-bold',
                                        'align-top' => !empty($row['align_top']),
                                    ])
                                >
                                    {{ $row['label'] }}
                                </th>
                                <td @class(['px-1.5 py-2', 'break-all' => !empty($row['break_all'])])>
                                    {!! nl2br(e($row['value'])) !!}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </section>

            <!-- Facilities and Infrastructure -->
            <section>
                <h2 class="mb-2 border-b border-gray-300 pb-2 text-2xl font-medium text-gray-700">
                    Facilities and Infrastructure
                </h2>

                <table class="w-full border-collapse text-base md:text-xl text-gray-800">
                    <tbody>
                        @foreach ($facilities as $facility)
                            <tr class="border-b border-gray-300">
                                <td @class([
                                    'w-[39%] px-3.5 py-4',
                                    'align-top' => !empty($facility['align_top']),
                                ])>
                                    {{ $facility['label'] }}
                                </td>
                                <td @class([
                                    'px-3.5 py-4',
                                    'break-all' => !empty($facility['url']),
                                ])>
                                    @if (!empty($facility['url']))
                                        <a
                                            href="{{ $facility['url'] }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="hover:underline"
                                        >
                                            {{ $facility['url'] }}
                                        </a>
                                    @else
                                        {{ $facility['value'] }}
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </section>
        </div>

        <aside class="w-full md:w-1/3">
            
            <x-headings.four class="text-start">
                    Documents
            </x-headings.four>
                

            <ul class="overflow-hidden rounded-md border border-gray-200 divide-y divide-gray-200">
                @foreach ($documents as $doc)
                    <li>
                        <a
                            href="{{ asset($doc['path']) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="flex items-center gap-3 px-4 py-3 text-gray-700 transition-colors hover:bg-gray-50 hover:text-primary"
                        >
                            <i class="bx bx-download text-lg" aria-hidden="true"></i>
                            <span>{{ $doc['title'] }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </aside>
    </div>
</x-container>


@endsection

