<?php

namespace Database\Seeders;

use App\Models\Admin\Event;
use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Carbon\Carbon;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::pluck('id')->toArray();
        $categories = Category::pluck('id')->toArray();

        if (empty($users)) {
            $this->command->error('No users found. Please seed users first.');
            return;
        }

        if (empty($categories)) {
            $this->command->error('No categories found. Please seed categories first.');
            return;
        }

        $events = [
            [
                'title' => 'Freshers Orientation Programme',
                'description' => 'An orientation programme for newly admitted students covering academic life, campus facilities, student services and university regulations.',
                'location' => 'University Auditorium',
                'organizer' => 'Student Affairs Division',
            ],
            [
                'title' => 'Annual Inter-Faculty Football Competition',
                'description' => 'The annual inter-faculty football competition brings together students from different faculties for a competitive sporting event.',
                'location' => 'University Sports Field',
                'organizer' => 'Sports Directorate',
            ],
            [
                'title' => 'Campus Career Fair 2026',
                'description' => 'A career development event connecting students and graduates with employers, recruiters and industry professionals.',
                'location' => 'Multipurpose Hall',
                'organizer' => 'Career Development Centre',
            ],
            [
                'title' => 'Student Leadership Summit',
                'description' => 'A leadership development programme designed to equip student leaders with practical leadership, communication and organisational skills.',
                'location' => 'Senate Conference Hall',
                'organizer' => 'Student Affairs Division',
            ],
            [
                'title' => 'Research and Innovation Exhibition',
                'description' => 'Students and researchers will showcase innovative projects, research findings and practical solutions to current challenges.',
                'location' => 'Science Complex',
                'organizer' => 'Research and Innovation Centre',
            ],
            [
                'title' => 'Public Lecture on Digital Transformation',
                'description' => 'An academic public lecture exploring the impact of digital technologies on education, business and society.',
                'location' => 'Main Auditorium',
                'organizer' => 'Academic Planning Unit',
            ],
            [
                'title' => 'Entrepreneurship Development Workshop',
                'description' => 'A practical workshop covering business planning, customer discovery, financial management and entrepreneurship fundamentals.',
                'location' => 'Business School Lecture Theatre',
                'organizer' => 'Entrepreneurship Centre',
            ],
            [
                'title' => 'Student Union General Assembly',
                'description' => 'A general assembly where students can discuss welfare, academic issues and other matters affecting the university community.',
                'location' => 'Student Union Building',
                'organizer' => 'Student Union Government',
            ],
            [
                'title' => 'Campus Health Awareness Campaign',
                'description' => 'A health awareness programme providing students with information about healthy living, preventive care and available health services.',
                'location' => 'University Health Centre',
                'organizer' => 'Health Services Department',
            ],
            [
                'title' => 'Library Research Skills Training',
                'description' => 'A practical training session teaching students how to search academic databases, evaluate sources and conduct effective research.',
                'location' => 'University Library',
                'organizer' => 'University Library',
            ],
            [
                'title' => 'Coding and Technology Bootcamp',
                'description' => 'An intensive technology training programme introducing participants to software development, problem solving and modern digital tools.',
                'location' => 'ICT Centre',
                'organizer' => 'Information Technology Unit',
            ],
            [
                'title' => 'Inter-Departmental Debate Competition',
                'description' => 'Students from different departments will compete in a debate competition focused on current social, economic and academic issues.',
                'location' => 'Arts Theatre',
                'organizer' => 'Debate Society',
            ],
            [
                'title' => 'Cultural Heritage Festival',
                'description' => 'A celebration of cultural diversity featuring music, dance, traditional food, cultural exhibitions and student performances.',
                'location' => 'University Amphitheatre',
                'organizer' => 'Cultural Affairs Committee',
            ],
            [
                'title' => 'Academic Advising Week',
                'description' => 'Students will meet academic advisers to discuss course selections, academic progress and graduation requirements.',
                'location' => 'Faculty Lecture Rooms',
                'organizer' => 'Academic Affairs Office',
            ],
            [
                'title' => 'Postgraduate Research Seminar',
                'description' => 'A seminar series providing postgraduate students with an opportunity to present research work and receive academic feedback.',
                'location' => 'Postgraduate School',
                'organizer' => 'Graduate School',
            ],
            [
                'title' => 'Campus Environmental Sanitation',
                'description' => 'A campus-wide environmental sanitation exercise aimed at promoting cleanliness and responsible waste management.',
                'location' => 'Main Campus',
                'organizer' => 'Environmental Health Unit',
            ],
            [
                'title' => 'Photography and Creative Arts Exhibition',
                'description' => 'Students will showcase photography, paintings, graphic designs and other creative works during this campus exhibition.',
                'location' => 'Arts Gallery',
                'organizer' => 'Creative Arts Society',
            ],
            [
                'title' => 'Student Mental Wellness Seminar',
                'description' => 'An educational seminar focused on student wellbeing, healthy academic routines, stress management and available support services.',
                'location' => 'Counselling Centre',
                'organizer' => 'Student Counselling Unit',
            ],
            [
                'title' => 'Inter-Faculty Basketball Tournament',
                'description' => 'Faculties will compete in the annual basketball tournament as part of the university sports programme.',
                'location' => 'Indoor Sports Complex',
                'organizer' => 'Sports Directorate',
            ],
            [
                'title' => 'Alumni Networking Event',
                'description' => 'An opportunity for current students to connect with successful alumni and learn about career opportunities and professional development.',
                'location' => 'Alumni Hall',
                'organizer' => 'Alumni Relations Office',
            ],
            [
                'title' => 'Academic Excellence Awards',
                'description' => 'Outstanding students and academic contributors will be recognised for excellence and significant achievements.',
                'location' => 'Convocation Hall',
                'organizer' => 'Vice Chancellor’s Office',
            ],
            [
                'title' => 'First Aid Training Programme',
                'description' => 'Students and staff will receive practical training in basic first aid, emergency response and safety procedures.',
                'location' => 'Health Sciences Building',
                'organizer' => 'University Health Centre',
            ],
            [
                'title' => 'Public Speaking Workshop',
                'description' => 'A practical workshop designed to help students improve public speaking, presentation and communication skills.',
                'location' => 'Communication Studies Hall',
                'organizer' => 'Student Development Centre',
            ],
            [
                'title' => 'Digital Marketing Masterclass',
                'description' => 'Participants will learn practical digital marketing strategies including social media marketing, content creation and online branding.',
                'location' => 'Business School',
                'organizer' => 'Entrepreneurship Centre',
            ],
            [
                'title' => 'Science and Technology Fair',
                'description' => 'An interactive exhibition showcasing scientific projects, experiments and technological innovations developed by students.',
                'location' => 'Science Faculty Complex',
                'organizer' => 'Faculty of Science',
            ],
            [
                'title' => 'Inter-Hall Cultural Competition',
                'description' => 'Students from different halls of residence will compete in music, dance, drama and cultural performances.',
                'location' => 'Campus Arena',
                'organizer' => 'Students Union',
            ],
            [
                'title' => 'Academic Writing Workshop',
                'description' => 'Students will learn effective academic writing techniques, referencing methods, research structure and plagiarism prevention.',
                'location' => 'University Library',
                'organizer' => 'Academic Writing Centre',
            ],
            [
                'title' => 'Campus Security Awareness Programme',
                'description' => 'A student-focused safety programme covering personal security, emergency reporting and responsible campus behaviour.',
                'location' => 'Main Auditorium',
                'organizer' => 'Campus Security Unit',
            ],
            [
                'title' => 'Innovation and Startup Pitch Day',
                'description' => 'Student entrepreneurs will pitch innovative business ideas to a panel of experienced professionals and potential partners.',
                'location' => 'Innovation Hub',
                'organizer' => 'Innovation Centre',
            ],
            [
                'title' => 'Faculty of Engineering Seminar',
                'description' => 'An academic seminar featuring presentations on emerging engineering technologies and current developments in the industry.',
                'location' => 'Engineering Lecture Theatre',
                'organizer' => 'Faculty of Engineering',
            ],
            [
                'title' => 'Student Film Screening Night',
                'description' => 'Students are invited to an evening screening featuring selected films produced by members of the campus creative community.',
                'location' => 'University Amphitheatre',
                'organizer' => 'Film and Media Society',
            ],
            [
                'title' => 'Blood Donation Drive',
                'description' => 'A voluntary blood donation programme organised to support local healthcare needs and promote awareness about blood donation.',
                'location' => 'University Health Centre',
                'organizer' => 'Medical Students Association',
            ],
            [
                'title' => 'International Students Cultural Day',
                'description' => 'International students will showcase their cultures, food, music and traditions during this multicultural campus event.',
                'location' => 'Student Centre',
                'organizer' => 'International Students Office',
            ],
            [
                'title' => 'Library Book Exhibition',
                'description' => 'The university library will host an exhibition highlighting new publications, academic resources and recommended materials.',
                'location' => 'University Library',
                'organizer' => 'University Library',
            ],
            [
                'title' => 'Women in Technology Conference',
                'description' => 'A conference highlighting opportunities, achievements and career development for women pursuing technology-related fields.',
                'location' => 'ICT Auditorium',
                'organizer' => 'Women in Technology Club',
            ],
            [
                'title' => 'Campus Music Festival',
                'description' => 'A live music festival featuring performances from student musicians, campus bands and invited performers.',
                'location' => 'University Sports Field',
                'organizer' => 'Entertainment Committee',
            ],
            [
                'title' => 'Academic Integrity Seminar',
                'description' => 'A seminar educating students about academic integrity, responsible scholarship, plagiarism and examination conduct.',
                'location' => 'Main Auditorium',
                'organizer' => 'Academic Affairs Office',
            ],
            [
                'title' => 'Career CV and Interview Clinic',
                'description' => 'Students will receive practical guidance on preparing professional CVs, writing applications and performing well during interviews.',
                'location' => 'Career Development Centre',
                'organizer' => 'Career Development Centre',
            ],
            [
                'title' => 'Inter-Faculty Volleyball Competition',
                'description' => 'Faculties will compete in a university-wide volleyball competition as part of the annual sports programme.',
                'location' => 'Sports Complex',
                'organizer' => 'Sports Directorate',
            ],
            [
                'title' => 'Student Photography Walk',
                'description' => 'Photography enthusiasts are invited to explore campus locations and participate in a guided photography and creative storytelling session.',
                'location' => 'Main Campus',
                'organizer' => 'Photography Club',
            ],
            [
                'title' => 'Leadership and Personal Development Workshop',
                'description' => 'A development workshop designed to help students build leadership qualities, confidence, teamwork and decision-making skills.',
                'location' => 'Student Development Centre',
                'organizer' => 'Student Affairs Division',
            ],
            [
                'title' => 'Campus Book Club Meeting',
                'description' => 'Members of the campus book club will meet to discuss the selected book of the month and share recommendations.',
                'location' => 'Library Discussion Room',
                'organizer' => 'Campus Book Club',
            ],
            [
                'title' => 'Public Health Lecture Series',
                'description' => 'A public health lecture covering important community health issues and practical approaches to disease prevention.',
                'location' => 'Health Sciences Auditorium',
                'organizer' => 'Faculty of Health Sciences',
            ],
            [
                'title' => 'Student Innovation Challenge',
                'description' => 'Students will compete to develop innovative solutions to real-world problems through teamwork and practical project development.',
                'location' => 'Innovation Hub',
                'organizer' => 'Innovation Centre',
            ],
            [
                'title' => 'Graduating Students Career Forum',
                'description' => 'A special career forum designed to prepare final-year students for employment, entrepreneurship and postgraduate opportunities.',
                'location' => 'Convocation Hall',
                'organizer' => 'Career Development Centre',
            ],
            [
                'title' => 'Campus Chess Tournament',
                'description' => 'Students are invited to participate in the annual campus chess tournament. Players of different experience levels are welcome.',
                'location' => 'Student Centre',
                'organizer' => 'Chess Club',
            ],
            [
                'title' => 'Student Entrepreneurship Expo',
                'description' => 'Student-owned businesses will showcase their products and services while connecting with potential customers and partners.',
                'location' => 'Multipurpose Hall',
                'organizer' => 'Entrepreneurship Centre',
            ],
            [
                'title' => 'Environmental Sustainability Forum',
                'description' => 'A campus forum discussing environmental sustainability, climate awareness, waste reduction and responsible resource use.',
                'location' => 'Main Auditorium',
                'organizer' => 'Environmental Club',
            ],
            [
                'title' => 'End of Semester Student Concert',
                'description' => 'Students are invited to an end-of-semester entertainment event featuring music, performances and other campus activities.',
                'location' => 'Campus Arena',
                'organizer' => 'Student Entertainment Committee',
            ],
            [
                'title' => 'Graduation Preparation Seminar',
                'description' => 'Final-year students will receive important information about graduation requirements, clearance, documentation and convocation procedures.',
                'location' => 'Convocation Hall',
                'organizer' => 'Academic Affairs Office',
            ],
            [
                'title' => 'Campus Volunteer Programme',
                'description' => 'Students interested in community service can participate in a volunteer programme focused on supporting campus and surrounding communities.',
                'location' => 'Student Affairs Building',
                'organizer' => 'Community Service Unit',
            ],
            [
                'title' => 'Student Digital Skills Training',
                'description' => 'A practical digital skills training programme covering productivity tools, online collaboration, cybersecurity awareness and digital communication.',
                'location' => 'ICT Training Centre',
                'organizer' => 'Information Technology Unit',
            ],
        ];

        foreach ($events as $index => $event) {

            $status = fake()->randomElement([
                'approved',
                'approved',
                'approved',
                'pending',
                'draft',
                'cancelled',
            ]);

            $visibility = fake()->randomElement([
                'public',
                'students',
                'students',
                'staff',
            ]);

            // Create dates spread across the past and future
            $eventDate = Carbon::today()
                ->addDays(fake()->numberBetween(-30, 90));

            $startHour = fake()->randomElement([
                8, 9, 10, 11, 12, 13, 14, 15, 16, 17
            ]);

            $startTime = sprintf('%02d:00:00', $startHour);

            $endTime = sprintf(
                '%02d:00:00',
                min($startHour + fake()->numberBetween(1, 3), 23)
            );

            $registrationDeadline = $eventDate->copy()
                ->subDays(fake()->numberBetween(1, 14))
                ->setTime(23, 59, 59);

            $isPublished = in_array($status, ['approved']);

            // Approved events are published
            if ($status === 'approved') {
                $isPublished = true;
            }

            Event::create([
                'user_id' => fake()->randomElement($users),
                'category_id' => fake()->randomElement($categories),

                'title' => $event['title'],
                'slug' => Str::slug($event['title']) . '-' . ($index + 1),

                'description' => $event['description'],

                'image' => null,

                'location' => $event['location'],

                'event_link' => fake()->boolean(15)
                    ? 'https://meet.example.com/event-' . ($index + 1)
                    : null,

                'event_date' => $eventDate->format('Y-m-d'),

                'start_time' => $startTime,
                'end_time' => $endTime,

                'registration_deadline' => $registrationDeadline,

                'organizer' => $event['organizer'],

                'max_attendees' => fake()->randomElement([
                    50,
                    100,
                    150,
                    200,
                    300,
                    500,
                    null,
                ]),

                'visibility' => $visibility,

                'status' => $status,

                'is_featured' => fake()->boolean(15),

                'is_published' => $isPublished,

                'ai_status' => fake()->randomElement([
                    'safe',
                    'safe',
                    'safe',
                    'unchecked',
                    'flagged',
                ]),

                'views' => fake()->numberBetween(0, 2500),
            ]);
        }

        $this->command->info('50 events created successfully.');
    }
}