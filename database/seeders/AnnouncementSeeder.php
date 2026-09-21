<?php

namespace Database\Seeders;

use App\Models\Admin\Announcement;
use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Carbon\Carbon;

class AnnouncementSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Get Users
        |--------------------------------------------------------------------------
        */
        $users = User::pluck('id')->toArray();

        if (empty($users)) {
            $this->command->error(
                'No users found. Please seed users first.'
            );

            return;
        }

        /*
        |--------------------------------------------------------------------------
        | Get Announcement Categories
        |--------------------------------------------------------------------------
        |
        | These categories represent the announcement types:
        |
        | General
        | Academic
        | Emergency
        | Administrative
        |
        |--------------------------------------------------------------------------
        */
        $categories = Category::whereIn('name', [
            'General',
            'Academic',
            'Emergency',
            'Administrative',
        ])->pluck('id', 'name')->toArray();

        /*
        |--------------------------------------------------------------------------
        | Check Required Categories
        |--------------------------------------------------------------------------
        */
        $requiredCategories = [
            'General',
            'Academic',
            'Emergency',
            'Administrative',
        ];

        foreach ($requiredCategories as $category) {
            if (!isset($categories[$category])) {
                $this->command->error(
                    "Category '{$category}' was not found. Please create it first."
                );

                return;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Announcement Data
        |--------------------------------------------------------------------------
        */
        $announcements = [

            // ================================================================
            // ACADEMIC
            // ================================================================

            [
                'title' => 'Resumption Date Confirmed for Second Semester',
                'body' => 'The university management has confirmed the official resumption date for the second semester. All returning students are advised to complete their registration and prepare adequately before returning to campus.',
                'category' => 'Academic',
            ],

            [
                'title' => 'Student Registration Portal Now Open',
                'body' => 'The student registration portal is now open for the new academic session. Students are advised to log in to their accounts and complete their course registration before the deadline.',
                'category' => 'Academic',
            ],

            [
                'title' => 'Library Extended Opening Hours',
                'body' => 'The university library will operate extended opening hours during the examination period. Students can now access the library from 7:00 AM until 11:00 PM daily.',
                'category' => 'Academic',
            ],

            [
                'title' => 'Examination Timetable Released',
                'body' => 'The official examination timetable has been released. Students are advised to download and carefully review the timetable to confirm their examination dates, venues and times.',
                'category' => 'Academic',
            ],

            [
                'title' => 'Freshers Orientation Programme',
                'body' => 'All newly admitted students are invited to participate in the upcoming orientation programme. The programme will provide important information about academic life, campus facilities and student services.',
                'category' => 'Academic',
            ],

            [
                'title' => 'Course Registration Deadline Approaching',
                'body' => 'Students who have not completed their course registration are advised to do so before the registration deadline. Late registration may attract additional charges.',
                'category' => 'Academic',
            ],

            [
                'title' => 'Academic Calendar Updated',
                'body' => 'The academic calendar has been updated to reflect recent changes to the semester schedule. Students are encouraged to review the updated calendar and plan accordingly.',
                'category' => 'Academic',
            ],

            [
                'title' => 'New Lecture Hall Available for Use',
                'body' => 'A newly renovated lecture hall is now available for academic activities. Departments have been advised to confirm their allocated venues before lectures begin.',
                'category' => 'Academic',
            ],

            [
                'title' => 'Academic Advising Week Announced',
                'body' => 'Academic advising week will begin soon. Students are encouraged to meet with their academic advisers to discuss their course selections and academic progress.',
                'category' => 'Academic',
            ],

            [
                'title' => 'Industrial Training Registration Opens',
                'body' => 'Students eligible for industrial training can now begin their registration process. Interested students should contact their departmental coordinators for further guidance.',
                'category' => 'Academic',
            ],

            [
                'title' => 'Research Seminar Series Begins',
                'body' => 'The university research office will host a series of academic seminars featuring researchers and industry professionals. Students and staff are welcome to attend.',
                'category' => 'Academic',
            ],

            [
                'title' => 'Public Lecture Scheduled',
                'body' => 'A public lecture will be held on campus as part of the university academic enrichment programme. Members of the university community are invited to attend.',
                'category' => 'Academic',
            ],

            [
                'title' => 'Important Notice to All First-Year Students',
                'body' => 'All first-year students are advised to complete their departmental registration and submit any outstanding documents before the specified deadline.',
                'category' => 'Academic',
            ],

            [
                'title' => 'Postgraduate Students Orientation',
                'body' => 'A special orientation programme has been scheduled for newly admitted postgraduate students. The programme will cover academic requirements and available university resources.',
                'category' => 'Academic',
            ],

            [
                'title' => 'Faculty Meeting Schedule Released',
                'body' => 'Faculties have released their schedules for upcoming student meetings. Students should contact their faculty offices for details about specific meeting dates and venues.',
                'category' => 'Academic',
            ],

            [
                'title' => 'Examination Preparation Advisory',
                'body' => 'Students are encouraged to begin preparing early for the upcoming examinations. The university has advised students to make effective use of available academic resources.',
                'category' => 'Academic',
            ],

            [
                'title' => 'No Examination Rescheduling Without Approval',
                'body' => 'Students are reminded that requests for examination rescheduling must follow the approved university procedure. Unauthorised changes to examination arrangements will not be accepted.',
                'category' => 'Academic',
            ],

            [
                'title' => 'Departmental Seminar Registration',
                'body' => 'Registration is now open for the upcoming departmental seminar. Interested students should contact their departmental offices for registration details.',
                'category' => 'Academic',
            ],

            [
                'title' => 'Important Notice on Examination Conduct',
                'body' => 'All students are reminded to comply with the university examination regulations. Students should review the examination conduct guidelines before the examination period.',
                'category' => 'Academic',
            ],

            [
                'title' => 'End of Semester Academic Activities',
                'body' => 'The university has released important information concerning end-of-semester academic activities. Students should monitor official channels for updates and deadlines.',
                'category' => 'Academic',
            ],


            // ================================================================
            // ADMINISTRATIVE
            // ================================================================

            [
                'title' => 'Student ID Card Collection Begins',
                'body' => 'Students can now collect their newly issued identification cards from the designated collection centre. Students are required to present valid registration evidence when collecting their cards.',
                'category' => 'Administrative',
            ],

            [
                'title' => 'Tuition Fee Payment Deadline',
                'body' => 'The deadline for payment of tuition and approved university charges is approaching. Students are advised to complete all payments before the deadline to avoid penalties.',
                'category' => 'Administrative',
            ],

            [
                'title' => 'Departmental Clearance Exercise',
                'body' => 'Departments will commence the clearance exercise for eligible students. Students should contact their departmental offices for information about required documents and clearance procedures.',
                'category' => 'Administrative',
            ],

            [
                'title' => 'Graduating Students Clearance Begins',
                'body' => 'Final-year students can now begin their graduation clearance process. Students are advised to complete clearance early to avoid delays during the graduation period.',
                'category' => 'Administrative',
            ],

            [
                'title' => 'Convocation Ceremony Announced',
                'body' => 'The university has announced the date for the upcoming convocation ceremony. Graduating students should monitor official announcements for further information about the programme.',
                'category' => 'Administrative',
            ],

            [
                'title' => 'Updated Student Handbook Available',
                'body' => 'The updated student handbook is now available through the student information portal. Students are encouraged to read the handbook and familiarise themselves with university regulations.',
                'category' => 'Administrative',
            ],

            [
                'title' => 'Scholarship Application Portal Opens',
                'body' => 'Eligible students can now apply for available scholarship opportunities through the student portal. Applicants should carefully review the requirements before submitting their applications.',
                'category' => 'Administrative',
            ],

            [
                'title' => 'New Student Portal Features Available',
                'body' => 'New features have been added to the student information portal to improve access to academic and administrative services. Students should log in to explore the updated features.',
                'category' => 'Administrative',
            ],

            [
                'title' => 'Academic Transcript Request Update',
                'body' => 'Students can now submit academic transcript requests through the designated administrative channel. Applicants should ensure that all required information is correctly provided.',
                'category' => 'Administrative',
            ],

            [
                'title' => 'Campus Accommodation Application',
                'body' => 'Applications for available campus accommodation spaces are now being processed. Interested students should submit their applications through the approved accommodation platform.',
                'category' => 'Administrative',
            ],

            [
                'title' => 'Hostel Allocation Exercise Begins',
                'body' => 'The hostel allocation exercise will begin shortly. Students who applied for accommodation should monitor their student portal for allocation updates.',
                'category' => 'Administrative',
            ],


            // ================================================================
            // Emergency
            // ================================================================

            [
                'title' => 'Campus Security Advisory',
                'body' => 'Students are reminded to remain vigilant and report suspicious activities to campus security personnel. Students should also keep their identification cards with them at all times.',
                'category' => 'Emergency',
            ],

            [
                'title' => 'Water Supply Maintenance Notice',
                'body' => 'The university works department will carry out maintenance on the campus water distribution system. Some areas may experience temporary interruptions during the exercise.',
                'category' => 'Emergency',
            ],

            [
                'title' => 'Power Maintenance Scheduled for Engineering Block',
                'body' => 'Scheduled electrical maintenance will take place around the Engineering Block. Students and staff are advised to plan activities accordingly during the maintenance period.',
                'category' => 'Emergency',
            ],

            [
                'title' => 'Emergency Contact Information Updated',
                'body' => 'The university has updated its emergency contact information. Students are advised to save the relevant campus emergency numbers for use when necessary.',
                'category' => 'Emergency',
            ],

            [
                'title' => 'Campus Safety Awareness Campaign',
                'body' => 'A campus safety awareness campaign will be conducted to educate students about personal safety, emergency procedures and responsible use of university facilities.',
                'category' => 'Emergency',
            ],

            [
                'title' => 'Campus Internet Maintenance Scheduled',
                'body' => 'The Information Technology Unit will carry out scheduled maintenance on the campus internet network. Some services may be temporarily unavailable during the maintenance period.',
                'category' => 'Emergency',
            ],

            [
                'title' => 'Computer Laboratory Maintenance',
                'body' => 'The Information Technology Unit will conduct maintenance on selected computer laboratories. Students should check with their departments for alternative laboratory arrangements.',
                'category' => 'Emergency',
            ],

            [
                'title' => 'Online Learning Platform Maintenance',
                'body' => 'Scheduled maintenance will be carried out on the university online learning platform. Temporary interruptions may occur while the maintenance is ongoing.',
                'category' => 'Emergency',
            ],


            // ================================================================
            // GENERAL
            // ================================================================

            [
                'title' => 'Student Union General Meeting',
                'body' => 'The Student Union Government will hold a general meeting for students. All students are encouraged to attend and participate in discussions concerning student welfare.',
                'category' => 'General',
            ],

            [
                'title' => 'Campus Shuttle Service Update',
                'body' => 'The campus shuttle service has released an updated transportation schedule. Students are advised to check the revised timetable before planning their movements around campus.',
                'category' => 'General',
            ],

            [
                'title' => 'Health Centre Announces New Operating Hours',
                'body' => 'The university health centre has announced revised operating hours. Students are encouraged to take note of the new schedule when planning visits to the health centre.',
                'category' => 'General',
            ],

            [
                'title' => 'Sports Week Registration Begins',
                'body' => 'Registration for the annual campus sports week is now open. Students interested in participating should register through their respective faculties or student associations.',
                'category' => 'General',
            ],

            [
                'title' => 'Cultural Week Activities Announced',
                'body' => 'The university has released the programme of activities for the upcoming cultural week. Students are encouraged to participate responsibly in the scheduled events.',
                'category' => 'General',
            ],

            [
                'title' => 'Campus Cleaning Exercise',
                'body' => 'A campus-wide environmental sanitation exercise will take place as part of the university cleanliness programme. Students and staff are encouraged to support the initiative.',
                'category' => 'General',
            ],

            [
                'title' => 'Lost and Found Office Update',
                'body' => 'Students who have lost personal belongings on campus are advised to contact the Lost and Found Office. Items recovered on campus will be recorded and kept at the designated office.',
                'category' => 'General',
            ],

            [
                'title' => 'Student Counselling Services Available',
                'body' => 'The university counselling unit continues to provide support services to students. Students who require academic or personal guidance can contact the counselling office.',
                'category' => 'General',
            ],

            [
                'title' => 'Career Development Workshop',
                'body' => 'The Career Development Centre will organise a workshop focused on employability skills, CV preparation, interviews and professional development.',
                'category' => 'General',
            ],

            [
                'title' => 'Entrepreneurship Training Programme',
                'body' => 'Students interested in entrepreneurship can register for the upcoming entrepreneurship training programme. The programme will cover business development and practical enterprise skills.',
                'category' => 'General',
            ],

            [
                'title' => 'Library Book Return Reminder',
                'body' => 'Students with overdue library materials are reminded to return borrowed books promptly. Outstanding materials may affect access to additional library services.',
                'category' => 'General',
            ],

            [
                'title' => 'Campus Feedback Survey Now Open',
                'body' => 'Students are invited to participate in the latest campus feedback survey. Your feedback will help the university identify areas for improvement across campus services.',
                'category' => 'General',
            ],
        ];


        /*
        |--------------------------------------------------------------------------
        | Create Announcements
        |--------------------------------------------------------------------------
        */
        foreach ($announcements as $announcement) {

            /*
            |--------------------------------------------------------------------------
            | Random Status
            |--------------------------------------------------------------------------
            */
            $status = fake()->randomElement([
                'published',
                'published',
                'published',
                'pending',
                'draft',
            ]);

            /*
            |--------------------------------------------------------------------------
            | Random Visibility
            |--------------------------------------------------------------------------
            */
            $visibility = fake()->randomElement([
                'public',
                'students',
                'students',
                'staff',
            ]);

            $publishedAt = null;
            $expiresAt = null;
            $isPublished = false;


            /*
            |--------------------------------------------------------------------------
            | Published Announcement
            |--------------------------------------------------------------------------
            */
            if ($status === 'published') {

                $publishedAt = Carbon::now()
                    ->subDays(
                        fake()->numberBetween(1, 60)
                    );

                $isPublished = true;

                /*
                |--------------------------------------------------------------------------
                | 30% Chance of Expiry Date
                |--------------------------------------------------------------------------
                */
                if (fake()->boolean(30)) {

                    $expiresAt = $publishedAt->copy()
                        ->addDays(
                            fake()->numberBetween(30, 90)
                        );
                }
            }


            /*
            |--------------------------------------------------------------------------
            | Generate Unique Slug
            |--------------------------------------------------------------------------
            |
            | This prevents:
            |
            | Duplicate entry for key announcements_slug_unique
            |
            |--------------------------------------------------------------------------
            */
            $baseSlug = Str::slug($announcement['title']);

            $slug = $baseSlug;

            $count = 1;

            while (Announcement::where('slug', $slug)->exists()) {

                $slug = $baseSlug . '-' . $count;

                $count++;
            }


            /*
            |--------------------------------------------------------------------------
            | Create Announcement
            |--------------------------------------------------------------------------
            */
            Announcement::create([

                'user_id' => fake()->randomElement($users),

                /*
                |--------------------------------------------------------------------------
                | Category determines announcement type
                |--------------------------------------------------------------------------
                */
                'category_id' => $categories[$announcement['category']],

                'title' => $announcement['title'],

                'body' => $announcement['body'],

                'image' => null,

                'slug' => $slug,

                'status' => $status,

                'visibility' => $visibility,

                'is_published' => $isPublished,

                'published_at' => $publishedAt,

                'expires_at' => $expiresAt,
            ]);
        }


        /*
        |--------------------------------------------------------------------------
        | Seeder Completion Message
        |--------------------------------------------------------------------------
        */
        $this->command->info(
            count($announcements) . ' announcements created successfully.'
        );

        $this->command->info(
            'Announcement categories used: General, Academic, Emergency, Administrative.'
        );
    }
}