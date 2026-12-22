<?php

namespace Database\Seeders;

use App\Enums\CandidateStatus;
use App\Models\Candidate;
use App\Models\CandidateDocument;
use App\Models\CandidateEducation;
use App\Models\CandidateInterview;
use App\Models\CandidateStatusHistory;
use App\Models\CandidateWorkExperience;
use App\Models\Department;
use Illuminate\Database\Seeder;

class CandidateSeeder extends Seeder
{
    public function run(): void
    {
        $departments = Department::pluck('id', 'code');

        // ─────────────────────────────────────────────
        // 12 candidate realistis — tersebar di semua status enum
        // ─────────────────────────────────────────────
        $candidates = [
            [
                'candidate_code'      => 'CAND-2024-001',
                'full_name'           => 'Sokha Chan',
                'khmer_name'          => 'សុខា ចាន់',
                'gender'              => 'female',
                'date_of_birth'       => '1995-06-15',
                'nationality'         => 'Cambodian',
                'phone_number'        => '+855 12 345 678',
                'email'               => 'sokha.chan@example.com',
                'province'            => 'Phnom Penh',
                'current_address'     => 'Street 271, Sangkat Toul Tom Poung, Phnom Penh',
                'position_applied'    => 'IT Officer',
                'department_id'       => $departments['IT'] ?? null,
                'expected_salary'     => 800,
                'expected_start_date' => '2024-12-01',
                'source_of_application' => 'LinkedIn',
                'application_date'    => '2024-11-01',
                'status'              => CandidateStatus::CV_SCREENING->value,
            ],
            [
                'candidate_code'      => 'CAND-2024-002',
                'full_name'           => 'Dara Sok',
                'khmer_name'          => 'ដារា សុខ',
                'gender'              => 'male',
                'date_of_birth'       => '1990-03-22',
                'nationality'         => 'Cambodian',
                'phone_number'        => '+855 12 987 654',
                'email'               => 'dara.sok@example.com',
                'province'            => 'Siem Reap',
                'current_address'     => 'Siem Reap City',
                'position_applied'    => 'Finance Manager',
                'department_id'       => $departments['FIN'] ?? null,
                'expected_salary'     => 2500,
                'expected_start_date' => '2025-01-15',
                'source_of_application' => 'Referral',
                'application_date'    => '2024-11-10',
                'status'              => CandidateStatus::INTERVIEW_SCHEDULED->value,
            ],
            [
                'candidate_code'      => 'CAND-2024-003',
                'full_name'           => 'Sophea Lim',
                'khmer_name'          => 'សុភា លីម',
                'gender'              => 'female',
                'date_of_birth'       => '1998-09-08',
                'nationality'         => 'Cambodian',
                'phone_number'        => '+855 15 222 333',
                'email'               => 'sophea.lim@example.com',
                'province'            => 'Battambang',
                'current_address'     => 'Battambang City',
                'position_applied'    => 'HR Clerk',
                'department_id'       => $departments['HR'] ?? null,
                'expected_salary'     => 500,
                'expected_start_date' => '2024-12-15',
                'source_of_application' => 'Facebook',
                'application_date'    => '2024-11-15',
                'status'              => CandidateStatus::NEW->value,
            ],
            [
                'candidate_code'      => 'CAND-2024-004',
                'full_name'           => 'Vibol Tep',
                'khmer_name'          => 'វិបុល ទេព',
                'gender'              => 'male',
                'date_of_birth'       => '1993-12-01',
                'nationality'         => 'Cambodian',
                'phone_number'        => '+855 11 444 555',
                'email'               => 'vibol.tep@example.com',
                'province'            => 'Phnom Penh',
                'current_address'     => 'Phnom Penh',
                'position_applied'    => 'Accounting Clerk',
                'department_id'       => $departments['FIN'] ?? null,
                'expected_salary'     => 600,
                'expected_start_date' => '2024-12-20',
                'source_of_application' => 'LinkedIn',
                'application_date'    => '2024-11-18',
                'status'              => CandidateStatus::OFFERED->value,
            ],
            [
                'candidate_code'      => 'CAND-2024-005',
                'full_name'           => 'Chanmony Keo',
                'khmer_name'          => 'ច័ន្ទមុនី កែវ',
                'gender'              => 'female',
                'date_of_birth'       => '1997-05-20',
                'nationality'         => 'Cambodian',
                'phone_number'        => '+855 16 777 888',
                'email'               => 'chanmony.keo@example.com',
                'province'            => 'Mondulkiri',
                'current_address'     => 'Mondulkiri Province',
                'position_applied'    => 'Plantation Clerk',
                'department_id'       => $departments['PLT-PLA'] ?? null,
                'expected_salary'     => 450,
                'expected_start_date' => '2024-12-01',
                'source_of_application' => 'Walk-in',
                'application_date'    => '2024-11-20',
                'status'              => CandidateStatus::HIRED->value,
            ],
            [
                'candidate_code'      => 'CAND-2024-006',
                'full_name'           => 'Rithy Meas',
                'khmer_name'          => 'រិទ្ធី មាស',
                'gender'              => 'male',
                'date_of_birth'       => '1988-08-12',
                'nationality'         => 'Cambodian',
                'phone_number'        => '+855 17 999 000',
                'email'               => 'rithy.meas@example.com',
                'province'            => 'Phnom Penh',
                'current_address'     => 'Phnom Penh',
                'position_applied'    => 'GIS Officer',
                'department_id'       => $departments['TEC'] ?? null,
                'expected_salary'     => 700,
                'expected_start_date' => '2024-12-05',
                'source_of_application' => 'LinkedIn',
                'application_date'    => '2024-11-22',
                'status'              => CandidateStatus::REJECTED->value,
            ],
            [
                'candidate_code'      => 'CAND-2024-007',
                'full_name'           => 'Bopha Em',
                'khmer_name'          => 'បុប្ផា អេម',
                'gender'              => 'female',
                'date_of_birth'       => '1996-11-30',
                'nationality'         => 'Cambodian',
                'phone_number'        => '+855 10 123 456',
                'email'               => 'bopha.em@example.com',
                'province'            => 'Phnom Penh',
                'current_address'     => 'Phnom Penh',
                'position_applied'    => 'System Administrator',
                'department_id'       => $departments['IT'] ?? null,
                'expected_salary'     => 1200,
                'expected_start_date' => '2024-12-10',
                'source_of_application' => 'Referral',
                'application_date'    => '2024-11-25',
                'status'              => CandidateStatus::SHORTLISTED->value,
            ],
            [
                'candidate_code'      => 'CAND-2024-008',
                'full_name'           => 'Narith Kry',
                'khmer_name'          => 'ណារិទ្ធ គ្រី',
                'gender'              => 'male',
                'date_of_birth'       => '1994-04-05',
                'nationality'         => 'Cambodian',
                'phone_number'        => '+855 12 000 111',
                'email'               => 'narith.kry@example.com',
                'province'            => 'Kampong Cham',
                'current_address'     => 'Kampong Cham Province',
                'position_applied'    => 'Maintenance Technician',
                'department_id'       => $departments['PLT-MNT'] ?? null,
                'expected_salary'     => 400,
                'expected_start_date' => '2024-12-01',
                'source_of_application' => 'Facebook',
                'application_date'    => '2024-11-26',
                'status'              => CandidateStatus::INTERVIEWED->value,
            ],
            [
                'candidate_code'      => 'CAND-2024-009',
                'full_name'           => 'Kimsan Pheak',
                'khmer_name'          => 'គីមសាន ភក្តី',
                'gender'              => 'male',
                'date_of_birth'       => '1992-07-14',
                'nationality'         => 'Cambodian',
                'phone_number'        => '+855 15 666 777',
                'email'               => 'kimsan.pheak@example.com',
                'province'            => 'Phnom Penh',
                'current_address'     => 'Phnom Penh',
                'position_applied'    => 'Software Developer',
                'department_id'       => $departments['IT'] ?? null,
                'expected_salary'     => 1500,
                'expected_start_date' => '2024-12-15',
                'source_of_application' => 'LinkedIn',
                'application_date'    => '2024-11-28',
                'status'              => CandidateStatus::PASSED->value,
            ],
            [
                'candidate_code'      => 'CAND-2024-010',
                'full_name'           => 'Sreynich Chhorn',
                'khmer_name'          => 'ស្រីនិច ឈរ',
                'gender'              => 'female',
                'date_of_birth'       => '1999-01-10',
                'nationality'         => 'Cambodian',
                'phone_number'        => '+855 16 888 999',
                'email'               => 'sreynich.chhorn@example.com',
                'province'            => 'Kandal',
                'current_address'     => 'Kandal Province',
                'position_applied'    => 'HR Assistant',
                'department_id'       => $departments['HR'] ?? null,
                'expected_salary'     => 450,
                'expected_start_date' => '2024-12-20',
                'source_of_application' => 'Facebook',
                'application_date'    => '2024-11-29',
                'status'              => CandidateStatus::FAILED->value,
            ],
            [
                'candidate_code'      => 'CAND-2024-011',
                'full_name'           => 'Piseth Nou',
                'khmer_name'          => 'ពិសិដ្ឋ នូ',
                'gender'              => 'male',
                'date_of_birth'       => '1991-03-17',
                'nationality'         => 'Cambodian',
                'phone_number'        => '+855 17 555 666',
                'email'               => 'piseth.nou@example.com',
                'province'            => 'Siem Reap',
                'current_address'     => 'Siem Reap',
                'position_applied'    => 'Stock Keeper',
                'department_id'       => $departments['TEC'] ?? null,
                'expected_salary'     => 500,
                'expected_start_date' => '2025-01-01',
                'source_of_application' => 'Referral',
                'application_date'    => '2024-11-30',
                'status'              => CandidateStatus::ON_HOLD->value,
            ],
            [
                'candidate_code'      => 'CAND-2024-012',
                'full_name'           => 'Malis Chea',
                'khmer_name'          => 'ម៉ាលីស ជា',
                'gender'              => 'female',
                'date_of_birth'       => '1995-10-25',
                'nationality'         => 'Cambodian',
                'phone_number'        => '+855 11 333 444',
                'email'               => 'malis.chea@example.com',
                'province'            => 'Phnom Penh',
                'current_address'     => 'Phnom Penh',
                'position_applied'    => 'Purchaser Assistant Officer',
                'department_id'       => $departments['HR'] ?? null,
                'expected_salary'     => 650,
                'expected_start_date' => '2024-12-10',
                'source_of_application' => 'LinkedIn',
                'application_date'    => '2024-12-01',
                'status'              => CandidateStatus::OFFERED->value,
            ],
        ];

        foreach ($candidates as $data) {
            $candidate = Candidate::updateOrCreate(
                ['candidate_code' => $data['candidate_code']],
                $data
            );

            // Status history — pakai kolom from_status / to_status / notes / changed_by
            CandidateStatusHistory::firstOrCreate(
                [
                    'candidate_id' => $candidate->id,
                    'to_status'    => $candidate->status,
                ],
                [
                    'from_status' => null,
                    'notes'       => 'Initial status seeded',
                    'changed_by'  => null,
                ]
            );
        }

        // ─────────────────────────────────────────────
        // Educations — kolom: education_level, institution, major, degree, graduation_year
        // ─────────────────────────────────────────────
        $sokha  = Candidate::where('candidate_code', 'CAND-2024-001')->first();
        $dara   = Candidate::where('candidate_code', 'CAND-2024-002')->first();
        $kimsan = Candidate::where('candidate_code', 'CAND-2024-009')->first();

        if ($sokha) {
            foreach (
                [
                    ['education_level' => 'High School', 'institution' => 'Phnom Penh High School',        'major' => 'Science',            'degree' => 'Diploma',                 'graduation_year' => 2014],
                    ['education_level' => 'Bachelor',    'institution' => 'Royal University of Phnom Penh', 'major' => 'Computer Science', 'degree' => 'Bachelor of Science',      'graduation_year' => 2018],
                ] as $edu
            ) {
                CandidateEducation::firstOrCreate(
                    ['candidate_id' => $sokha->id, 'institution' => $edu['institution']],
                    $edu
                );
            }
        }

        if ($dara) {
            foreach (
                [
                    ['education_level' => 'High School', 'institution' => 'Siem Reap High School',              'major' => 'General',    'degree' => 'Diploma',                        'graduation_year' => 2008],
                    ['education_level' => 'Bachelor',    'institution' => 'National University of Management', 'major' => 'Accounting', 'degree' => 'Bachelor of Business Administration', 'graduation_year' => 2012],
                ] as $edu
            ) {
                CandidateEducation::firstOrCreate(
                    ['candidate_id' => $dara->id, 'institution' => $edu['institution']],
                    $edu
                );
            }
        }

        if ($kimsan) {
            foreach (
                [
                    ['education_level' => 'Bachelor', 'institution' => 'Institute of Technology of Cambodia', 'major' => 'Software Engineering', 'degree' => 'Bachelor of Engineering', 'graduation_year' => 2015],
                ] as $edu
            ) {
                CandidateEducation::firstOrCreate(
                    ['candidate_id' => $kimsan->id, 'institution' => $edu['institution']],
                    $edu
                );
            }
        }

        // ─────────────────────────────────────────────
        // Work Experiences — kolom: company_name, position, start_date, end_date, job_description, reason_for_leaving
        // (is_current tidak ada → pakai end_date null untuk "current")
        // ─────────────────────────────────────────────
        if ($sokha) {
            CandidateWorkExperience::firstOrCreate(
                ['candidate_id' => $sokha->id, 'company_name' => 'Tech Solutions Co.'],
                [
                    'position'          => 'Junior IT Support',
                    'start_date'        => '2018-06-01',
                    'end_date'          => '2021-12-31',
                    'job_description'   => 'Handled tier-1 IT support for 200+ users.',
                    'reason_for_leaving' => 'Career growth',
                ]
            );
            CandidateWorkExperience::firstOrCreate(
                ['candidate_id' => $sokha->id, 'company_name' => 'Digital Co.'],
                [
                    'position'        => 'IT Officer',
                    'start_date'      => '2022-01-01',
                    'end_date'        => null,
                    'job_description' => 'Current role — network & server administration.',
                ]
            );
        }

        if ($dara) {
            CandidateWorkExperience::firstOrCreate(
                ['candidate_id' => $dara->id, 'company_name' => 'Finance Group Ltd.'],
                [
                    'position'          => 'Senior Accountant',
                    'start_date'        => '2015-01-01',
                    'end_date'          => '2024-10-31',
                    'job_description'   => 'Led accounting team of 5, month-end closing, tax filing.',
                    'reason_for_leaving' => 'Looking for management role',
                ]
            );
        }

        if ($kimsan) {
            CandidateWorkExperience::firstOrCreate(
                ['candidate_id' => $kimsan->id, 'company_name' => 'Startup Tech KH'],
                [
                    'position'        => 'Backend Developer',
                    'start_date'      => '2018-03-01',
                    'end_date'        => null,
                    'job_description' => 'Laravel, MySQL, AWS. Built REST APIs for 50k+ users.',
                ]
            );
        }

        // ─────────────────────────────────────────────
        // Interviews — kolom: scheduled_at, interview_type, location, interviewer_id, result, notes, score
        // ─────────────────────────────────────────────
        if ($dara) {
            CandidateInterview::firstOrCreate(
                ['candidate_id' => $dara->id, 'scheduled_at' => '2024-12-05 10:00:00'],
                [
                    'interview_type' => 'in_person',
                    'location'       => 'Head Office - Meeting Room A',
                    'result'         => 'pending',
                    'notes'          => 'First round — technical interview for Finance Manager.',
                ]
            );
        }
        if ($sokha) {
            CandidateInterview::firstOrCreate(
                ['candidate_id' => $sokha->id, 'scheduled_at' => '2024-12-03 14:00:00'],
                [
                    'interview_type' => 'video',
                    'location'       => 'Zoom Meeting',
                    'result'         => 'pending',
                    'notes'          => 'Technical assessment for IT Officer.',
                ]
            );
        }
        if ($kimsan) {
            CandidateInterview::firstOrCreate(
                ['candidate_id' => $kimsan->id, 'scheduled_at' => '2024-12-02 09:00:00'],
                [
                    'interview_type' => 'video',
                    'location'       => 'Google Meet',
                    'result'         => 'passed',
                    'score'          => 85,
                    'notes'          => 'Strong technical performance. Recommended for offer.',
                ]
            );
        }

        // ─────────────────────────────────────────────
        // Documents — kolom: category, title, description, file_path, original_filename, mime_type, file_size, uploaded_by
        // ─────────────────────────────────────────────
        if ($sokha) {
            CandidateDocument::firstOrCreate(
                ['candidate_id' => $sokha->id, 'title' => 'Sokha Chan - CV'],
                [
                    'category'          => 'cv_resume',
                    'description'       => 'Updated CV with 3 years experience.',
                    'file_path'         => 'candidates/documents/sokha_chan_cv.pdf',
                    'original_filename' => 'sokha_chan_cv.pdf',
                    'mime_type'         => 'application/pdf',
                    'file_size'         => 245760,
                ]
            );
        }

        if ($dara) {
            CandidateDocument::firstOrCreate(
                ['candidate_id' => $dara->id, 'title' => 'Dara Sok - CV'],
                [
                    'category'          => 'cv_resume',
                    'description'       => 'CV with 10 years finance experience.',
                    'file_path'         => 'candidates/documents/dara_sok_cv.pdf',
                    'original_filename' => 'dara_sok_cv.pdf',
                    'mime_type'         => 'application/pdf',
                    'file_size'         => 312000,
                ]
            );
            CandidateDocument::firstOrCreate(
                ['candidate_id' => $dara->id, 'title' => 'Dara Sok - Degree'],
                [
                    'category'          => 'education_certificate',
                    'description'       => 'Bachelor of Business Administration.',
                    'file_path'         => 'candidates/documents/dara_sok_degree.pdf',
                    'original_filename' => 'dara_sok_degree.pdf',
                    'mime_type'         => 'application/pdf',
                    'file_size'         => 512000,
                ]
            );
        }

        if ($kimsan) {
            CandidateDocument::firstOrCreate(
                ['candidate_id' => $kimsan->id, 'title' => 'Kimsan Pheak - CV'],
                [
                    'category'          => 'cv_resume',
                    'description'       => 'Backend developer CV.',
                    'file_path'         => 'candidates/documents/kimsan_pheak_cv.pdf',
                    'original_filename' => 'kimsan_pheak_cv.pdf',
                    'mime_type'         => 'application/pdf',
                    'file_size'         => 280000,
                ]
            );
        }

        $this->command?->info('Candidates seeded: ' .
            Candidate::count() . ' candidates, ' .
            CandidateEducation::count() . ' educations, ' .
            CandidateWorkExperience::count() . ' work experiences, ' .
            CandidateInterview::count() . ' interviews, ' .
            CandidateDocument::count() . ' documents, ' .
            CandidateStatusHistory::count() . ' status histories');
    }
}
