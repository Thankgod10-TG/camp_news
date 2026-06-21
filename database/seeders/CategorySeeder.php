<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
    // Event Categories
    ['name' => 'Lecture',           'slug' => Str::slug('Lecture'),            'type' => 'event', 'icon' => 'school',              'description' => 'Guest and academic lectures'],
    ['name' => 'Seminar',           'slug' => Str::slug('Seminar'),            'type' => 'event', 'icon' => 'co_present',          'description' => 'Educational seminars and talks'],
    ['name' => 'Workshop',          'slug' => Str::slug('Workshop'),           'type' => 'event', 'icon' => 'handyman',            'description' => 'Hands-on workshops and training'],
    ['name' => 'Conference',        'slug' => Str::slug('Conference'),         'type' => 'event', 'icon' => 'groups',              'description' => 'Academic and professional conferences'],
    ['name' => 'Convocation',       'slug' => Str::slug('Convocation'),        'type' => 'event', 'icon' => 'military_tech',       'description' => 'Graduation and convocation ceremonies'],
    ['name' => 'Club Event',        'slug' => Str::slug('Club Event'),         'type' => 'event', 'icon' => 'diversity_3',         'description' => 'Student club and society events'],
    ['name' => 'Orientation',       'slug' => Str::slug('Orientation'),        'type' => 'event', 'icon' => 'explore',             'description' => 'Orientation and welcome week events'],
    ['name' => 'Sports',            'slug' => Str::slug('Sports'),             'type' => 'event', 'icon' => 'sports',              'description' => 'Sports and recreational activities'],
    ['name' => 'Cultural Festival', 'slug' => Str::slug('Cultural Festival'),  'type' => 'event', 'icon' => 'celebration',         'description' => 'Cultural and arts festivals'],
    ['name' => 'Debate',            'slug' => Str::slug('Debate'),             'type' => 'event', 'icon' => 'record_voice_over',   'description' => 'Debate and quiz competitions'],
    ['name' => 'Hackathon',         'slug' => Str::slug('Hackathon'),          'type' => 'event', 'icon' => 'terminal',            'description' => 'Tech hackathons and innovation challenges'],
    ['name' => 'Career Fair',       'slug' => Str::slug('Career Fair'),        'type' => 'event', 'icon' => 'work',                'description' => 'Career and job fair events'],
    ['name' => 'Networking',        'slug' => Str::slug('Networking'),         'type' => 'event', 'icon' => 'hub',                 'description' => 'Networking and social events'],
    ['name' => 'Community Service', 'slug' => Str::slug('Community Service'),  'type' => 'event', 'icon' => 'volunteer_activism',  'description' => 'Community service and volunteer events'],
    ['name' => 'Health & Wellness', 'slug' => Str::slug('Health & Wellness'),  'type' => 'event', 'icon' => 'favorite',            'description' => 'Health and wellness programs'],
    ['name' => 'Charity',           'slug' => Str::slug('Charity'),            'type' => 'event', 'icon' => 'savings',             'description' => 'Charity and fundraising events'],
    ['name' => 'Award Ceremony',    'slug' => Str::slug('Award Ceremony'),     'type' => 'event', 'icon' => 'emoji_events',        'description' => 'Award and recognition ceremonies'],
    ['name' => 'Religious',         'slug' => Str::slug('Religious'),          'type' => 'event', 'icon' => 'temple_hindu',        'description' => 'Religious and cultural observances'],

    // Announcement Categories
    ['name' => 'General',           'slug' => Str::slug('General'),            'type' => 'announcement', 'icon' => 'campaign',             'description' => 'General university announcements'],
    ['name' => 'Academic',          'slug' => Str::slug('Academic'),           'type' => 'announcement', 'icon' => 'menu_book',            'description' => 'Academic related announcements'],
    ['name' => 'Emergency',         'slug' => Str::slug('Emergency'),          'type' => 'announcement', 'icon' => 'emergency',            'description' => 'Emergency and urgent announcements'],
    ['name' => 'Administrative',    'slug' => Str::slug('Administrative'),     'type' => 'announcement', 'icon' => 'admin_panel_settings', 'description' => 'Administrative announcements'],
];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}