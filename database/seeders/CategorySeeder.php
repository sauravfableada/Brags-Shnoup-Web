<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Physical Products',
                'children' => [
                    ['name' => 'Brags Everyday+'],
                    ['name' => 'Home & Living+'],
                    ['name' => 'Auto & Transport+'],
                    ['name' => 'Baby & Kids’ World+'],
                    ['name' => 'Beauty & Grooming+'],
                    ['name' => 'Books & Learning+'],
                    ['name' => 'Brags Exclusives+'],
                    ['name' => 'Computers & Tech Gear+'],
                    ['name' => 'DIY & Crafting+'],
                    ['name' => 'Electronics & Gadgets+'],
                    ['name' => 'Entertainment & Media+'],
                    ['name' => 'Fashion & Style+'],
                    ['name' => 'Food, Drink & Pantry+'],
                    ['name' => 'Garden & Outdoor Living+'],
                    ['name' => 'Gifts+'],
                    ['name' => 'Handmade & Artisanal+'],
                    ['name' => 'Health & Wellness Products+'],
                    ['name' => 'Music & Performance+'],
                    ['name' => 'Pets & Animal Care+'],
                    ['name' => 'Seasonal & Festive+'],
                    ['name' => 'Sports, Fitness & Adventure+'],
                    ['name' => 'Stationery & Work Supplies+'],
                    ['name' => 'Toys, Games & Collectibles+'],
                    ['name' => 'Vintage & Preloved+'],
                    ['name' => 'Other Physical Products'],
                ]
            ],
            [
                'name' => 'Digital Products',
                'children' => [
                    ['name' => 'Software & Apps'],
                    ['name' => 'Ebooks & Guides'],
                    ['name' => 'Digital Art & Graphics'],
                    ['name' => 'Online Courses'],
                    ['name' => 'Templates & Tools'],
                    ['name' => 'Memberships & Subscriptions'],
                    ['name' => 'Other Digital Products'],
                ]
            ],
            [
                'name' => 'Houses & Property',
                'children' => [
                    ['name' => 'Residential Sales'],
                    ['name' => 'Residential Rentals'],
                    ['name' => 'Commercial Property'],
                    ['name' => 'Holiday Rentals'],
                    ['name' => 'Land & Plots'],
                    ['name' => 'Other Property'],
                ]
            ],
            [
                'name' => 'Cars & Vehicles',
                'children' => [
                    ['name' => 'Cars'],
                    ['name' => 'Motorcycles'],
                    ['name' => 'Vans & Commercial Vehicles'],
                    ['name' => 'Car Accessories'],
                    ['name' => 'Vehicle Services'],
                    ['name' => 'Other Vehicles'],
                ]
            ],
            [
                'name' => 'Travel & Experiences',
                'children' => [
                    ['name' => 'Hotels & Accommodation'],
                    ['name' => 'Tours & Excursions'],
                    ['name' => 'Adventure Travel'],
                    ['name' => 'Wellness Retreats'],
                    ['name' => 'Experience Days'],
                    ['name' => 'Event Tickets'],
                    ['name' => 'Local Experiences'],
                    ['name' => 'Other Travel & Experiences'],
                ]
            ],
            [
                'name' => 'Financial & Professional Services',
                'children' => [
                    ['name' => 'Accounting & Finance'],
                    ['name' => 'Legal Services'],
                    ['name' => 'Business Consultancy'],
                    ['name' => 'Insurance Services'],
                    ['name' => 'Marketing & Media Services'],
                    ['name' => 'Other Financial & Professional Services'],
                ]
            ],
            [
                'name' => 'Education & Online Learning',
                'children' => [
                    ['name' => 'Tutoring'],
                    ['name' => 'Online Courses'],
                    ['name' => 'Workshops & Seminars'],
                    ['name' => 'Study Materials & Guides'],
                    ['name' => 'Other Education & Learning'],
                ]
            ],
            [
                'name' => 'Health & Wellness Services',
                'children' => [
                    ['name' => 'Personal Training'],
                    ['name' => 'Nutrition'],
                    ['name' => 'Mental Health Services'],
                    ['name' => 'Alternative Therapies'],
                    ['name' => 'Other Health & Wellness'],
                ]
            ],
            [
                'name' => 'Pets & Animals',
                'children' => [
                    ['name' => 'Pet Food'],
                    ['name' => 'Toys & Accessories'],
                    ['name' => 'Grooming Services'],
                    ['name' => 'Adoption & Rehoming'],
                    ['name' => 'Other Pets & Animals'],
                ]
            ],
            [
                'name' => 'Dating & Social Platforms',
                'children' => [
                    ['name' => 'Dating Services'],
                    ['name' => 'Interest-Based Communities'],
                    ['name' => 'Events & Meetups'],
                    ['name' => 'Other Dating & Social Platforms'],
                ]
            ],
            [
                'name' => 'Jobs & Careers',
                'children' => [
                    ['name' => 'Job Listings'],
                    ['name' => 'Recruitment Agencies'],
                    ['name' => 'Freelance & Contract Work'],
                    ['name' => 'Career Coaching'],
                    ['name' => 'CV Services'],
                    ['name' => 'Other Jobs & Careers'],
                ]
            ],
            [
                'name' => 'Food & Drink',
                'children' => [
                    ['name' => 'Restaurants'],
                    ['name' => 'Takeaways'],
                    ['name' => 'Cafés & Coffee Shops'],
                    ['name' => 'Bars & Pubs'],
                    ['name' => 'Meal Kits & Delivery'],
                    ['name' => 'Other Food & Drink'],
                ]
            ],
            [
                'name' => 'Events & Entertainment',
                'children' => [
                    ['name' => 'Concerts & Festivals'],
                    ['name' => 'Theatre & Performances'],
                    ['name' => 'Cinema'],
                    ['name' => 'Exhibitions & Shows'],
                    ['name' => 'Other Events & Entertainment'],
                ]
            ],
            [
                'name' => 'Services',
                'children' => [
                    [
                        'name' => 'Home Services',
                        'children' => [
                            ['name' => 'Plumbing & Heating'],
                            ['name' => 'Electrical Services'],
                            ['name' => 'Cleaning Services'],
                            ['name' => 'Gardening & Landscaping'],
                            ['name' => 'Home Repairs & Maintenance'],
                            ['name' => 'Interior Design & Renovation'],
                            ['name' => 'Pest Control'],
                            ['name' => 'Moving & Storage'],
                            ['name' => 'Other Home Services'],
                        ]
                    ],
                    [
                        'name' => 'Beauty & Personal Services',
                        'children' => [
                            ['name' => 'Hair Salons & Barbers'],
                            ['name' => 'Spa & Wellness'],
                            ['name' => 'Massage'],
                            ['name' => 'Nails & Skincare'],
                            ['name' => 'Makeup Services'],
                            ['name' => 'Tattoo & Piercing'],
                            ['name' => 'Grooming Services'],
                            ['name' => 'Other Beauty Services'],
                        ]
                    ],
                    [
                        'name' => 'Fitness & Coaching',
                        'children' => [
                            ['name' => 'Personal Training'],
                            ['name' => 'Yoga & Pilates'],
                            ['name' => 'Sports Coaching'],
                            ['name' => 'Martial Arts'],
                            ['name' => 'Group Fitness'],
                            ['name' => 'Dance'],
                            ['name' => 'Nutrition Coaching'],
                            ['name' => 'Other Coaching Services'],
                        ]
                    ],
                    [
                        'name' => 'Photography & Media',
                        'children' => [
                            ['name' => 'Wedding Photography'],
                            ['name' => 'Commercial Photography'],
                            ['name' => 'Videography'],
                            ['name' => 'Graphic Design'],
                            ['name' => 'Content Creation'],
                            ['name' => 'Drone Photography'],
                            ['name' => 'Other Photography Services'],
                        ]
                    ],
                    [
                        'name' => 'Professional Services',
                        'children' => [
                            ['name' => 'IT Support'],
                            ['name' => 'Web Development'],
                            ['name' => 'App Development'],
                            ['name' => 'Accounting'],
                            ['name' => 'Legal Services'],
                            ['name' => 'Marketing'],
                            ['name' => 'HR Services'],
                            ['name' => 'Business Consultancy'],
                            ['name' => 'Other Professional Services'],
                        ]
                    ],
                    [
                        'name' => 'Lifestyle Services',
                        'children' => [
                            ['name' => 'Travel Planning'],
                            ['name' => 'Tour Guides'],
                            ['name' => 'Experience Days'],
                            ['name' => 'Pet Services'],
                            ['name' => 'Entertainment Services'],
                            ['name' => 'Event Planning'],
                            ['name' => 'Personal Concierge'],
                            ['name' => 'Other Lifestyle Services'],
                        ]
                    ],
                ]
            ],
            [
                'name' => 'Charity & Community',
                'children' => [
                    ['name' => 'Registered Charities'],
                    ['name' => 'Fundraising Campaigns'],
                    ['name' => 'Community Organisations'],
                    ['name' => 'Volunteer Opportunities'],
                    ['name' => 'Social Enterprises'],
                    ['name' => 'Faith & Religious Organisations'],
                    ['name' => 'Other Charity & Community'],
                ]
            ]
        ];

        $this->seedCategories($categories);
    }

    private function seedCategories(array $categories, int $parentId = 0): void
    {
        foreach ($categories as $catData) {
            $name = $catData['name'];
            $slug = Str::slug($name);

            // Scope the updateOrCreate check to both slug and parent id to avoid child slug collisions
            $category = Category::updateOrCreate(
                [
                    'slug' => $slug,
                    'parent' => $parentId,
                ],
                [
                    'name' => $name,
                    'description' => $catData['description'] ?? null,
                    'image' => $catData['image'] ?? null,
                    'icon' => $catData['icon'] ?? null,
                ]
            );

            if (!empty($catData['children'])) {
                $this->seedCategories($catData['children'], $category->id);
            }
        }
    }
}
