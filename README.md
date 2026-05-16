# Indonesia Koi Show — Event Organizer Platform

Aplikasi Event Organizer untuk koi show (atau event-show lain):
**Laravel 11 · Livewire 3 · Tailwind · MySQL · Redis · Docker**.

Fitur utama:
- Multi-event management (event, kategori, jadwal, sponsor, rules)
- Contestant & registrasi multi-ikan
- Penjurian + scoring weighted + auto ranking
- Live leaderboard (Livewire poll)
- Liga & poin musim
- Payment (Midtrans + manual transfer + QRIS)
- QR check-in
- Role-based access (Spatie Permission)
- API REST v1 (Sanctum) untuk mobile

---

## 1. Quickstart

```bash
git clone <repo> koi-show && cd koi-show

cp .env.example .env
cp src/.env.example src/.env

docker compose up -d --build

# Install deps + bootstrap aplikasi
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --seed
docker compose exec app php artisan storage:link

# Frontend assets
docker compose exec app npm install
docker compose exec app npm run build
```

App: http://localhost:8080
MailHog: http://localhost:8025

### Akun demo (after seed)

| Role        | Email                    | Password |
|-------------|--------------------------|----------|
| Super Admin | admin@koishow.local      | password |
| EO Admin    | eo@koishow.local         | password |
| Judge       | judge@koishow.local      | password |
| Participant | peserta@koishow.local    | password |

## 2. Layanan Docker

| Service   | Port | Keterangan                          |
|-----------|------|-------------------------------------|
| nginx     | 8080 | Reverse proxy ke PHP-FPM            |
| app       | -    | Laravel app (PHP-FPM 8.3)           |
| queue     | -    | `php artisan queue:work`            |
| scheduler | -    | Loop `php artisan schedule:run`     |
| db        | 3306 | MySQL 8                             |
| redis     | 6379 | Cache + queue + session             |
| mailhog   | 8025 | Tangkap email saat development      |

Makefile helpers:

```bash
make up        # start
make sh        # masuk container app
make fresh     # migrate:fresh --seed
make logs      # tail nginx/app
make test      # phpunit
```

## 3. Arsitektur Aplikasi

```
Controller  →  Service  →  Repository  →  Model
                  ↓
             Action / DTO
```

```
app/
├── Actions/        # use cases atomic
├── DTOs/           # data transfer objects
├── Enums/          # status & role enums
├── Http/
│   ├── Controllers/{Api/V1,Web}
│   ├── Requests/   # form requests
│   └── Resources/  # API resources
├── Livewire/       # komponen reaktif (leaderboard, dsb)
├── Models/         # Eloquent
├── Policies/       # authorization
├── Providers/      # bind service & repository
├── Repositories/   # data access
└── Services/       # business logic per-domain
    ├── Payment/    # MidtransGateway, PaymentService
    ├── Notification/
    ├── Registration/
    ├── Scoring/
    └── League/
```

## 4. Routing

### Web
- `/`, `/events`, `/events/{slug}`, `/events/{slug}/leaderboard`
- Auth: `/login`, `/register`, `/logout`
- Participant: `/dashboard`, `/contestants`, `/registrations`, `/invoices/{invoice}`
- Judge (`role:judge|super-admin`): `/judge/events`, `/judge/events/{event}/score`
- Admin (`role:super-admin|eo-admin`): `/admin/events`, `/admin/registrations`
- QR: `/checkin/qr/{item}`, `/checkin`

### API v1
- `POST /api/v1/auth/{register,login}`, `GET /api/v1/auth/me`
- `GET /api/v1/events`, `GET /api/v1/events/{slug}`, `GET /api/v1/events/{slug}/rankings`
- `GET/POST /api/v1/contestants`, `GET/POST /api/v1/registrations`
- `POST /api/v1/events/{event}/scores` (judge only)
- `POST /api/v1/webhooks/midtrans`

## 5. Roadmap

**Phase 1 — MVP**
- [x] Auth + role
- [x] Event + kategori + sponsor
- [x] Contestant + registrasi multi-ikan
- [x] Payment (Midtrans) + invoice
- [x] QR check-in

