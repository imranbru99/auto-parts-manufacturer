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
                'phone' => '(313) 555-0713',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@torquehaven.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(313) 555-0713',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'cells@torquehaven.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(313) 555-0713',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Torquehaven Precision',
            'company_phone' => '(313) 555-0713',
            'company_email' => 'hello@torquehaven.example',
            'whatsapp' => '13135550713',
            'service_area' => 'Detroit, Dearborn, Warren, Troy & Metro Detroit',
            'tax_rate' => '6.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'CNC Lot — Steel Bracket', 'sku' => 'AP-CNC', 'category' => 'product', 'unit_cost' => 8.5, 'unit_price' => 24, 'stock_qty' => 500],
            ['name' => 'PPAP Documentation Pack', 'sku' => 'AP-PPAP', 'category' => 'service', 'unit_cost' => 350, 'unit_price' => 980, 'stock_qty' => 999],
            ['name' => 'Heat Treat Routing', 'sku' => 'AP-HT', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Aftermarket Kit A', 'sku' => 'AP-KIT', 'category' => 'product', 'unit_cost' => 22, 'unit_price' => 68, 'stock_qty' => 120],
            ['name' => '4140 Bar Stock Credit', 'sku' => 'SUP-BAR', 'category' => 'supplies', 'unit_cost' => 65, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Carbide Insert Bundle', 'sku' => 'SUP-INS', 'category' => 'supplies', 'unit_cost' => 48, 'unit_price' => 0, 'stock_qty' => 55],
            ['name' => 'CMM Slot (hour)', 'sku' => 'EQ-CMM', 'category' => 'equipment', 'unit_cost' => 95, 'unit_price' => 145, 'stock_qty' => 6],
            ['name' => 'Rush Prototype Cell', 'sku' => 'AP-RUSH', 'category' => 'service', 'unit_cost' => 280, 'unit_price' => 720, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'James Okonkwo', 'email' => 'james@example.com', 'phone' => '(313) 555-8301', 'company' => null, 'city' => 'Detroit', 'state' => 'MI', 'zip' => '48216', 'address' => '2100 Bagley St'],
            ['name' => 'Rita Morales', 'email' => 'rita@motownfleet.example', 'phone' => '(313) 555-8310', 'company' => 'Motown Fleet Repair', 'city' => 'Dearborn', 'state' => 'MI', 'zip' => '48126', 'address' => '500 Schaefer Rd'],
            ['name' => 'Ben Kowalski', 'email' => 'ops@warrenauto.org', 'phone' => '(586) 555-8399', 'company' => 'Warren Auto Works', 'city' => 'Warren', 'state' => 'MI', 'zip' => '48089', 'address' => '12000 E 8 Mile'],
            ['name' => 'Nina Patel', 'email' => 'nina.patel@example.com', 'phone' => '(248) 555-8388', 'company' => null, 'city' => 'Troy', 'state' => 'MI', 'zip' => '48083', 'address' => '900 Big Beaver'],
            ['name' => 'Chris Delgado', 'email' => 'chris@tierthree.example', 'phone' => '(313) 555-8377', 'company' => 'Tier Three Stamping', 'city' => 'Detroit', 'state' => 'MI', 'zip' => '48201', 'address' => '1000 Woodward'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'CNC lot — Okonkwo brackets', 'service_type' => 'cnc', 'status' => 'scheduled', 'sq_ft' => 200, 'quoted_amount' => 4800],
            ['customer' => 1, 'title' => 'PPAP packet — Motown Fleet', 'service_type' => 'ppap', 'status' => 'in_progress', 'sq_ft' => 1, 'quoted_amount' => 980],
            ['customer' => 2, 'title' => 'Aftermarket kit — Warren Auto', 'service_type' => 'kit', 'status' => 'quoted', 'sq_ft' => 40, 'quoted_amount' => 2720],
            ['customer' => 3, 'title' => 'Heat treat — Patel pins', 'service_type' => 'heat', 'status' => 'completed', 'sq_ft' => 500, 'quoted_amount' => 47500, 'final_amount' => 47500],
            ['customer' => 4, 'title' => 'Rush prototype — Tier Three', 'service_type' => 'rush', 'status' => 'invoiced', 'sq_ft' => 6, 'quoted_amount' => 4320, 'final_amount' => 4320],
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
                    'notes' => 'Seeded demo job for Torquehaven ERP.',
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
            ['title' => 'Cell intake — James Okonkwo'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'intake',
                'starts_at' => now()->addDays(1)->setTime(7, 0),
                'ends_at' => now()->addDays(1)->setTime(8, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'PPAP review — Motown Fleet'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'review',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(14, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'PPAP Packets Belong With the Ship Ticket',
                'excerpt' => 'Certs without parts stall docks.',
                'cover' => 'https://images.unsplash.com/photo-1581094794329-c8112a89af12?auto=format&fit=crop&w=1200&q=80',
                'body' => "Torquehaven attaches CMM layouts and material certs to every release.",
            ],
            [
                'title' => 'Heat Treat Is a Lot Split, Not a Side Errand',
                'excerpt' => 'Hardness returns must reunite.',
                'cover' => 'https://images.unsplash.com/photo-1565043589221-1a6fd9ae45c7?auto=format&fit=crop&w=1200&q=80',
                'body' => "We track vendor routing and hardness notes before finish coats.",
            ],
            [
                'title' => 'Aftermarket Kits Need Hardware Lot Notes',
                'excerpt' => 'Mystery bolts fail installs.',
                'cover' => 'https://images.unsplash.com/photo-1504917595217-d4dc5ebe6122?auto=format&fit=crop&w=1200&q=80',
                'body' => "Kit picks log hardware lots into labeled bins for shops.",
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
            ['category' => 'issues', 'title' => 'Out-of-tolerance pins after heat treat', 'body' => "1. Quarantine lot.
2. Check hardness returns.
3. Re-CMM sample.
4. Adjust finish allowance."],
            ['category' => 'issues', 'title' => 'Missing material cert on dock', 'body' => "Hold the pallet, pull receiving records, and reissue cert before release."],
            ['category' => 'guides', 'title' => 'Prep a print for CNC quoting', 'body' => "1. Freeze revision.
2. Call out critical dims.
3. Share material callout.
4. Note annual volume."],
            ['category' => 'guides', 'title' => 'From work order to PPAP ship', 'body' => "WO.
Cut.
Machine.
Inspect.
Packet.
Ship.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create work orders.
3. Schedule CNC cells.
4. Track bar and inserts.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: work orders, inventory, invoices, scheduling.
Staff: cell updates and appointment status."],
            ['category' => 'troubleshoot', 'title' => 'Bar stock shows zero mid-lot', 'body' => "Check open WOs holding bars. Release unused stock. Reorder under min."],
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
