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
                'phone' => '(231) 555-0156',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@ambergrovehoney.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(231) 555-0156',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'warehouse@ambergrovehoney.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(231) 555-0156',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Ambergrove Honey Co',
            'company_phone' => '(231) 555-0156',
            'company_email' => 'hello@ambergrovehoney.example',
            'whatsapp' => '12315550156',
            'service_area' => 'Traverse City, Leelanau, Antrim & Northwest Michigan wholesale routes',
            'tax_rate' => '6.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Wildflower Honey 12oz', 'sku' => 'HN-WF-12', 'category' => 'product', 'unit_cost' => 3.2, 'unit_price' => 9.5, 'stock_qty' => 240],
            ['name' => 'Basswood Honey 12oz', 'sku' => 'HN-BW-12', 'category' => 'product', 'unit_cost' => 3.5, 'unit_price' => 11.0, 'stock_qty' => 160],
            ['name' => 'Wholesale Case 12oz (12)', 'sku' => 'HN-CASE-12', 'category' => 'product', 'unit_cost' => 36, 'unit_price' => 84, 'stock_qty' => 80],
            ['name' => 'Gift Trio Pack', 'sku' => 'HN-GIFT-3', 'category' => 'product', 'unit_cost' => 9, 'unit_price' => 28, 'stock_qty' => 50],
            ['name' => 'Glass Jar Lot (case)', 'sku' => 'SUP-JAR', 'category' => 'supplies', 'unit_cost' => 8, 'unit_price' => 0, 'stock_qty' => 120],
            ['name' => 'Label Roll', 'sku' => 'SUP-LBL', 'category' => 'supplies', 'unit_cost' => 12, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Extraction Day Labor', 'sku' => 'SVC-EXT', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 420, 'stock_qty' => 999],
            ['name' => 'Wholesale Delivery Stop', 'sku' => 'SVC-DEL', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 65, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Harper Quinn', 'email' => 'harper@example.com', 'phone' => '(231) 555-3301', 'company' => null, 'city' => 'Traverse City', 'state' => 'MI', 'zip' => '49684', 'address' => '200 E Front St'],
            ['name' => 'Miles Orth', 'email' => 'miles@greatlakesgrocers.com', 'phone' => '(231) 555-3310', 'company' => 'Great Lakes Grocers', 'city' => 'Traverse City', 'state' => 'MI', 'zip' => '49686', 'address' => '900 Munson Ave'],
            ['name' => 'Ivy Dane', 'email' => 'ops@leelanaumarkets.com', 'phone' => '(231) 555-3399', 'company' => 'Leelanau Markets', 'city' => 'Suttons Bay', 'state' => 'MI', 'zip' => '49682', 'address' => '111 St Joseph St'],
            ['name' => 'Cole Byrne', 'email' => 'cole.byrne@example.com', 'phone' => '(231) 555-3188', 'company' => null, 'city' => 'Elk Rapids', 'state' => 'MI', 'zip' => '49629', 'address' => '120 River St'],
            ['name' => 'Jade Moss', 'email' => 'jade@cherrycoastcafe.com', 'phone' => '(231) 555-3177', 'company' => 'Cherry Coast Cafe', 'city' => 'Traverse City', 'state' => 'MI', 'zip' => '49684', 'address' => '50 Cass St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Basswood bottling lot — August', 'service_type' => 'bottle', 'status' => 'scheduled', 'sq_ft' => 40, 'quoted_amount' => 3360],
            ['customer' => 1, 'title' => 'Wholesale fulfillment — Great Lakes', 'service_type' => 'wholesale', 'status' => 'in_progress', 'sq_ft' => 24, 'quoted_amount' => 2016],
            ['customer' => 2, 'title' => 'Farm-stand restock week', 'service_type' => 'retail', 'status' => 'quoted', 'sq_ft' => 10, 'quoted_amount' => 420],
            ['customer' => 3, 'title' => 'Gift packs — tourism order', 'service_type' => 'gift', 'status' => 'completed', 'sq_ft' => 15, 'quoted_amount' => 420, 'final_amount' => 410],
            ['customer' => 4, 'title' => 'Extraction run — wildflower', 'service_type' => 'extract', 'status' => 'invoiced', 'sq_ft' => 0, 'quoted_amount' => 980, 'final_amount' => 960],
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
                    'notes' => 'Seeded demo job for Ambergrove ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (6.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+6.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+6.00/100), 2) : 0,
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
            ['title' => 'Bottling day — basswood lot'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'bottle',
                'starts_at' => now()->addDays(1)->setTime(8, 0),
                'ends_at' => now()->addDays(1)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Delivery — Great Lakes Grocers'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'delivery',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Reading Moisture Before You Bottle',
                'excerpt' => 'Lot quality starts before the lid goes on.',
                'cover' => 'https://images.unsplash.com/photo-1587049352846-4a7b5795f71a?auto=format&fit=crop&w=1200&q=80',
                'body' => "Ambergrove logs moisture on extraction days so wholesale jars ship with notes buyers can trust.",
            ],
            [
                'title' => 'Wholesale Case Counts That Match the Shelf',
                'excerpt' => 'ERP inventory prevents overselling popular varietals.',
                'cover' => 'https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=1200&q=80',
                'body' => "We pull cases from lot-tracked stock and schedule deliveries so grocers receive what the invoice lists.",
            ],
            [
                'title' => 'Farm-Stand Season in Traverse City',
                'excerpt' => 'Tasting notes sell — when stock is real.',
                'cover' => 'https://images.unsplash.com/photo-1488459716781-31db52582fe9?auto=format&fit=crop&w=1200&q=80',
                'body' => "Saturday stands run against the same inventory as wholesale so guests are not promised empty SKUs.",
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
            ['category' => 'issues', 'title' => 'Wholesale order short on basswood', 'body' => "1. Check lot holds.
2. Offer wildflower substitute if approved.
3. Reschedule delivery.
4. Update inventory after count."],
            ['category' => 'issues', 'title' => 'Label roll finishes mid-bottling', 'body' => "Pause the lot, pull reserve labels, adjust inventory, and note the lot code on the project."],
            ['category' => 'guides', 'title' => 'Retailer receiving checklist', 'body' => "1. Verify case counts.
2. Match lot codes to invoice.
3. Store jars cool and dry.
4. Report damage same day."],
            ['category' => 'guides', 'title' => 'From extraction to wholesale delivery', 'body' => "Extract.
Moisture check.
Bottle.
Label.
Fulfill.
Deliver."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add buyers.
2. Create a bottling/fulfillment job.
3. Schedule deliveries.
4. Track jars and labels.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: orders, inventory, invoices, scheduling.
Staff: warehouse and delivery records."],
            ['category' => 'troubleshoot', 'title' => 'Jar stock zero but warehouse has glass', 'body' => "Adjust stock after physical count. Return unused cases from open jobs. Re-link SKUs to bottling lots."],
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
