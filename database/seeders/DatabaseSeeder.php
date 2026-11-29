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
                'phone' => '(704) 555-0317',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@holdstead.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(704) 555-0317',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'crew@holdstead.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(704) 555-0317',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Holdstead Property Care',
            'company_phone' => '(704) 555-0317',
            'company_email' => 'hello@holdstead.example',
            'whatsapp' => '17045550317',
            'service_area' => 'Charlotte, Concord, Matthews & South End corridors',
            'tax_rate' => '7.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'HVAC Filter 16x25 (case)', 'sku' => 'FILT-1625', 'category' => 'filters', 'unit_cost' => 24, 'unit_price' => 0, 'stock_qty' => 120],
            ['name' => 'Touch-Up Paint Kit', 'sku' => 'PAINT-TU-1', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Pressure Wash Hour', 'sku' => 'SVC-PW-HR', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 125, 'stock_qty' => 999],
            ['name' => 'Grounds Route Visit', 'sku' => 'SVC-GRND', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 240, 'stock_qty' => 999],
            ['name' => 'Make-Ready Bundle', 'sku' => 'TURN-BUNDLE', 'category' => 'turns', 'unit_cost' => 110, 'unit_price' => 0, 'stock_qty' => 30],
            ['name' => 'LED Common Light', 'sku' => 'LIGHT-COM', 'category' => 'fixtures', 'unit_cost' => 22, 'unit_price' => 48, 'stock_qty' => 50],
            ['name' => 'Board-Up Panel Kit', 'sku' => 'SEC-BU-1', 'category' => 'supplies', 'unit_cost' => 28, 'unit_price' => 85, 'stock_qty' => 20],
            ['name' => 'WO Tech Hour', 'sku' => 'SVC-WO-HR', 'category' => 'service', 'unit_cost' => 48, 'unit_price' => 98, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Dana Brooks', 'email' => 'dana@southendpm.example', 'phone' => '(704) 555-7201', 'company' => 'South End PM Group', 'city' => 'Charlotte', 'state' => 'NC', 'zip' => '28203', 'address' => '1400 S Tryon St'],
            ['name' => 'Marcus Hale', 'email' => 'marcus@concordhoa.example', 'phone' => '(704) 555-7210', 'company' => 'Concord Ridge HOA', 'city' => 'Concord', 'state' => 'NC', 'zip' => '28027', 'address' => '850 Copperfield Blvd'],
            ['name' => 'Priya Nair', 'email' => 'priya@matthewsliving.example', 'phone' => '(704) 555-7299', 'company' => 'Matthews Living', 'city' => 'Matthews', 'state' => 'NC', 'zip' => '28105', 'address' => '2300 Matthews Township Pkwy'],
            ['name' => 'Evan Cole', 'email' => 'evan@uptownflats.example', 'phone' => '(704) 555-7288', 'company' => 'Uptown Flats', 'city' => 'Charlotte', 'state' => 'NC', 'zip' => '28202', 'address' => '300 S College St'],
            ['name' => 'Sofia Grant', 'email' => 'sofia@ballantynecare.example', 'phone' => '(704) 555-7277', 'company' => null, 'city' => 'Charlotte', 'state' => 'NC', 'zip' => '28277', 'address' => '15235 John J Delaney Dr'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'South End grounds — March route', 'service_type' => 'grounds', 'status' => 'scheduled', 'sq_ft' => 4, 'quoted_amount' => 2400],
            ['customer' => 1, 'title' => 'Concord make-ready — 12B', 'service_type' => 'turn', 'status' => 'in_progress', 'sq_ft' => 1, 'quoted_amount' => 890],
            ['customer' => 2, 'title' => 'Lobby light bank repair', 'service_type' => 'common', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 420],
            ['customer' => 3, 'title' => 'Filter program — Building C', 'service_type' => 'filters', 'status' => 'completed', 'sq_ft' => 48, 'quoted_amount' => 960, 'final_amount' => 940],
            ['customer' => 4, 'title' => 'Dumpster pad pressure wash', 'service_type' => 'wash', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 380, 'final_amount' => 380],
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
                    'notes' => 'Seeded demo job for Holdstead ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+7.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+7.25/100), 2) : 0,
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
            ['title' => 'Turn walk — Concord 12B'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'walkthrough',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[1]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Grounds kickoff — South End'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'route_start',
                'starts_at' => now()->addDays(2)->setTime(7, 0),
                'ends_at' => now()->addDays(2)->setTime(8, 0),
                'status' => 'confirmed',
                'location' => $customers[0]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Published Grounds Routes Calm Boards',
                'excerpt' => 'Surprises kill trust.',
                'cover' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1200&q=80',
                'body' => "Holdstead posts route weeks so HOAs know when mow and litter crews arrive.",
            ],
            [
                'title' => 'Make-Ready Checklists That Stick',
                'excerpt' => 'Keys leave when the list closes.',
                'cover' => 'https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=1200&q=80',
                'body' => "Paint, filters, and fixtures are scanned before leasing releases a unit.",
            ],
            [
                'title' => 'Work Orders PMs Can Audit',
                'excerpt' => 'Photos beat status calls.',
                'cover' => 'https://images.unsplash.com/photo-1416879595882-3373a0480b5b?auto=format&fit=crop&w=1200&q=80',
                'body' => "Every closeout attaches photos and stock used to the ERP ticket.",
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
            ['category' => 'issues', 'title' => 'Resident says grounds skipped their building', 'body' => "1. Check route log.
2. Photo the area.
3. Re-queue if missed.
4. Note access blockers."],
            ['category' => 'issues', 'title' => 'Turn delayed by missing filters', 'body' => "Pull from central stock, update WO, and notify leasing of new ready time."],
            ['category' => 'guides', 'title' => 'Monday route board', 'body' => "1. Confirm weather holds.
2. Assign crews.
3. Load litter bags.
4. Sync open WOs."],
            ['category' => 'guides', 'title' => 'From WO to invoice', 'body' => "Create.
Schedule.
Parts.
Close with photos.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add portfolio clients.
2. Create work orders.
3. Schedule routes.
4. Track inventory.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: WOs, inventory, invoices, scheduling.
Staff: field notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Filter inventory at zero', 'body' => "Restock central cage. Adjust after count. Check open filter WOs."],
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
