<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(312) 555-0613',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@oakladle.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(312) 555-0613',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'bar@oakladle.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(312) 555-0613',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Oakladle Public House',
            'company_phone' => '(312) 555-0613',
            'company_email' => 'hello@oakladle.example',
            'whatsapp' => '13125550613',
            'service_area' => 'Wicker Park, Bucktown, Ukrainian Village & Near Northwest Chicago',
            'tax_rate' => '10.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Private Room Booking', 'sku' => 'OL-PRIV', 'category' => 'service', 'unit_cost' => 50, 'unit_price' => 450, 'stock_qty' => 999],
            ['name' => 'Full Buyout Deposit', 'sku' => 'OL-BUY', 'category' => 'service', 'unit_cost' => 80, 'unit_price' => 2500, 'stock_qty' => 999],
            ['name' => 'Brunch Shift Package', 'sku' => 'OL-BRUNCH', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 18, 'stock_qty' => 999],
            ['name' => 'House IPA Keg', 'sku' => 'KEG-IPA', 'category' => 'supplies', 'unit_cost' => 180, 'unit_price' => 0, 'stock_qty' => 8],
            ['name' => 'Lager Keg', 'sku' => 'KEG-LAG', 'category' => 'supplies', 'unit_cost' => 160, 'unit_price' => 0, 'stock_qty' => 6],
            ['name' => 'Whiskey Bottle Case', 'sku' => 'BOT-WHSK', 'category' => 'supplies', 'unit_cost' => 220, 'unit_price' => 0, 'stock_qty' => 12],
            ['name' => 'Pub Plate Ticket', 'sku' => 'FOOD-PUB', 'category' => 'service', 'unit_cost' => 8, 'unit_price' => 16, 'stock_qty' => 999],
            ['name' => 'Glassware Bundle', 'sku' => 'EQ-GLASS', 'category' => 'equipment', 'unit_cost' => 40, 'unit_price' => 0, 'stock_qty' => 20],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Chris Nolan', 'email' => 'chris@example.com', 'phone' => '(312) 555-4401', 'company' => null, 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60622', 'address' => '1600 N Milwaukee'],
            ['name' => 'Division Collective', 'email' => 'events@divcollective.example', 'phone' => '(312) 555-4410', 'company' => 'Division Collective', 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60622', 'address' => '1900 W Division'],
            ['name' => 'Northside Agency', 'email' => 'ops@northsideag.example', 'phone' => '(312) 555-4499', 'company' => 'Northside Agency', 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60614', 'address' => '2200 N Halsted'],
            ['name' => 'Priya Shah', 'email' => 'priya.shah@example.com', 'phone' => '(312) 555-4188', 'company' => null, 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60647', 'address' => '2400 W North Ave'],
            ['name' => 'Bucktown FC Supporters', 'email' => 'club@bucktownfc.example', 'phone' => '(312) 555-4177', 'company' => 'Bucktown FC', 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60647', 'address' => '1800 N Damen'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Back room birthday — Nolan', 'service_type' => 'private', 'status' => 'scheduled', 'sq_ft' => 35, 'quoted_amount' => 450],
            ['customer' => 1, 'title' => 'Agency buyout — Northside', 'service_type' => 'buyout', 'status' => 'in_progress', 'sq_ft' => 90, 'quoted_amount' => 2500],
            ['customer' => 2, 'title' => 'Trivia night — Division Collective', 'service_type' => 'trivia', 'status' => 'quoted', 'sq_ft' => 40, 'quoted_amount' => 200],
            ['customer' => 3, 'title' => 'Brunch — Shah', 'service_type' => 'brunch', 'status' => 'completed', 'sq_ft' => 12, 'quoted_amount' => 180, 'final_amount' => 180],
            ['customer' => 4, 'title' => 'Keg package — Bucktown FC', 'service_type' => 'keg', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 320, 'final_amount' => 320],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'JOB-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $customer->id,
                    'title' => $p['title'],
                    'service_type' => $p['service_type'],
                    'status' => $p['status'],
                    'sq_ft' => $p['sq_ft'],
                    'quoted_amount' => $p['quoted_amount'],
                    'final_amount' => $p['final_amount'] ?? null,
                    'start_date' => now()->subDays(10 - $i)->toDateString(),
                    'site_address' => trim(($customer->address ?? '').', '.$customer->city.', '.$customer->state),
                    'notes' => 'Seeded demo job for Oakladle ERP.',
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-26'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (10.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2) : 0,
                    'status' => in_array($project->status, ['completed', 'invoiced'], true) ? 'paid' : 'sent',
                ]
            );

            if ($invoice->status === 'paid') {
                Payment::query()->updateOrCreate(
                    ['reference' => 'PMT-'.$invoice->invoice_number],
                    [
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total,
                        'paid_at' => now()->subDays(3)->toDateString(),
                        'method' => 'card',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'Back room — Nolan'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'service',
                'starts_at' => now()->addDays(1)->setTime(18, 0),
                'ends_at' => now()->addDays(1)->setTime(22, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Buyout walkthrough — Northside'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(2)->setTime(15, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Keeping the Tap List Honest',
                'excerpt' => 'A board that lies empties trust faster than a dry keg.',
                'cover' => 'https://images.unsplash.com/photo-1514933651103-005eec06c04b?auto=format&fit=crop&w=1200&q=80',
                'body' => "Oakladle syncs cooler counts to the public list so pours match reality.",
            ],
            [
                'title' => 'Private Rooms Without Deposit Drama',
                'excerpt' => 'Handshake holds disappear when the calendar fills.',
                'cover' => 'https://images.unsplash.com/photo-1572116469696-31de0f17cc34?auto=format&fit=crop&w=1200&q=80',
                'body' => "Deposits and capacity sit on the booking ticket before invites go out.",
            ],
            [
                'title' => 'Brunch Prep Separate from Last Call',
                'excerpt' => 'Same kitchen, different rhythm.',
                'cover' => 'https://images.unsplash.com/photo-1551024709-8cd1b965a809?auto=format&fit=crop&w=1200&q=80',
                'body' => "Brunch shifts get their own prep sheets so late-night inventory is not raided at 10am.",
            ],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'cover_image' => $post['cover'],
                    'is_published' => true,
                    'published_at' => now()->subDays(random_int(2, 20)),
                ]
            );
        }

        $articles = [
            ['category' => 'issues', 'title' => 'Favorite tap was listed but kicked', 'body' => "Ask staff to refresh the board after a kick. Managers reconcile keg holds nightly."],
            ['category' => 'issues', 'title' => 'Private room deposit not showing', 'body' => "Deposits post as payments on the booking invoice. Check client payments in admin."],
            ['category' => 'guides', 'title' => 'Prep for a back-room booking', 'body' => "1. Share headcount.
2. Pick menu minimum.
3. Pay deposit.
4. Confirm AV and arrival."],
            ['category' => 'guides', 'title' => 'From open to closeout', 'body' => "Line check.
Service.
Kick logs.
Cashout.
Restock.
Invoice events."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add guests/clients.
2. Create a booking.
3. Schedule private rooms.
4. Track kegs and bottles.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: bookings, inventory, invoices, scheduling.
Staff: service notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Keg stock shows available but cooler empty', 'body' => "Reconcile open holds. Mark kicked kegs. Adjust stock_qty after count."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
        ];
        foreach ($articles as $article) {
            KnowledgeArticle::query()->updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'body' => $article['body'],
                    'is_published' => true,
                ]
            );
        }

        $this->call(BusinessOpsSeeder::class);
    }
}
