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
                'phone' => '(503) 555-0199',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@steamwell.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(503) 555-0199',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'atelier@steamwell.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(503) 555-0199',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Steamwell Tea Atelier',
            'company_phone' => '(503) 555-0199',
            'company_email' => 'hello@steamwell.example',
            'whatsapp' => '15035550199',
            'service_area' => 'Portland, Beaverton, Vancouver WA & Willamette Valley',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'House Earl Grey (kg)', 'sku' => 'TEA-EG-KG', 'category' => 'finished', 'unit_cost' => 22, 'unit_price' => 48, 'stock_qty' => 60],
            ['name' => 'Cascade Mint Blend (kg)', 'sku' => 'TEA-MINT-KG', 'category' => 'finished', 'unit_cost' => 18, 'unit_price' => 42, 'stock_qty' => 55],
            ['name' => 'Sencha Base (kg)', 'sku' => 'RAW-SENCHA', 'category' => 'raw', 'unit_cost' => 16, 'unit_price' => 0, 'stock_qty' => 80],
            ['name' => 'Bergamot Oil (oz)', 'sku' => 'RAW-BERG', 'category' => 'raw', 'unit_cost' => 8, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Tin 100g Empty', 'sku' => 'PKG-TIN-100', 'category' => 'packaging', 'unit_cost' => 0.9, 'unit_price' => 0, 'stock_qty' => 800],
            ['name' => 'Custom Blend Development', 'sku' => 'SVC-BLEND', 'category' => 'service', 'unit_cost' => 150, 'unit_price' => 450, 'stock_qty' => 999],
            ['name' => 'Hotel Amenity Kit (50)', 'sku' => 'KIT-HOTEL-50', 'category' => 'finished', 'unit_cost' => 65, 'unit_price' => 140, 'stock_qty' => 30],
            ['name' => 'Workshop Seat', 'sku' => 'SVC-WS', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 55, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Elena Park', 'email' => 'elena@hawthornecafé.example', 'phone' => '(503) 555-3301', 'company' => 'Hawthorne Cafe', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97214', 'address' => '920 SE Hawthorne Blvd'],
            ['name' => 'Jonah Reed', 'email' => 'ops@beavertoninn.example', 'phone' => '(503) 555-3310', 'company' => 'Beaverton Inn', 'city' => 'Beaverton', 'state' => 'OR', 'zip' => '97005', 'address' => '4500 SW Watson Ave'],
            ['name' => 'Priya Shah', 'email' => 'priya@vancouvertea.example', 'phone' => '(360) 555-3399', 'company' => 'Vancouver Tea House', 'city' => 'Vancouver', 'state' => 'WA', 'zip' => '98660', 'address' => '400 Main St'],
            ['name' => 'Chris Molina', 'email' => 'chris@willametteretail.example', 'phone' => '(503) 555-3188', 'company' => 'Willamette Retail Foods', 'city' => 'Lake Oswego', 'state' => 'OR', 'zip' => '97034', 'address' => '401 A Ave'],
            ['name' => 'Amelia Cho', 'email' => 'amelia@cascadiahotels.example', 'phone' => '(503) 555-3177', 'company' => 'Cascadia Hotels', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97209', 'address' => '1120 NW Couch St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Custom blend — Hawthorne', 'service_type' => 'custom', 'status' => 'scheduled', 'sq_ft' => 12, 'quoted_amount' => 540],
            ['customer' => 1, 'title' => 'Wholesale mint — Beaverton Inn', 'service_type' => 'wholesale', 'status' => 'in_progress', 'sq_ft' => 40, 'quoted_amount' => 1680],
            ['customer' => 2, 'title' => 'Private label — Vancouver Tea', 'service_type' => 'private_label', 'status' => 'quoted', 'sq_ft' => 500, 'quoted_amount' => 9200],
            ['customer' => 3, 'title' => 'Amenity kits — Cascadia', 'service_type' => 'hotel', 'status' => 'completed', 'sq_ft' => 8, 'quoted_amount' => 1120, 'final_amount' => 1100],
            ['customer' => 4, 'title' => 'Seasonal blend workshop — Willamette', 'service_type' => 'workshop', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 440, 'final_amount' => 440],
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
                    'notes' => 'Seeded demo job for Steamwell ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (0.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2) : 0,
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
            ['title' => 'Cupping lock — Hawthorne custom'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'cupping',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Amenity packing — Cascadia'],
            [
                'customer_id' => $customers[4]->id,
                'project_id' => $projectModels[3]->id,
                'type' => 'production',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[4]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Recipe Locks Beat Memory',
                'excerpt' => 'Ratios on paper.',
                'cover' => 'https://images.unsplash.com/photo-1564890369479-c4d0b8a3e0a2?auto=format&fit=crop&w=1200&q=80',
                'body' => "Steamwell never scales a blend until the lock is signed against leaf lot IDs.",
            ],
            [
                'title' => 'Allergen Notes for Botanical Blends',
                'excerpt' => 'Flag before packing.',
                'cover' => 'https://images.unsplash.com/photo-1576092768241-dec231879fc3?auto=format&fit=crop&w=1200&q=80',
                'body' => "Nut-adjacent botanicals and flavorings are listed on every private-label job.",
            ],
            [
                'title' => 'Hotel Amenity Cadence',
                'excerpt' => 'Usage drives production.',
                'cover' => 'https://images.unsplash.com/photo-1594631252845-29fc4cc8cde9?auto=format&fit=crop&w=1200&q=80',
                'body' => "We schedule amenity kits from housekeeping forecasts, not guesswork.",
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
            ['category' => 'issues', 'title' => 'Reorder tastes different from lock', 'body' => "1. Compare leaf lot IDs.
2. Re-cup retained sample.
3. Adjust or quarantine.
4. Notify the client."],
            ['category' => 'issues', 'title' => 'Tin label allergen mismatch', 'body' => "Hold packing, reprint panels, and update the private-label job."],
            ['category' => 'guides', 'title' => 'Prep checklist before blend day', 'body' => "1. Pull locked recipe.
2. Verify leaf lots.
3. Calibrate scale.
4. Reserve packing supplies."],
            ['category' => 'guides', 'title' => 'From consult to wholesale reorder', 'body' => "Consult.
Cupping.
Lock.
Produce.
Invoice.
Reorder."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add cafe/hotel accounts.
2. Create a blend job.
3. Schedule cuppings and packing.
4. Track leaf and tins.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: blend jobs, inventory, invoices, scheduling.
Staff: lab notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Leaf SKU shows zero mid-week', 'body' => "Receive purchase orders, adjust after count, check open blend jobs."],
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
