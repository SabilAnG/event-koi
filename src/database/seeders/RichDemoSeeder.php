<?php

namespace Database\Seeders;

use App\Enums\EventStatus;
use App\Enums\InvoiceStatus;
use App\Enums\RegistrationStatus;
use App\Enums\RoleName;
use App\Enums\UserStatus;
use App\Models\BankAccount;
use App\Models\Contestant;
use App\Models\Event;
use App\Models\EventCategory;
use App\Models\EventSchedule;
use App\Models\Invoice;
use App\Models\Judge;
use App\Models\JudgeAssignment;
use App\Models\League;
use App\Models\LeagueSeason;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\Ranking;
use App\Models\Registration;
use App\Models\RegistrationItem;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class RichDemoSeeder extends Seeder
{
    public function run(): void
    {
        $venues = $this->seedVenues();
        $participants = $this->seedParticipants(15);
        $judges = $this->seedJudges(6);
        $contestants = $this->seedContestants($participants);

        [$pastEvents, $ongoingEvents, $upcomingEvents] = $this->seedEvents($venues, $judges);
        $allEvents = array_merge($pastEvents, $ongoingEvents, $upcomingEvents);

        $this->seedCategories($allEvents);
        $this->seedSchedules($allEvents);

        $this->seedRegistrations($pastEvents, $contestants, 'finished');
        $this->seedRegistrations($ongoingEvents, $contestants, 'ongoing');
        $this->seedRegistrations($upcomingEvents, $contestants, 'upcoming');

        $this->seedRankings($pastEvents);

        $this->seedLeagues($pastEvents);
    }

    private function seedVenues(): array
    {
        $rows = [
            ['name' => 'Bali International Convention Center', 'city' => 'Denpasar',  'province' => 'Bali',            'capacity' => 2000, 'address' => 'Jl. Pratama 17, Nusa Dua'],
            ['name' => 'JIExpo Kemayoran Hall A',              'city' => 'Jakarta',   'province' => 'DKI Jakarta',     'capacity' => 3000, 'address' => 'Jl. Benyamin Sueb, Kemayoran'],
            ['name' => 'Grand City Mall Surabaya',             'city' => 'Surabaya',  'province' => 'Jawa Timur',      'capacity' => 1500, 'address' => 'Jl. Walikota Mustajab 1'],
            ['name' => 'Kartika Plaza Bandung',                'city' => 'Bandung',   'province' => 'Jawa Barat',      'capacity' => 1200, 'address' => 'Jl. Asia Afrika 75'],
            ['name' => 'Sleman Convention Hall',               'city' => 'Yogyakarta','province' => 'DI Yogyakarta',   'capacity' => 1000, 'address' => 'Jl. Magelang KM 9'],
        ];
        $venues = [];
        foreach ($rows as $r) {
            $venues[] = Venue::firstOrCreate(
                ['slug' => Str::slug($r['name'])],
                $r + ['country' => 'Indonesia']
            );
        }
        return $venues;
    }

    private function seedParticipants(int $count): array
    {
        $names = [
            'Budi Santoso', 'Andi Wijaya', 'Citra Lestari', 'Dharma Putra', 'Eka Pratama',
            'Fajar Nugroho', 'Gita Sari', 'Hendra Kurniawan', 'Indra Permana', 'Joko Susilo',
            'Kartika Dewi', 'Lukman Hakim', 'Maya Anggraeni', 'Nanda Pratiwi', 'Oka Saputra',
            'Putri Maharani', 'Rangga Aditya', 'Sinta Wulandari', 'Tomi Hidayat', 'Umar Bakri',
        ];
        $users = [];
        for ($i = 0; $i < min($count, count($names)); $i++) {
            $user = User::firstOrCreate(
                ['email' => 'peserta'.($i+1).'@koishow.local'],
                [
                    'name'              => $names[$i],
                    'password'          => 'password',
                    'phone'             => '+62812' . str_pad((string)rand(10000000, 99999999), 8, '0', STR_PAD_LEFT),
                    'status'            => UserStatus::Active,
                    'email_verified_at' => now(),
                ]
            );
            $user->syncRoles([RoleName::Participant->value]);
            $users[] = $user;
        }
        return $users;
    }

    private function seedJudges(int $count): array
    {
        $names = ['Hiroshi Tanaka', 'Made Sukarna', 'Robert Hartono', 'Soichi Yamazaki', 'Wiranto Adisaputra', 'Bambang Setiawan'];
        $specs  = ['Kohaku Specialist', 'Sanke Expert', 'Showa & Utsuri', 'All Variety', 'Tategoi Specialist', 'Body & Conformation'];
        $judges = [];
        for ($i = 0; $i < min($count, count($names)); $i++) {
            $user = User::firstOrCreate(
                ['email' => 'juri'.($i+1).'@koishow.local'],
                ['name' => $names[$i], 'password' => 'password', 'status' => UserStatus::Active, 'email_verified_at' => now()]
            );
            $user->syncRoles([RoleName::Judge->value]);
            $judges[] = Judge::firstOrCreate(
                ['user_id' => $user->id],
                ['specialization' => $specs[$i], 'license_number' => 'JG-'.str_pad((string)($i+101), 3, '0', STR_PAD_LEFT), 'status' => 'active']
            );
        }
        return $judges;
    }

    private function seedContestants(array $users): array
    {
        $breeds = [
            'Kohaku'    => ['Tancho', 'Maruten', 'Standard'],
            'Sanke'     => ['Doitsu', 'Maruten', 'Standard'],
            'Showa'     => ['Kindai', 'Hi Showa', 'Boke Showa'],
            'Utsuri'    => ['Hi Utsuri', 'Ki Utsuri', 'Shiro Utsuri'],
            'Bekko'     => ['Aka Bekko', 'Shiro Bekko', 'Ki Bekko'],
            'Shusui'    => ['Hana Shusui', 'Hi Shusui'],
            'Ogon'      => ['Yamabuki', 'Platinum'],
            'Asagi'     => ['Hi Asagi', 'Mizu Asagi'],
            'Goshiki'   => ['Standard'],
            'Tancho'    => ['Tancho Kohaku', 'Tancho Sanke'],
        ];
        $bloodlines = ['Sakai', 'Dainichi', 'Marusei', 'Momotaro', 'Hosokai', 'Yagenji', 'Marudo', 'Marusaka'];
        $names = [
            'Ratu Merah', 'Mahkota', 'Si Cantik', 'Putri Salju', 'Bintang Timur',
            'Raja Koi', 'Si Kembang', 'Permata', 'Berlian', 'Mutiara',
            'Naga Emas', 'Cahaya Bulan', 'Anggun', 'Lentera', 'Pelangi',
            'Kemilau', 'Surya', 'Pelangi Senja', 'Bidadari', 'Si Gendut',
            'Sang Juara', 'Si Manis', 'Ningrat', 'Galaksi', 'Komet',
            'Ratu Hujan', 'Awan Putih', 'Mawar Merah', 'Senandung', 'Si Tampan',
        ];
        $contestants = [];
        $i = 0;
        foreach ($users as $user) {
            $perUser = rand(2, 4);
            for ($k = 0; $k < $perUser; $k++) {
                $breed = array_rand($breeds);
                $variety = $breeds[$breed][array_rand($breeds[$breed])];
                $size = rand(15, 65);
                $name = $names[$i % count($names)] . ($i >= count($names) ? ' '.($i - count($names) + 2) : '');
                $contestants[] = Contestant::firstOrCreate(
                    ['user_id' => $user->id, 'name' => $name],
                    [
                        'breed'      => $breed,
                        'variety'    => $variety,
                        'bloodline'  => $bloodlines[array_rand($bloodlines)],
                        'gender'     => ['male', 'female', 'unknown'][rand(0,2)],
                        'size_cm'    => $size,
                        'birth_date' => now()->subYears(rand(2, 6))->subMonths(rand(0,11)),
                        'description'=> "Koi {$breed} {$variety} berkualitas tategoi, dipelihara di kolam mud pond.",
                    ]
                );
                $i++;
            }
        }
        return $contestants;
    }

    private function seedEvents(array $venues, array $judges): array
    {
        $pastTitles = [
            'All Indonesia Koi Show 2025',
            'Bali Koi Show Championship 2025',
            'Jakarta Premium Koi Show 2026',
        ];
        $ongoingTitles = [
            'Surabaya Koi Festival 2026',
        ];
        $upcomingTitles = [
            'Bandung Koi Exhibition 2026',
            'Yogyakarta Annual Koi Show 2026',
            'All Indonesia Grand Champion 2026',
            'Bali International Koi Show 2026',
        ];

        $past = $ongoing = $upcoming = [];

        foreach ($pastTitles as $idx => $title) {
            $start = now()->subMonths(($idx+1) * 2)->setTime(9, 0);
            $event = Event::firstOrCreate(
                ['slug' => Str::slug($title)],
                [
                    'venue_id'           => $venues[array_rand($venues)]->id,
                    'created_by'         => User::role(RoleName::EoAdmin->value)->first()?->id ?? 1,
                    'title'              => $title,
                    'description'        => $this->lorem(),
                    'status'             => EventStatus::Finished,
                    'start_date'         => $start,
                    'end_date'           => $start->copy()->addDays(2),
                    'registration_open'  => $start->copy()->subMonth(),
                    'registration_close' => $start->copy()->subDays(7),
                    'max_contestants'    => 200,
                    'entry_fee'          => 250000,
                    'is_featured'        => $idx === 0,
                ]
            );
            $past[] = $event;
        }

        foreach ($ongoingTitles as $title) {
            $start = now()->subDay()->setTime(9, 0);
            $event = Event::firstOrCreate(
                ['slug' => Str::slug($title)],
                [
                    'venue_id'           => $venues[2]->id,
                    'created_by'         => 1,
                    'title'              => $title,
                    'description'        => $this->lorem(),
                    'status'             => EventStatus::Ongoing,
                    'start_date'         => $start,
                    'end_date'           => $start->copy()->addDays(2),
                    'registration_open'  => $start->copy()->subMonth(),
                    'registration_close' => $start->copy()->subDay(),
                    'max_contestants'    => 150,
                    'entry_fee'          => 300000,
                    'is_featured'        => true,
                ]
            );
            $ongoing[] = $event;
        }

        foreach ($upcomingTitles as $idx => $title) {
            $start = now()->addMonths($idx + 1)->setTime(9, 0);
            $event = Event::firstOrCreate(
                ['slug' => Str::slug($title)],
                [
                    'venue_id'           => $venues[($idx + 3) % count($venues)]->id,
                    'created_by'         => 1,
                    'title'              => $title,
                    'description'        => $this->lorem(),
                    'status'             => EventStatus::Published,
                    'start_date'         => $start,
                    'end_date'           => $start->copy()->addDays(2),
                    'registration_open'  => now()->subWeek(),
                    'registration_close' => $start->copy()->subDays(7),
                    'max_contestants'    => 200,
                    'entry_fee'          => $idx === count($upcomingTitles)-1 ? 500000 : 350000,
                    'is_featured'        => $idx <= 1,
                ]
            );
            $upcoming[] = $event;
        }

        // Assign judges to events
        foreach (array_merge($past, $ongoing, $upcoming) as $event) {
            foreach (array_slice($judges, 0, 3) as $idx => $judge) {
                JudgeAssignment::firstOrCreate([
                    'judge_id' => $judge->id,
                    'event_id' => $event->id,
                    'event_category_id' => null,
                ], ['role' => $idx === 0 ? 'head_judge' : 'judge']);
            }
        }

        return [$past, $ongoing, $upcoming];
    }

    private function seedCategories(array $events): void
    {
        $categories = [
            ['name' => 'Kohaku Size 2', 'code' => 'KH-S2', 'size_range' => '15–25 cm', 'fee' => 200000, 'quota' => 30],
            ['name' => 'Kohaku Size 3', 'code' => 'KH-S3', 'size_range' => '25–35 cm', 'fee' => 250000, 'quota' => 25],
            ['name' => 'Sanke Size 2',  'code' => 'SN-S2', 'size_range' => '15–25 cm', 'fee' => 200000, 'quota' => 25],
            ['name' => 'Sanke Size 3',  'code' => 'SN-S3', 'size_range' => '25–35 cm', 'fee' => 250000, 'quota' => 25],
            ['name' => 'Showa Size 3',  'code' => 'SH-S3', 'size_range' => '25–35 cm', 'fee' => 300000, 'quota' => 20],
            ['name' => 'Showa Size 4',  'code' => 'SH-S4', 'size_range' => '35–45 cm', 'fee' => 400000, 'quota' => 20],
            ['name' => 'Utsuri Size 3', 'code' => 'UT-S3', 'size_range' => '25–35 cm', 'fee' => 250000, 'quota' => 15],
            ['name' => 'Goshiki & Asagi', 'code' => 'GA',  'size_range' => '20–40 cm', 'fee' => 250000, 'quota' => 15],
        ];
        foreach ($events as $event) {
            foreach ($categories as $idx => $cat) {
                EventCategory::firstOrCreate(
                    ['event_id' => $event->id, 'code' => $cat['code']],
                    [
                        'event_id'    => $event->id,
                        'name'        => $cat['name'],
                        'description' => 'Koi varietas '.$cat['name'].' ukuran '.$cat['size_range'],
                        'size_range'  => $cat['size_range'],
                        'fee'         => $cat['fee'],
                        'quota'       => $cat['quota'],
                        'sort_order'  => $idx,
                    ]
                );
            }
        }
    }

    private function seedSchedules(array $events): void
    {
        $schedule = [
            ['offset_day' => 0, 'time' => '08:00', 'title' => 'Registrasi Ulang & Check-in Kontestan'],
            ['offset_day' => 0, 'time' => '10:00', 'title' => 'Pembukaan & Welcome Speech'],
            ['offset_day' => 0, 'time' => '13:00', 'title' => 'Penjurian Tahap 1 (Body & Conformation)'],
            ['offset_day' => 1, 'time' => '09:00', 'title' => 'Penjurian Tahap 2 (Color & Pattern)'],
            ['offset_day' => 1, 'time' => '14:00', 'title' => 'Penjurian Final Champion'],
            ['offset_day' => 2, 'time' => '13:00', 'title' => 'Pengumuman Pemenang & Penyerahan Hadiah'],
            ['offset_day' => 2, 'time' => '16:00', 'title' => 'Penutupan & Foto Bersama'],
        ];
        foreach ($events as $event) {
            if (! $event->start_date) continue;
            foreach ($schedule as $row) {
                $dt = $event->start_date->copy()->addDays($row['offset_day'])->setTimeFromTimeString($row['time']);
                EventSchedule::firstOrCreate(
                    ['event_id' => $event->id, 'title' => $row['title']],
                    ['starts_at' => $dt, 'ends_at' => $dt->copy()->addHours(2)]
                );
            }
        }
    }

    private function seedRegistrations(array $events, array $contestants, string $type): void
    {
        if (empty($events) || empty($contestants)) return;

        foreach ($events as $event) {
            $categories = $event->categories()->get();
            if ($categories->isEmpty()) continue;

            // Pick 12-25 contestants for each event
            $picks = collect($contestants)->shuffle()->take(rand(12, min(25, count($contestants))));

            $grouped = $picks->groupBy('user_id');

            foreach ($grouped as $userId => $userKois) {
                // Make sure not creating duplicate registration per user/event
                $reg = Registration::firstOrCreate(
                    ['user_id' => $userId, 'event_id' => $event->id],
                    [
                        'invoice_number' => 'REG-'.now()->format('Ymd').'-'.strtoupper(Str::random(6)),
                        'status'         => RegistrationStatus::Draft->value,
                        'payment_status' => 'unpaid',
                        'total_amount'   => 0,
                        'registered_at'  => $event->registration_open ?? now()->subDays(20),
                    ]
                );

                // Skip if it has items already
                if ($reg->items()->exists()) continue;

                $total = 0;
                foreach ($userKois as $koi) {
                    $cat = $categories->random();
                    RegistrationItem::create([
                        'registration_id'   => $reg->id,
                        'contestant_id'     => $koi->id,
                        'event_category_id' => $cat->id,
                        'fee'               => $cat->fee,
                    ]);
                    $total += (float) $cat->fee;
                }

                $reg->update(['total_amount' => $total]);

                // Status based on event type
                [$regStatus, $payStatus, $invStatus] = match ($type) {
                    'finished' => [RegistrationStatus::Approved->value, 'paid',    InvoiceStatus::Paid->value],
                    'ongoing'  => [RegistrationStatus::Approved->value, 'paid',    InvoiceStatus::Paid->value],
                    'upcoming' => $this->randomUpcomingStatus(),
                };

                $reg->update([
                    'status'         => $regStatus,
                    'payment_status' => $payStatus,
                    'approved_at'    => $regStatus === RegistrationStatus::Approved->value ? $event->registration_open : null,
                    'paid_amount'    => $payStatus === 'paid' ? $total : 0,
                ]);

                $dueDate = match ($type) {
                    'finished' => $event->registration_close ?? now()->subMonth(),
                    'ongoing'  => $event->registration_close ?? now()->subDay(),
                    'upcoming' => now()->addDay(),
                };

                $invoice = Invoice::firstOrCreate(
                    ['registration_id' => $reg->id],
                    [
                        'number'    => 'INV-'.now()->format('Ymd').'-'.strtoupper(Str::random(6)),
                        'user_id'   => $userId,
                        'subtotal'  => $total,
                        'total'     => $total,
                        'currency'  => 'IDR',
                        'status'    => $invStatus,
                        'due_date'  => $dueDate,
                        'paid_at'   => $payStatus === 'paid' ? $reg->approved_at : null,
                    ]
                );

                // Create payment record for paid invoices
                if ($payStatus === 'paid') {
                    $method = PaymentMethod::where('type', 'manual')->first()
                        ?? PaymentMethod::firstOrCreate(['code' => 'bank_transfer'], ['name' => 'Transfer Bank', 'provider' => 'manual', 'type' => 'manual', 'is_active' => true]);
                    $bank = BankAccount::active()->inRandomOrder()->first();
                    Payment::firstOrCreate(
                        ['invoice_id' => $invoice->id, 'status' => 'success'],
                        [
                            'payment_method_id' => $method->id,
                            'bank_account_id'   => $bank?->id,
                            'amount'            => $total,
                            'currency'          => 'IDR',
                            'reference'         => 'MT-'.strtoupper(Str::random(8)),
                            'paid_at'           => $invoice->paid_at,
                            'sender_name'       => User::find($userId)?->name,
                            'sender_bank'       => collect(['BCA','Mandiri','BNI','BRI'])->random(),
                            'transferred_at'    => $invoice->paid_at,
                            'verified_at'       => $invoice->paid_at,
                        ]
                    );
                }
            }
        }
    }

    private function randomUpcomingStatus(): array
    {
        $opts = [
            [RegistrationStatus::Approved->value, 'paid',    InvoiceStatus::Paid->value],
            [RegistrationStatus::Pending->value,  'unpaid',  InvoiceStatus::Unpaid->value],
            [RegistrationStatus::Pending->value,  'unpaid',  InvoiceStatus::Unpaid->value],
        ];
        return $opts[array_rand($opts)];
    }

    private function seedRankings(array $finishedEvents): void
    {
        foreach ($finishedEvents as $event) {
            $items = RegistrationItem::whereHas('registration', fn ($q) => $q->where('event_id', $event->id)->where('status', 'approved'))
                ->with('eventCategory')
                ->get()
                ->groupBy('event_category_id');

            foreach ($items as $catId => $catItems) {
                $sorted = $catItems->shuffle();
                foreach ($sorted as $idx => $item) {
                    $rank = $idx + 1;
                    $award = match ($rank) {
                        1 => 'Grand Champion',
                        2 => 'Runner Up',
                        3 => 'Best in Size',
                        default => $rank <= 5 ? 'Top 5' : null,
                    };
                    Ranking::firstOrCreate(
                        ['event_id' => $event->id, 'registration_item_id' => $item->id],
                        [
                            'event_category_id' => $catId,
                            'total_score'       => round(95 - ($idx * rand(2, 5)) + (rand(-10, 10) / 10), 2),
                            'rank'              => $rank,
                            'award'             => $award,
                        ]
                    );
                }
            }
        }
    }

    private function seedLeagues(array $pastEvents): void
    {
        $leagues = [
            ['name' => 'Liga Nasional Koi Indonesia 2026', 'scope' => 'national', 'description' => 'Liga utama yang menghimpun event-event premium di Indonesia.'],
            ['name' => 'Liga Regional Jawa 2026',          'scope' => 'regional', 'description' => 'Kompetisi koi tingkat regional Pulau Jawa.'],
            ['name' => 'Liga Klub Bali Koi Lovers',        'scope' => 'club',     'description' => 'Liga internal komunitas penggemar koi di Bali.'],
        ];
        foreach ($leagues as $row) {
            $league = League::firstOrCreate(
                ['slug' => Str::slug($row['name'])],
                $row + ['is_active' => true]
            );
            $season = LeagueSeason::firstOrCreate(
                ['league_id' => $league->id, 'name' => '2026'],
                ['starts_on' => now()->startOfYear(), 'ends_on' => now()->endOfYear(), 'status' => 'active']
            );
            foreach (array_slice($pastEvents, 0, 2) as $event) {
                if (Schema::hasTable('league_events')) {
                    DB::table('league_events')->updateOrInsert(
                        ['league_season_id' => $season->id, 'event_id' => $event->id],
                        ['weight' => 1.0, 'created_at' => now(), 'updated_at' => now()]
                    );
                }
            }
        }
    }

    private function lorem(): string
    {
        return "Event koi show prestisius yang menampilkan koi-koi terbaik dari seluruh penjuru Indonesia. Diikuti oleh peternak, kolektor, dan pecinta koi dari berbagai daerah, event ini menjadi ajang silaturahmi sekaligus kompetisi yang sehat. Dijuri oleh juri-juri berpengalaman bersertifikat internasional dengan standar penilaian ZNA.\n\nFasilitas yang disediakan: kolam transit ber-aerasi, tim handler profesional, ambulans medis koi, dan acara networking malam puncak. Peserta akan mendapatkan ID badge, sertifikat partisipasi, dan goodie bag eksklusif.";
    }
}
