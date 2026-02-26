# SMS Gateway API

Turli loyihalar uchun yagona nuqta orqali SMS yuborish xizmati. Har bir loyiha o'ziga mos SMS provayderdan foydalanadi va barcha SMS yuborishlar shu gateway orqali amalga oshiriladi.

## Texnologiyalar

- PHP 8.2+
- Laravel 12
- MySQL / PostgreSQL
- Laravel Queue

## O'rnatish

**1. Repozitoriyani klonlash**

```bash
git clone https://github.com/username/sms-gateway.git
cd sms-gateway
```

**2. Bog'liqliklarni o'rnatish**

```bash
composer install
```

**3. `.env` faylni sozlash**

```bash
cp .env.example .env
php artisan key:generate
```

`.env` faylda database sozlamalarini kiriting (`.env.example` allaqachon MySQL uchun sozlangan):

```env
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sms_gateway
DB_USERNAME=root
DB_PASSWORD=your_password
```

**4. Ma'lumotlar bazasini yaratish va migrationlarni ishga tushirish**

```bash
php artisan migrate
```

**5. Serverni ishga tushirish**

```bash
php artisan serve
```

**6. Queue worker ni ishga tushirish** (alohida terminalda)

```bash
php artisan queue:work
```

---

## API Endpointlar

### Loyihalar

| Method | URL | Tavsif |
|--------|-----|--------|
| GET | `/api/projects` | Barcha loyihalar |
| POST | `/api/projects` | Yangi loyiha yaratish |
| GET | `/api/projects/{id}` | Bitta loyiha |
| PUT | `/api/projects/{id}` | Loyihani tahrirlash |
| DELETE | `/api/projects/{id}` | Loyihani o'chirish |

### SMS

| Method | URL | Tavsif |
|--------|-----|--------|
| POST | `/api/sms/send` | SMS yuborish |
| GET | `/api/sms/history` | SMS tarixi |

---

## Foydalanish

### Loyiha yaratish

```http
POST /api/projects
Content-Type: application/json

{
    "name": "E-commerce",
    "description": "Online do'kon uchun",
    "provider": "eskiz"
}
```

Javob:

```json
{
    "id": 1,
    "name": "E-commerce",
    "api_key": "uuid-generatsiya-qilinadi",
    "provider": "eskiz",
    "is_active": true
}
```

### SMS yuborish

```http
POST /api/sms/send
Content-Type: application/json

{
    "api_key": "loyiha-api-key",
    "phones": ["+998901234567", "+998901234568"],
    "message": "Xabar matni"
}
```

Javob:

```json
{
    "message": "SMS queued successfully",
    "results": [
        { "phone": "+998901234567", "status": "pending" },
        { "phone": "+998901234568", "status": "pending" }
    ]
}
```

### SMS tarixi

```http
GET /api/sms/history
X-API-KEY: loyiha-api-key
```

Yoki query param orqali:

```http
GET /api/sms/history?api_key=loyiha-api-key
```

Filter parametrlari (ixtiyoriy):

| Parametr | Misol | Tavsif |
|----------|-------|--------|
| `status` | `sent` | pending, sent, delivered, failed |
| `phone` | `+998901234567` | Telefon raqam bo'yicha |
| `from` | `2026-01-01` | Boshlanish sanasi |
| `to` | `2026-12-31` | Tugash sanasi |

---

## SMS Provayderlar

Qo'llab-quvvatlanadigan provayderlar:

| Provayder | `provider` qiymati |
|-----------|--------------------|
| Eskiz.uz | `eskiz` |
| Playmobile | `playmobile` |

Yangi provayder qo'shish uchun `App\Services\Contracts\SmsProviderInterface` ni implement qiluvchi yangi klass yarating va `SmsService::resolveProvider()` metodiga qo'shing.

---

## Telefon raqam formati

Faqat O'zbekiston raqamlari qabul qilinadi: `+998XXXXXXXXX`