**Phase 2 — Scoring**
- [x] Judge panel + weighted scoring
- [x] Live leaderboard (Livewire + Reverb WebSocket)
- [x] WebSocket realtime via Laravel Reverb
- [x] Auto award (Grand Champion, Reserve, Best in Size, Best Pattern/Color/Body)

**Phase 3 — League & Tenant**
- [x] Season + point accumulation
- [x] Multi-EO (`organizations` + pivot + global scope)
- [x] National & club ranking dashboard (`/leagues` + admin panel)

**Phase 4 — Output & Ops**
- [x] PDF invoice + entry ticket (dompdf) dengan QR check-in
- [x] CI (PHPUnit + Pint + frontend build) di GitHub Actions
- [x] Build & push container image ke GHCR
- [x] Deploy SSH otomatis ke production
- [x] Production Dockerfile multi-stage (composer + node + php-fpm + opcache JIT)
- [x] Analytics dashboard (Grafana + Prometheus + exporters)
- [x] AI photo analytics (Anthropic Vision provider, pluggable)
- [ ] Mobile app (Flutter) via API v1

## Multi-tenant (Phase 3)

Setiap EO punya satu `organization`. Resolusi tenant otomatis di
[ResolveOrganization](src/app/Http/Middleware/ResolveOrganization.php) berdasarkan
prioritas: subdomain → `X-Organization` header → pilihan session → satu-satunya
membership user. Model yang tagged `BelongsToOrganization` (events, venues, leagues,
judges, albums) otomatis ter-scope via [OrganizationScope](src/app/Scopes/OrganizationScope.php) — Anda
tidak perlu menulis `where('organization_id', ...)` di query.

## Live scoring (Phase 2)

`ScoringService::recordScore()` dan `rebuildRankings()` memicu broadcast event:

- `ScoreRecorded` → channel `event.{id}.scoring`
- `RankingsRebuilt` → channel `event.{id}.leaderboard`

Leaderboard publik dan panel juri mendengarkan event di atas via Laravel Echo + Reverb
(container `reverb`, port `8081` di dev). Tidak ada polling.

## Auto-award

Diatur di [config/koi.php](src/config/koi.php). Default sudah memberi:

- **Grand Champion** + **Reserve Grand Champion** lintas event
- **Champion · {Kategori}** untuk juara 1 setiap kategori
- **Best in {Size}** per kelas size
- **Best Body / Color / Pattern / Elegance** dari score category code

Tambahkan rule baru lewat config `koi.scoring.awards`, tanpa edit kode.

## PDF & Tiket

| Route                                | Output                          |
|--------------------------------------|---------------------------------|
| `GET /invoices/{invoice}/pdf`        | Invoice PDF lengkap + payment   |
| `GET /tickets/{registration_item}/pdf` | Entry card A5 + QR check-in     |

QR check-in scan-able via `/checkin?payload=...` (Camera scanner di UI panitia).

## League / National Ranking

Liga punya banyak `seasons`; setiap season berisi satu atau lebih event
(via pivot `league_events` dengan `weight`). [LeagueService](src/app/Services/League/LeagueService.php)
mengubah final ranking event menjadi poin musim, lalu agregat menjadi
`league_rankings`. Publik bisa melihat klasemen di:

- `/leagues` — daftar liga (filter scope: national / regional / club)
- `/leagues/{league}?season={id}` — klasemen + top event kontributor

Admin EO mengelola lewat `/admin/leagues` (CRUD liga + season + attach event +
tombol **Hitung ulang poin** untuk sinkron dari ranking event terbaru).

## Observability (Prometheus + Grafana)

App expose endpoint `/metrics` (text/plain v0.0.4). Set `METRICS_TOKEN` di
`.env` untuk gate via bearer token / `?token=`.

| Service              | Port | Default          |
|----------------------|------|------------------|
| Grafana              | 3000 | admin / admin    |
| Prometheus           | 9090 | -                |
| MySQL exporter       | 9104 | -                |
| Redis exporter       | 9121 | -                |
| Node exporter        | 9100 | -                |

Datasource dan dashboard "Koi Show — Overview" auto-provisioned dari
[docker/grafana/](docker/grafana/). Custom Laravel metrics yang sudah ada:

