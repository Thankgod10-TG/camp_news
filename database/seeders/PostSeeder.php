<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Carbon\Carbon;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::pluck('id')->toArray();
        $categories = Category::pluck('id')->toArray();

        if (empty($users)) {
            $this->command->error(
                'No users found. Please seed users first.'
            );

            return;
        }

        if (empty($categories)) {
            $this->command->error(
                'No categories found. Please seed categories first.'
            );

            return;
        }

        $posts = [
            [
                'title' => 'Library Extends Opening Hours for Examination Period',
                'body' => 'The university library has announced extended opening hours to support students preparing for their upcoming examinations. Students can now access the library from early morning until late evening.',
            ],

            [
                'title' => 'Students Advised to Complete Course Registration',
                'body' => 'Students who have not completed their course registration are advised to do so before the registration deadline. Late registration may attract additional administrative charges.',
            ],

            [
                'title' => 'New Study Spaces Available on Campus',
                'body' => 'Additional study spaces have been opened across campus to provide students with more convenient locations for individual and group academic activities.',
            ],

            [
                'title' => 'Campus Internet Service Receives Major Upgrade',
                'body' => 'The university has upgraded parts of its campus internet infrastructure to improve connectivity and provide students with more reliable access to online academic resources.',
            ],

            [
                'title' => 'Students Organise Community Clean-Up Exercise',
                'body' => 'Students from different departments participated in a community clean-up exercise aimed at promoting environmental responsibility and maintaining a clean campus environment.',
            ],

            [
                'title' => 'Student Union Launches Welfare Initiative',
                'body' => 'The Student Union Government has introduced a new welfare initiative designed to provide additional support and useful information to students across the university.',
            ],

            [
                'title' => 'Five Tips for Preparing Effectively for Examinations',
                'body' => 'Effective examination preparation requires proper planning, consistent revision, adequate rest and the effective use of academic resources. Students are encouraged to begin preparations early.',
            ],

            [
                'title' => 'University Announces Academic Advising Week',
                'body' => 'Academic Advising Week will provide students with an opportunity to meet academic advisers and discuss course selection, academic performance and future study plans.',
            ],

            [
                'title' => 'Career Centre Offers CV Review Services',
                'body' => 'The Career Development Centre is offering CV review services to students preparing for internships, graduate employment opportunities and professional placements.',
            ],

            [
                'title' => 'Students Celebrate Successful Cultural Week',
                'body' => 'Students across different faculties came together during the annual Cultural Week to celebrate diversity through music, dance, food, fashion and traditional performances.',
            ],

            [
                'title' => 'University Launches New Student Support Programme',
                'body' => 'A new student support programme has been introduced to help students access academic guidance, career resources and other important campus services.',
            ],

            [
                'title' => 'Campus Health Centre Reminds Students About Preventive Care',
                'body' => 'The university health centre has encouraged students to take preventive health seriously and make use of available health services when necessary.',
            ],

            [
                'title' => 'Student Entrepreneurs Showcase Innovative Businesses',
                'body' => 'Student entrepreneurs recently showcased businesses and innovative ideas ranging from technology solutions to food services and creative enterprises.',
            ],

            [
                'title' => 'University Research Team Develops New Community Project',
                'body' => 'A university research team has commenced a new project focused on developing practical solutions to challenges affecting surrounding communities.',
            ],

            [
                'title' => 'Sports Directorate Announces New Training Schedule',
                'body' => 'The university Sports Directorate has released a new training schedule for students participating in various sporting activities and competitions.',
            ],

            [
                'title' => 'Students Encouraged to Make Use of Digital Learning Resources',
                'body' => 'Students are encouraged to take advantage of the university digital learning resources, online journals, electronic books and other academic materials available to them.',
            ],

            [
                'title' => 'Campus Security Issues Important Safety Reminder',
                'body' => 'The campus security department has reminded students to remain vigilant, secure their personal belongings and report suspicious activities through the appropriate channels.',
            ],

            [
                'title' => 'New Student Handbook Now Available Online',
                'body' => 'The updated student handbook is now available through the university online platform. Students are encouraged to read the handbook and familiarise themselves with university regulations.',
            ],

            [
                'title' => 'Faculty Hosts Successful Academic Seminar',
                'body' => 'The faculty recently hosted an academic seminar featuring presentations from lecturers, researchers and students on current developments in their respective fields.',
            ],

            [
                'title' => 'Students Participate in Leadership Development Training',
                'body' => 'A group of students participated in a leadership development programme designed to improve communication, teamwork, decision-making and organisational skills.',
            ],

            [
                'title' => 'Important Information for Newly Admitted Students',
                'body' => 'Newly admitted students are encouraged to complete all required registration and documentation processes and regularly check official university communication channels for updates.',
            ],

            [
                'title' => 'Campus Book Club Announces Monthly Reading Session',
                'body' => 'The Campus Book Club has announced its next reading session. Students interested in reading and discussing books are encouraged to participate.',
            ],

            [
                'title' => 'University Introduces New Entrepreneurship Resources',
                'body' => 'New resources have been introduced to support students interested in entrepreneurship, including business development materials, mentoring opportunities and practical workshops.',
            ],

            [
                'title' => 'Students Discuss Opportunities in Technology Careers',
                'body' => 'Students interested in technology careers recently participated in an informal discussion covering software development, cybersecurity, data analysis and other technology fields.',
            ],

            [
                'title' => 'Examination Conduct Guidelines Released',
                'body' => 'The university has reminded students to comply with examination conduct regulations and maintain academic integrity throughout the examination period.',
            ],

            [
                'title' => 'Student Volunteers Support Community Outreach Programme',
                'body' => 'Student volunteers participated in a community outreach programme focused on education, awareness and support for members of the surrounding community.',
            ],

            [
                'title' => 'Campus Food Vendors Receive New Operating Guidelines',
                'body' => 'New operating guidelines have been issued to campus food vendors to promote hygiene, quality service and a better environment for students and staff.',
            ],

            [
                'title' => 'Students Share Study Techniques That Work for Them',
                'body' => 'Students have shared different study techniques that help them remain organised and focused, including group discussions, personal revision schedules and effective note-taking.',
            ],

            [
                'title' => 'University Launches Student Innovation Challenge',
                'body' => 'Students with innovative ideas are invited to participate in the new Student Innovation Challenge. Participants will have an opportunity to develop practical solutions to real-world problems.',
            ],

            [
                'title' => 'Campus Transportation Schedule Updated',
                'body' => 'The university transportation unit has updated the campus shuttle schedule. Students are advised to check the latest timetable before planning their movements around campus.',
            ],

            [
                'title' => 'Students Attend Public Lecture on Digital Transformation',
                'body' => 'Students and staff attended a public lecture exploring how digital transformation is changing education, business, communication and everyday life.',
            ],

            [
                'title' => 'Academic Writing Centre Offers Student Workshops',
                'body' => 'The Academic Writing Centre has announced a series of workshops designed to help students improve research writing, referencing, presentation and academic communication skills.',
            ],

            [
                'title' => 'Student Photographers Showcase Campus Life',
                'body' => 'A group of student photographers have showcased photographs capturing academic activities, student life, campus events and important moments around the university.',
            ],

            [
                'title' => 'University Encourages Responsible Use of Campus Facilities',
                'body' => 'Students are reminded to use university facilities responsibly and report maintenance issues promptly to the appropriate administrative units.',
            ],

            [
                'title' => 'Final-Year Students Receive Graduation Preparation Advice',
                'body' => 'Final-year students have been advised to begin preparing early for graduation clearance, documentation and other requirements associated with completing their programmes.',
            ],

            [
                'title' => 'Campus Debate Society Hosts Interdepartmental Competition',
                'body' => 'The Campus Debate Society hosted an interdepartmental debate competition featuring students discussing important social, economic and educational issues.',
            ],

            [
                'title' => 'Students Take Part in Inter-Faculty Sports Competition',
                'body' => 'Students from different faculties competed in a series of sporting activities as part of the university inter-faculty sports programme.',
            ],

            [
                'title' => 'University Counselling Centre Promotes Student Wellbeing',
                'body' => 'The university counselling centre has encouraged students to seek appropriate academic and personal guidance whenever they experience challenges that affect their studies or wellbeing.',
            ],

            [
                'title' => 'Student Union Opens Feedback Channel',
                'body' => 'The Student Union has opened a feedback channel where students can share suggestions, concerns and ideas relating to student life and campus services.',
            ],

            [
                'title' => 'New Research Resources Added to University Library',
                'body' => 'The university library has added new research materials and electronic resources to support students and researchers across different academic disciplines.',
            ],

            [
                'title' => 'Students Participate in Digital Skills Training',
                'body' => 'Students recently participated in a digital skills training session covering productivity tools, online collaboration, digital communication and basic cybersecurity awareness.',
            ],

            [
                'title' => 'University Hosts Alumni Networking Session',
                'body' => 'The university hosted an alumni networking session where students had the opportunity to interact with graduates working in different professional sectors.',
            ],

            [
                'title' => 'Campus Environmental Club Launches Sustainability Campaign',
                'body' => 'The Environmental Club has launched a sustainability campaign encouraging students to reduce waste, conserve resources and maintain a cleaner campus environment.',
            ],

            [
                'title' => 'Students Prepare for Upcoming Academic Session',
                'body' => 'Students are making preparations for the upcoming academic session, with many departments providing important information about registration, classes and academic requirements.',
            ],

            [
                'title' => 'University Announces Improved Student Portal Services',
                'body' => 'Several improvements have been introduced to the student portal to make it easier for students to access academic records, registration services and important university information.',
            ],

            [
                'title' => 'Campus Music Community Holds Student Showcase',
                'body' => 'Student musicians and performers recently held a showcase featuring original music, live performances and creative presentations from members of the campus community.',
            ],

            [
                'title' => 'Students Receive Advice on Managing Academic Workload',
                'body' => 'Students are encouraged to manage their academic workload by planning their schedules carefully, prioritising important tasks and seeking academic assistance when necessary.',
            ],

            [
                'title' => 'University Hosts Science and Technology Exhibition',
                'body' => 'Students and researchers showcased science and technology projects during an exhibition designed to promote innovation, research and practical problem solving.',
            ],

            [
                'title' => 'Campus Community Welcomes New Academic Initiatives',
                'body' => 'The university community has welcomed new academic initiatives designed to improve learning opportunities, student engagement and access to academic resources.',
            ],

            [
                'title' => 'Student Volunteers Organise Peer Learning Sessions',
                'body' => 'Student volunteers have started peer learning sessions where students can work together, discuss difficult topics and support one another academically.',
            ],

            [
                'title' => 'Important Reminder About Student Identification Cards',
                'body' => 'Students are reminded to carry their valid identification cards while on campus and present them when required by authorised university personnel.',
            ],

            [
                'title' => 'Campus Community Celebrates Academic Achievements',
                'body' => 'Members of the university community have celebrated students who achieved outstanding academic results and contributed positively to campus activities.',
            ],
        ];

        foreach ($posts as $index => $post) {

            $status = fake()->randomElement([
                'published',
                'published',
                'published',
                'published',
                'pending',
                'draft',
                'rejected',
            ]);

            $isPublished = $status === 'published';

            $publishedAt = $isPublished
                ? Carbon::now()->subDays(
                    fake()->numberBetween(1, 90)
                )
                : null;

            Post::create([
                'user_id' => fake()->randomElement($users),

                'category_id' => fake()->randomElement($categories),

                'title' => $post['title'],

                'slug' => Str::slug($post['title']) . '-' . ($index + 1),

                'body' => $post['body'],

                'featured_image' => null,

                'status' => $status,

                'is_published' => $isPublished,

                'published_at' => $publishedAt,

                'is_featured' => fake()->boolean(15),

                'views' => fake()->numberBetween(0, 5000),

                'likes' => fake()->numberBetween(0, 500),

            ]);
        }

        $this->command->info('50 posts created successfully.');
    }
}