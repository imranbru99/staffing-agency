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
                'phone' => '(612) 555-0615',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@rosterwell.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(612) 555-0615',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'recruiters@rosterwell.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(612) 555-0615',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Rosterwell Talent',
            'company_phone' => '(612) 555-0615',
            'company_email' => 'hello@rosterwell.example',
            'whatsapp' => '16125550615',
            'service_area' => 'Minneapolis, St. Paul, Bloomington & Twin Cities metro',
            'tax_rate' => '8.025',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Temp Desk Placement', 'sku' => 'ST-TEMP-1', 'category' => 'service', 'unit_cost' => 80, 'unit_price' => 420, 'stock_qty' => 999],
            ['name' => 'Contract Specialist Search', 'sku' => 'ST-CON-1', 'category' => 'service', 'unit_cost' => 350, 'unit_price' => 2200, 'stock_qty' => 999],
            ['name' => 'Direct Hire Fee Package', 'sku' => 'ST-DIR-1', 'category' => 'service', 'unit_cost' => 900, 'unit_price' => 6500, 'stock_qty' => 999],
            ['name' => 'Skills Assessment Battery', 'sku' => 'ST-ASS-1', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 280, 'stock_qty' => 999],
            ['name' => 'Volume Hiring Sprint', 'sku' => 'ST-VOL-1', 'category' => 'service', 'unit_cost' => 700, 'unit_price' => 4800, 'stock_qty' => 999],
            ['name' => 'Payroll of Record Setup', 'sku' => 'ST-POR-1', 'category' => 'service', 'unit_cost' => 200, 'unit_price' => 1100, 'stock_qty' => 999],
            ['name' => 'Interview Panel Coaching', 'sku' => 'ST-PANEL-1', 'category' => 'service', 'unit_cost' => 150, 'unit_price' => 750, 'stock_qty' => 999],
            ['name' => 'Badge Printer (office)', 'sku' => 'EQ-BADGE-1', 'category' => 'equipment', 'unit_cost' => 90, 'unit_price' => 0, 'stock_qty' => 3],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Nina Foster', 'email' => 'nina@example.com', 'phone' => '(612) 555-4801', 'company' => null, 'city' => 'Minneapolis', 'state' => 'MN', 'zip' => '55402', 'address' => '700 Nicollet Mall'],
            ['name' => 'Leo Grant', 'email' => 'leo@northmill.example', 'phone' => '(612) 555-4810', 'company' => 'Northmill Works', 'city' => 'Minneapolis', 'state' => 'MN', 'zip' => '55401', 'address' => '100 Washington Ave N'],
            ['name' => 'Sofia Reed', 'email' => 'sofia@stpaul.example', 'phone' => '(612) 555-4899', 'company' => null, 'city' => 'St. Paul', 'state' => 'MN', 'zip' => '55102', 'address' => '400 Wabasha'],
            ['name' => 'Ethan Brooks', 'email' => 'ethan@bloomington.co.example', 'phone' => '(612) 555-4588', 'company' => 'Bloomington Co', 'city' => 'Bloomington', 'state' => 'MN', 'zip' => '55425', 'address' => '7900 International Dr'],
            ['name' => 'Chloe Park', 'email' => 'chloe@example.com', 'phone' => '(612) 555-4577', 'company' => null, 'city' => 'Minneapolis', 'state' => 'MN', 'zip' => '55408', 'address' => '2800 Lyndale Ave S'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Temp warehouse cover — Foster', 'service_type' => 'temp', 'status' => 'scheduled', 'sq_ft' => 120, 'quoted_amount' => 4200],
            ['customer' => 1, 'title' => 'Contract analyst — Northmill', 'service_type' => 'contract', 'status' => 'in_progress', 'sq_ft' => 1, 'quoted_amount' => 2200],
            ['customer' => 2, 'title' => 'Direct hire ops lead — St Paul', 'service_type' => 'direct', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 6500],
            ['customer' => 3, 'title' => 'Volume hiring — Bloomington Co', 'service_type' => 'volume', 'status' => 'completed', 'sq_ft' => 12, 'quoted_amount' => 4800, 'final_amount' => 4800],
            ['customer' => 4, 'title' => 'Assessment battery — Park team', 'service_type' => 'assess', 'status' => 'invoiced', 'sq_ft' => 8, 'quoted_amount' => 2240, 'final_amount' => 2240],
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
                    'notes' => 'Seeded demo job for Rosterwell ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.025/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.025/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.025/100), 2) : 0,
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
            ['title' => 'Req intake — Nina Foster'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'temp',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Candidate screen — Northmill'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'contract',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(14, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Scorecards Beat Vague Culture Fit',
                'excerpt' => 'Define must-haves before outreach.',
                'cover' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1200&q=80',
                'body' => "Rosterwell locks skills and shift realities so candidates are not surprised on day one.",
            ],
            [
                'title' => 'Temp Hours Belong on the Placement Job',
                'excerpt' => 'Billing follows verified time.',
                'cover' => 'https://images.unsplash.com/photo-1542744173-8eaa53b6f8ae?auto=format&fit=crop&w=1200&q=80',
                'body' => "We ticket supervisors and rates so invoices match what actually happened.",
            ],
            [
                'title' => 'Volume Hiring Needs Daily Stage Counts',
                'excerpt' => 'Weekly surprises kill ramps.',
                'cover' => 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=1200&q=80',
                'body' => "Batch reqs get shared scorecards and visible funnel numbers.",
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
            ['category' => 'issues', 'title' => 'Candidate no-show on start day', 'body' => "Open backup list on the job; notify supervisor and log replacement stage."],
            ['category' => 'issues', 'title' => 'Req changed after screens started', 'body' => "Update scorecard and re-qualify pipeline before more interviews."],
            ['category' => 'guides', 'title' => 'First req intake checklist', 'body' => "Share title, must-haves, pay band, shift, location, and hiring manager."],
            ['category' => 'guides', 'title' => 'From req to start', 'body' => "Day 0: Scorecard.
Source.
Screen.
Interview.
Offer.
Start."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create a req/placement.
3. Schedule screens.
4. Track candidate inventory.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: reqs, inventory, invoices, scheduling.
Staff: screens and appointments."],
            ['category' => 'troubleshoot', 'title' => 'Hours mismatch on invoice', 'body' => "Compare supervisor timesheets to the placement job before reissuing."],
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
