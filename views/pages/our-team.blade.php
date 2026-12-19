@extends('layouts.guest')


@section('content')

@php

    $faculties = collect([
        [
            'title' => 'Dr. A. Nirmala',
            'designation' => 'Founder',
            'qualifications' => 'MA, Ph.D',
            'subjects_assigned' => 'Psychology',
        ],
        [
            'title' => 'Anitha Rinu George',
            'designation' => 'Principal',
            'qualifications' => 'M.Sc, M.Ed',
            'subjects_assigned' => 'Science',
        ],
        [
            'title' => 'Sarithakumari S',
            'designation' => 'PGT',
            'qualifications' => 'M.Sc, SET, B.Ed, DCA',
            'subjects_assigned' => 'Mathematics',
        ],
        [
            'title' => 'Karthika M N',
            'designation' => 'PGT',
            'qualifications' => 'B.Sc, MCA',
            'subjects_assigned' => 'Computer Science',
        ],
        [
            'title' => 'Aswathy Raman P',
            'designation' => 'PGT',
            'qualifications' => 'M.Com, B.Ed, M.Phil',
            'subjects_assigned' => 'Accountancy, Business Studies',
        ],
        [
            'title' => 'Sree Parvathy S S',
            'designation' => 'PGT',
            'qualifications' => 'MA, B.Ed, NET',
            'subjects_assigned' => 'Social Science, Economics',
        ],
        [
            'title' => 'Indulekha D',
            'designation' => 'PGT',
            'qualifications' => 'MA, B.Ed, CTET, NET',
            'subjects_assigned' => 'Malayalam',
        ],
        [
            'title' => 'Vinitha T',
            'designation' => 'PGT',
            'qualifications' => 'M.Sc, B.Ed',
            'subjects_assigned' => 'Chemistry',
        ],
        [
            'title' => 'Archana K S',
            'designation' => 'PGT',
            'qualifications' => 'M.Sc, B.Ed',
            'subjects_assigned' => 'Maths',
        ],
        [
            'title' => 'Sreeja R',
            'designation' => 'PGT',
            'qualifications' => 'M.Sc, B.Ed, SET, M.Phil',
            'subjects_assigned' => 'Physics',
        ],
        [
            'title' => 'Chithra K G',
            'designation' => 'PGT',
            'qualifications' => 'M.Sc, B.Ed',
            'subjects_assigned' => 'Chemistry',
        ],
        [
            'title' => 'Hima S',
            'designation' => 'PGT',
            'qualifications' => 'M.Sc, B.Ed',
            'subjects_assigned' => 'Physics',
        ],
        [
            'title' => 'Sajana T J',
            'designation' => 'PGT',
            'qualifications' => 'M.Sc, B.Ed, SET',
            'subjects_assigned' => 'Biology',
        ],
        [
            'title' => 'Ambika Devi G',
            'designation' => 'PGT',
            'qualifications' => 'MA, B.Ed, CTET, SET',
            'subjects_assigned' => 'English',
        ],
        [
            'title' => 'Lekshmy S K',
            'designation' => 'PGT',
            'qualifications' => 'M.Sc, B.Ed',
            'subjects_assigned' => 'Maths',
        ],
        [
            'title' => 'Mimitha A S',
            'designation' => 'PGT',
            'qualifications' => 'M.Sc, M.Phil, B.Ed, NET, SET, CTET, KTET',
            'subjects_assigned' => 'Biology',
        ],
        [
            'title' => 'Lakshmi V S',
            'designation' => 'PGT',
            'qualifications' => 'B.Tech',
            'subjects_assigned' => 'Computer Science',
        ],
        [
            'title' => 'Akhil P S',
            'designation' => 'TGT',
            'qualifications' => 'MA, M.Ed',
            'subjects_assigned' => 'Social Science',
        ],
        [
            'title' => 'Cinju S S',
            'designation' => 'TGT',
            'qualifications' => 'M.Sc, B.Ed, SET',
            'subjects_assigned' => 'Science',
        ],
        [
            'title' => 'Beena P S',
            'designation' => 'TGT',
            'qualifications' => 'B.Sc, B.Ed, SET',
            'subjects_assigned' => 'Maths',
        ],
        [
            'title' => 'Archana R S',
            'designation' => 'TGT',
            'qualifications' => 'MA, B.Ed',
            'subjects_assigned' => 'Hindi',
        ],
        [
            'title' => 'Archana V Nair',
            'designation' => 'TGT',
            'qualifications' => 'B.Tech',
            'subjects_assigned' => 'Computer Science',
        ],
        [
            'title' => 'Unni S',
            'designation' => 'TGT',
            'qualifications' => 'KGTE, Diploma in Drawing & Painting',
            'subjects_assigned' => 'Art',
        ],
        [
            'title' => 'Hasi Cholakkal',
            'designation' => 'TGT',
            'qualifications' => 'MA, B.Ed, SET',
            'subjects_assigned' => 'English',
        ],
        [
            'title' => 'Anita Premnath',
            'designation' => 'TGT',
            'qualifications' => 'MA, B.Ed, MBA',
            'subjects_assigned' => 'English',
        ],
    ])->map(fn ($item) => (object) $item);


@endphp


    <x-system::layout.container>
        
<div class="w-full overflow-x-auto">
    <table class="w-full text-sm text-left text-gray-700 border-collapse">
        <thead class="bg-gray-100 text-gray-900">
            <tr>
                <th class="px-3 py-2 font-semibold whitespace-nowrap">SI</th>
                <th class="px-3 py-2 font-semibold whitespace-nowrap">Name</th>
                <th class="px-3 py-2 font-semibold whitespace-nowrap">Designation</th>
                <th class="px-3 py-2 font-semibold whitespace-nowrap">Qualifications</th>
                <th class="px-3 py-2 font-semibold whitespace-nowrap">Subjects Assigned</th>
            </tr>
        </thead>

        <tbody class="divide-y divide-gray-200">
            <?php foreach($faculties AS $key => $faculty): ?>
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-3 py-2 whitespace-nowrap">
                        <?php echo ++$key; ?>
                    </td>
                    <td class="px-3 py-2">
                        <?php echo ucwords(strtolower($faculty->title)); ?>
                    </td>
                    <td class="px-3 py-2">
                        <?php echo $faculty->designation; ?>
                    </td>
                    <td class="px-3 py-2">
                        <?php echo $faculty->qualifications; ?>
                    </td>
                    <td class="px-3 py-2">
                        <?php echo $faculty->subjects_assigned; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>


    </x-system::layout.container>
@endsection