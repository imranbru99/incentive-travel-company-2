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
                'phone' => '(615) 555-2505',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@meritspan.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(615) 555-2505',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'programs@meritspan.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(615) 555-2505',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Meritspan Incentive Travel',
            'company_phone' => '(615) 555-2505',
            'company_email' => 'hello@meritspan.example',
            'whatsapp' => '16155552505',
            'service_area' => 'Nashville, Music City & Mid-South incentive travel corridors',
            'tax_rate' => '9.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Program Brief', 'sku' => 'MS-BRIEF', 'category' => 'service', 'unit_cost' => 28, 'unit_price' => 320, 'stock_qty' => 999],
            ['name' => 'Destination Match Desk', 'sku' => 'MS-DEST', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 580, 'stock_qty' => 999],
            ['name' => 'Celebration Stack', 'sku' => 'MS-CELE', 'category' => 'service', 'unit_cost' => 32, 'unit_price' => 240, 'stock_qty' => 999],
            ['name' => 'Kit Routing', 'sku' => 'MS-KIT', 'category' => 'service', 'unit_cost' => 38, 'unit_price' => 85, 'stock_qty' => 999],
            ['name' => 'Lodging Logistics', 'sku' => 'MS-LODGE', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 175, 'stock_qty' => 999],
            ['name' => 'Reward Credit Pack', 'sku' => 'MS-REW', 'category' => 'supplies', 'unit_cost' => 70, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'VIP Host Add-On', 'sku' => 'MS-PRIV', 'category' => 'service', 'unit_cost' => 10, 'unit_price' => 350, 'stock_qty' => 999],
            ['name' => 'Trip-Week Support Day', 'sku' => 'MS-SUP', 'category' => 'service', 'unit_cost' => 10, 'unit_price' => 120, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Nora Hale', 'email' => 'nora@example.com', 'phone' => '(615) 555-3501', 'company' => null, 'city' => 'Nashville', 'state' => 'TN', 'zip' => '37203', 'address' => '501 Broadway'],
            ['name' => 'Evan Brooks', 'email' => 'evan@musicclub.example', 'phone' => '(615) 555-3510', 'company' => 'Music Club Teams', 'city' => 'Franklin', 'state' => 'TN', 'zip' => '37064', 'address' => '120 4th Ave S'],
            ['name' => 'Maya Quinn', 'email' => 'ops@cumberlandserve.example', 'phone' => '(615) 555-3599', 'company' => 'Cumberland Serve Collective', 'city' => 'Brentwood', 'state' => 'TN', 'zip' => '37027', 'address' => '5211 Maryland Way'],
            ['name' => 'Theo Park', 'email' => 'theo.park@example.com', 'phone' => '(615) 555-3188', 'company' => null, 'city' => 'Murfreesboro', 'state' => 'TN', 'zip' => '37130', 'address' => '211 W Main St'],
            ['name' => 'Avery Ng', 'email' => 'avery@meritspannet.example', 'phone' => '(615) 555-3177', 'company' => 'Meritspan Network', 'city' => 'Nashville', 'state' => 'TN', 'zip' => '37219', 'address' => '401 Union St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Brief - Hale', 'service_type' => 'brief', 'status' => 'scheduled', 'sq_ft' => 5, 'quoted_amount' => 320],
            ['customer' => 1, 'title' => 'Destination - Music Club', 'service_type' => 'destination', 'status' => 'in_progress', 'sq_ft' => 6, 'quoted_amount' => 580],
            ['customer' => 2, 'title' => 'Celebration - Cumberland Serve', 'service_type' => 'celebration', 'status' => 'quoted', 'sq_ft' => 7, 'quoted_amount' => 240],
            ['customer' => 3, 'title' => 'Kit - Park', 'service_type' => 'kit', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 85, 'final_amount' => 85],
            ['customer' => 4, 'title' => 'Lodge - Meritspan Net', 'service_type' => 'lodge', 'status' => 'invoiced', 'sq_ft' => 3, 'quoted_amount' => 175, 'final_amount' => 175],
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
                    'notes' => 'Seeded demo job for Meritspan ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (9.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+9.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+9.25/100), 2) : 0,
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
            ['title' => 'Brief - Hale'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'brief',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Destination - Music Club'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'destination',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(14, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Program Briefs Need Destination Windows on Day One',
                'excerpt' => 'A vague reward list creates remakes.',
                'cover' => 'https://images.unsplash.com/photo-1523987355523-c7b5b0dd90a7?auto=format&fit=crop&w=1200&q=80',
                'body' => "Meritspan keeps celebration holds and kit counts on one Nashville board.",
            ],
            [
                'title' => 'Celebration Stacks Fail Without Backup Venues',
                'excerpt' => 'A pin alone is not an incentive plan.',
                'cover' => 'https://images.unsplash.com/photo-1477884213360-7e9d7dcc1e48?auto=format&fit=crop&w=1200&q=80',
                'body' => "Celebration jobs attach run-of-show notes before tickets lock.",
            ],
            [
                'title' => 'Kit Routing Needs Inventory Credits',
                'excerpt' => 'Group chats lose gift counts.',
                'cover' => 'https://images.unsplash.com/photo-1492725764893-90b379c2b6e0?auto=format&fit=crop&w=1200&q=80',
                'body' => "Kit jobs publish credits per program.",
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
            ['category' => 'issues', 'title' => 'Destination cancelled after lodging locked', 'body' => "Open the destination desk, hold lodging, then update the program with alternate venues."],
            ['category' => 'issues', 'title' => 'Reward kit short mid-program', 'body' => "Pull the kit board, reissue kit notes, then confirm with the field desk."],
            ['category' => 'guides', 'title' => 'First incentive travel brief checklist', 'body' => "1. List dates and rewards.
2. Note headcount.
3. Share destination windows.
4. Flag kit budget band."],
            ['category' => 'guides', 'title' => 'From brief to last celebration close', 'body' => "Brief.
Destination match.
Celebration stack.
Kit routing.
Lodging logistics.
Trip-week support.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add teams.
2. Create incentive programs.
3. Schedule briefs.
4. Track kit packs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: programs, inventory, invoices, scheduling.
Staff: booking status and team updates."],
            ['category' => 'troubleshoot', 'title' => 'Kit inventory shows zero mid-program', 'body' => "Reconcile issued packs against open programs, restock, and pause add-ons until counts match."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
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
    }
}