- `koi_users_total`, `koi_events_total{status}`, `koi_registrations_total{status}`
- `koi_invoices_total`, `koi_invoices_paid_total`, `koi_invoices_paid_amount_idr`
- `koi_payments_today_total`, `koi_payments_today_amount_idr`
- `koi_scores_recent_total` (1-hour rolling)
- `koi_db_up` (health probe)

## AI Photo Analytics

Saat foto kontestan di-upload, [AnalyzeContestantPhoto](src/app/Jobs/AnalyzeContestantPhoto.php)
otomatis di-dispatch ke queue. Hasilnya di-merge ke `contestants.meta.ai_analysis`
dan tampil di halaman detail kontestan (estimasi skor body/color/pattern/elegance,
breed, pattern, dominant colors, notes).

Provider tergabung lewat interface [PhotoAnalyzerInterface](src/app/Services/Contracts/PhotoAnalyzerInterface.php):

| `KOI_AI_PROVIDER` | Implementasi                                                      |
|-------------------|-------------------------------------------------------------------|
| `null` (default)  | [NullPhotoAnalyzer](src/app/Services/Vision/NullPhotoAnalyzer.php) — no-op |
| `anthropic`       | [AnthropicPhotoAnalyzer](src/app/Services/Vision/AnthropicPhotoAnalyzer.php) (Claude Vision) |

Tambah provider lain (OpenAI, Gemini, model lokal) cukup dengan implement
interface dan tambahkan branch di [VisionServiceProvider](src/app/Providers/VisionServiceProvider.php).

## CI/CD

| Workflow                | Trigger                  | Output                          |
|-------------------------|--------------------------|---------------------------------|
| `.github/workflows/ci.yml`         | push/PR                  | PHPUnit + Pint + Vite build     |
| `.github/workflows/build-image.yml`| push main / tag          | Multi-stage image → GHCR        |
| `.github/workflows/deploy.yml`     | after build success / manual | SSH ke VPS → `docker compose up -d` + migrate |

Secrets yang harus disiapkan di repo:
- `DEPLOY_HOST`, `DEPLOY_USER`, `DEPLOY_PATH`, `DEPLOY_SSH_KEY`, `DEPLOY_PORT`
- `GHCR_TOKEN` (read:packages PAT)

## Production deploy

```bash
# di server
git clone <repo> /opt/koi-show && cd /opt/koi-show
cp .env.example .env && vi .env
cp src/.env.example src/.env && vi src/.env       # isi DB, MIDTRANS, REVERB
# Letakkan TLS cert di docker/nginx/certs/{fullchain,privkey}.pem

docker login ghcr.io
docker compose -f docker-compose.production.yml pull
docker compose -f docker-compose.production.yml up -d
docker compose -f docker-compose.production.yml exec app php artisan migrate --force
```

## 6. Environment yang penting

| Key                   | Default                  |
|-----------------------|--------------------------|
| `APP_TIMEZONE`        | Asia/Jakarta             |
| `DB_HOST`             | db                       |
| `REDIS_HOST`          | redis                    |
| `QUEUE_CONNECTION`    | redis                    |
| `CACHE_STORE`         | redis                    |
| `MIDTRANS_SERVER_KEY` | (isi sebelum production) |
| `XENDIT_API_KEY`      | (opsional)               |
| `WA_GATEWAY_URL`      | (opsional)               |
| `METRICS_TOKEN`       | Bearer token utk /metrics — kosongkan utk private network |
| `KOI_AI_PROVIDER`     | `null` / `anthropic`     |
| `KOI_AI_API_KEY`      | Required jika provider `anthropic` |
| `KOI_AI_AUTO_ANALYZE` | `true` — analisis foto otomatis saat upload |
| `GRAFANA_ADMIN_PASSWORD` | `admin` (ganti di production) |

## 7. Testing

```bash
make test
# or
docker compose exec app php artisan test
```

PHPUnit menggunakan SQLite in-memory by default.

---

> Boilerplate ini dirancang siap dikembangkan ke skala nasional: queue, scheduler, dan
> service layer sudah dipisah agar mudah dipindah ke Kubernetes / microservice ketika
> kebutuhan tumbuh.
