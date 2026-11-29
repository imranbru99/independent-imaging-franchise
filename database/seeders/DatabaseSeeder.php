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
                'phone' => '(704) 555-1044',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@lumenridgeimaging.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(704) 555-1044',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'centers@lumenridgeimaging.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(704) 555-1044',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Lumenridge Imaging',
            'company_phone' => '(704) 555-1044',
            'company_email' => 'hello@lumenridgeimaging.example',
            'whatsapp' => '17045551044',
            'service_area' => 'Charlotte, Concord, Gastonia, Rock Hill & metro Carolina referrals',
            'tax_rate' => '7.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'MRI Exam Slot', 'sku' => 'LR-MRI', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 890, 'stock_qty' => 999],
            ['name' => 'CT Exam Slot', 'sku' => 'LR-CT', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 620, 'stock_qty' => 999],
            ['name' => 'Ultrasound Exam', 'sku' => 'LR-US', 'category' => 'service', 'unit_cost' => 30, 'unit_price' => 280, 'stock_qty' => 999],
            ['name' => 'Digital X-ray', 'sku' => 'LR-XR', 'category' => 'service', 'unit_cost' => 15, 'unit_price' => 120, 'stock_qty' => 999],
            ['name' => 'Interventional Lite', 'sku' => 'LR-INT', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 1450, 'stock_qty' => 999],
            ['name' => 'Referrer Portal Setup', 'sku' => 'LR-RPS', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 480, 'stock_qty' => 999],
            ['name' => 'Contrast Kit', 'sku' => 'LR-CK', 'category' => 'supplies', 'unit_cost' => 35, 'unit_price' => 0, 'stock_qty' => 70],
            ['name' => 'Patient Prep Print Pack', 'sku' => 'LR-PPP', 'category' => 'supplies', 'unit_cost' => 3, 'unit_price' => 0, 'stock_qty' => 200],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Dr. Ellen Cho', 'email' => 'ellen@piedmontortho.example', 'phone' => '(704) 555-5401', 'company' => 'Piedmont Ortho', 'city' => 'Charlotte', 'state' => 'NC', 'zip' => '28202', 'address' => '301 S Tryon St'],
            ['name' => 'Marcus Webb', 'email' => 'marcus@example.com', 'phone' => '(704) 555-5410', 'company' => null, 'city' => 'Concord', 'state' => 'NC', 'zip' => '28025', 'address' => '920 Church St N'],
            ['name' => 'Clinic Liaison Desk', 'email' => 'ops@gastoniapc.example', 'phone' => '(704) 555-5499', 'company' => 'Gastonia Primary Care', 'city' => 'Gastonia', 'state' => 'NC', 'zip' => '28052', 'address' => '2525 Court Dr'],
            ['name' => 'Sara Ruiz', 'email' => 'sara.ruiz@example.com', 'phone' => '(803) 555-5488', 'company' => null, 'city' => 'Rock Hill', 'state' => 'SC', 'zip' => '29730', 'address' => '200 E Main St'],
            ['name' => 'Noah Patel', 'email' => 'noah@queenhealth.example', 'phone' => '(704) 555-5477', 'company' => 'Queen City Health', 'city' => 'Charlotte', 'state' => 'NC', 'zip' => '28204', 'address' => '1237 Harding Pl'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'MRI — Piedmont Ortho referral', 'service_type' => 'mri', 'status' => 'scheduled', 'sq_ft' => 45, 'quoted_amount' => 890],
            ['customer' => 1, 'title' => 'CT — Webb', 'service_type' => 'ct', 'status' => 'in_progress', 'sq_ft' => 25, 'quoted_amount' => 620],
            ['customer' => 2, 'title' => 'Portal setup — Gastonia PC', 'service_type' => 'referral', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 480],
            ['customer' => 3, 'title' => 'Ultrasound — Ruiz', 'service_type' => 'ultrasound', 'status' => 'completed', 'sq_ft' => 30, 'quoted_amount' => 280, 'final_amount' => 280],
            ['customer' => 4, 'title' => 'X-ray batch — Queen City', 'service_type' => 'xray', 'status' => 'invoiced', 'sq_ft' => 12, 'quoted_amount' => 1440, 'final_amount' => 1440],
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
                    'notes' => 'Seeded demo job for Lumenridge ERP.',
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
            ['title' => 'MRI slot — Piedmont Ortho'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(8, 0),
                'ends_at' => now()->addDays(1)->setTime(9, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'CT prep — Webb'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(2)->setTime(10, 0),
                'ends_at' => now()->addDays(2)->setTime(11, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Exam Status Belongs on One Board',
                'excerpt' => 'Referrers hate mystery turnaround.',
                'cover' => 'https://images.unsplash.com/photo-1582719471384-894fbb16e074?auto=format&fit=crop&w=1200&q=80',
                'body' => "Lumenridge stores modality, prior-auth, and report flags on the same exam so the desk answers with facts.",
            ],
            [
                'title' => 'Contrast Kits Without Lost Stock',
                'excerpt' => 'Untracked kits cancel scans mid-day.',
                'cover' => 'https://images.unsplash.com/photo-1666214282256-6d7a8ddcf17d?auto=format&fit=crop&w=1200&q=80',
                'body' => "We attach contrast SKUs to the exam so inventory and slots move together.",
            ],
            [
                'title' => 'Franchise Centers With Shared Ops',
                'excerpt' => 'A siloed center invents its own spreadsheet.',
                'cover' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1f?auto=format&fit=crop&w=1200&q=80',
                'body' => "Franchise jobs share inventory and report TAT across sites.",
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
            ['category' => 'issues', 'title' => 'Patient anxious about MRI claustrophobia', 'body' => "1. Note preference on file.
2. Offer open-bore option if available.
3. Confirm escort.
4. Adjust slot length."],
            ['category' => 'issues', 'title' => 'Contrast kit stock shows zero', 'body' => "Check open exams holding kits. Release completed scans. Reconcile after count."],
            ['category' => 'guides', 'title' => 'First MRI checklist', 'body' => "1. Referral order.
2. Implant questionnaire.
3. Arrive early.
4. Remove metal."],
            ['category' => 'guides', 'title' => 'From order to report', 'body' => "Order.
Prior auth.
Schedule.
Scan.
Read.
Report.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add patients/referrers.
2. Create exam jobs.
3. Schedule modalities.
4. Track contrast kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: exams, inventory, invoices, scheduling.
Staff: center-facing status updates."],
            ['category' => 'troubleshoot', 'title' => 'Report TAT overdue on board', 'body' => "Check reader assignment. Escalate stat protocol. Update referrer portal."],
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
