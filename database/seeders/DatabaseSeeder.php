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
                'phone' => '(503) 555-0163',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@cratewisepackship.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(503) 555-0163',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'counter@cratewisepackship.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(503) 555-0163',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Cratewise Pack & Ship',
            'company_phone' => '(503) 555-0163',
            'company_email' => 'hello@cratewisepackship.example',
            'whatsapp' => '15035550163',
            'service_area' => 'Portland, Beaverton, Gresham, Lake Oswego & Greater Metro',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Custom Pack — Small', 'sku' => 'PACK-CUS-SM', 'category' => 'service', 'unit_cost' => 8, 'unit_price' => 22, 'stock_qty' => 200],
            ['name' => 'Custom Pack — Large', 'sku' => 'PACK-CUS-LG', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 48, 'stock_qty' => 120],
            ['name' => 'Wooden Crate Build', 'sku' => 'PACK-CRATE', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 125, 'stock_qty' => 40],
            ['name' => 'Carrier Label Desk Fee', 'sku' => 'PACK-LBL', 'category' => 'service', 'unit_cost' => 2, 'unit_price' => 6, 'stock_qty' => 400],
            ['name' => 'Freight Drop Coordination', 'sku' => 'PACK-FRT', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 55, 'stock_qty' => 50],
            ['name' => 'Bubble Mailer 10x13 (25)', 'sku' => 'SUP-MAIL-25', 'category' => 'supplies', 'unit_cost' => 6, 'unit_price' => 16, 'stock_qty' => 80],
            ['name' => 'Packing Tape Case', 'sku' => 'SUP-TAPE', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 42, 'stock_qty' => 60],
            ['name' => 'Ecom Return Relabel', 'sku' => 'PACK-RET', 'category' => 'service', 'unit_cost' => 5, 'unit_price' => 14, 'stock_qty' => 100],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Jade Okonkwo', 'email' => 'jade@hawthornearts.example', 'phone' => '(503) 555-2201', 'company' => 'Hawthorne Arts Collective', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97214', 'address' => '4120 SE Hawthorne Blvd'],
            ['name' => 'Miles Tran', 'email' => 'miles@pnwgearco.example', 'phone' => '(503) 555-2210', 'company' => 'PNW Gear Co', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97209', 'address' => '123 NW 2nd Ave'],
            ['name' => 'Elena Brooks', 'email' => 'elena@beavertonmakers.example', 'phone' => '(503) 555-2299', 'company' => 'Beaverton Makers Hub', 'city' => 'Beaverton', 'state' => 'OR', 'zip' => '97005', 'address' => '12725 SW Millikan Way'],
            ['name' => 'Chris Doyle', 'email' => 'chris.doyle@example.com', 'phone' => '(503) 555-2288', 'company' => null, 'city' => 'Lake Oswego', 'state' => 'OR', 'zip' => '97034', 'address' => '380 A Ave'],
            ['name' => 'Priya Nair', 'email' => 'priya@greshamecom.example', 'phone' => '(503) 555-2277', 'company' => 'Gresham Ecom Closet', 'city' => 'Gresham', 'state' => 'OR', 'zip' => '97030', 'address' => '1333 NW Eastman Pkwy'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Crate set — Hawthorne gallery show', 'service_type' => 'crate', 'status' => 'scheduled', 'sq_ft' => 6, 'quoted_amount' => 750],
            ['customer' => 1, 'title' => 'Weekly ship desk — PNW Gear', 'service_type' => 'ship', 'status' => 'in_progress', 'sq_ft' => 40, 'quoted_amount' => 240],
            ['customer' => 2, 'title' => 'Custom packs — Beaverton makers fair', 'service_type' => 'pack', 'status' => 'quoted', 'sq_ft' => 25, 'quoted_amount' => 1200],
            ['customer' => 3, 'title' => 'Freight drop — Doyle kiln part', 'service_type' => 'freight', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 55, 'final_amount' => 55],
            ['customer' => 4, 'title' => 'Return relabel — Gresham Ecom', 'service_type' => 'returns', 'status' => 'invoiced', 'sq_ft' => 30, 'quoted_amount' => 420, 'final_amount' => 420],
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
                    'notes' => 'Seeded demo job for Cratewise ERP.',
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
            ['title' => 'Crate measure — Hawthorne Arts'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Freight dock window — Doyle'],
            [
                'customer_id' => $customers[3]->id,
                'project_id' => $projectModels[3]->id,
                'type' => 'site',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[3]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Custom Foam Beats Newspaper',
                'excerpt' => 'Voids shift in transit.',
                'cover' => 'https://images.unsplash.com/photo-1605745341112-85968b19335b?auto=format&fit=crop&w=1200&q=80',
                'body' => "Cratewise lists foam and void fill on every pack job so fragile claims have a materials trail.",
            ],
            [
                'title' => 'Multi-Carrier Without Tab Chaos',
                'excerpt' => 'Rate shop belongs on the job card.',
                'cover' => 'https://images.unsplash.com/photo-1553413077-190dd305871c?auto=format&fit=crop&w=1200&q=80',
                'body' => "We store carrier, service, and tracking together before the label prints.",
            ],
            [
                'title' => 'Crates for West Coast Galleries',
                'excerpt' => 'Art needs wood, not hope.',
                'cover' => 'https://images.unsplash.com/photo-1566576912321-d58ddd7a6088?auto=format&fit=crop&w=1200&q=80',
                'body' => "ISPM notes and dimensions live on crate builds for domestic and export moves.",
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
            ['category' => 'issues', 'title' => 'Supply shelf out of 12x12x12 boxes', 'body' => "1. Mark SKU low.
2. Offer next size up.
3. Reorder case.
4. Note on pack job."],
            ['category' => 'issues', 'title' => 'Tracking not on completed ship job', 'body' => "Re-pull label from carrier portal, paste tracking, notify customer from invoice."],
            ['category' => 'guides', 'title' => 'Bringing fragile goods to Cratewise', 'body' => "1. Share dimensions and photos.
2. Note insurance needs.
3. Choose carrier preference.
4. Book crate measure if oversized."],
            ['category' => 'guides', 'title' => 'From counter drop to tracking', 'body' => "Measure.
Materials.
Carrier quote.
Label.
Scan out.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create a pack job.
3. Schedule crate builds.
4. Track supply inventory.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: jobs, inventory, invoices, scheduling.
Staff: counter notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Tape case inventory shows zero', 'body' => "Return cases on completed packs if unused. Adjust after receiving. Check open jobs holding stock."],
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

        $this->call(BusinessOpsSeeder::class);
    }
}
