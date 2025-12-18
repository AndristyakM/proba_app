# Eseménykezelő Alkalmazás

Teljes full-stack eseménykezelő alkalmazás **Laravel 11** backend és **Vue 3** + **Inertia.js** frontend-del építve.

## 🎯 Funkciók

### ✅ Bejelentkezés / Regisztráció
- Laravel Breeze autentikáció
- Felhasználó regisztráció és bejelentkezés
- Email verifikáció lehetőség

### 📅 Kezdőlap - Események Listája
- **Nyilvános oldal** - belépés nélkül is megtekinthető
- Csak a jövőbeli eseményeket mutatja
- **Lapozás**: 6 esemény oldalanként
- Eseménykártyák megjelenítése:
  - Kép (placeholder, ha nincs kép)
  - Név
  - Leírás
  - Formázott dátum (pl. "2024.05.20. 18:00")
  - Szabad helyek száma vagy "BETELT"

### 🔧 Esemény CRUD (Csak bejelentkezett felhasználók)
- **Létrehozás (Create)**
  - Név (min. 5 karakter)
  - Dátum (kötelező, csak jövőbeli)
  - Leírás (max. 5000 karakter)
  - Limit (min. 1)
  - Kép feltöltés (opcionális, max. 3MB)

- **Szerkesztés (Edit)**
  - Csak a tulajdonos szerkesztheti
  - Kép cseréje lehetséges

- **Törlés (Delete)**
  - Soft delete implementáció
  - Csak a tulajdonos törölheti

- **Megtekintés (Show)**
  - Teljes esemény adatok
  - Jelentkezések listája (név, email, jelentkezés dátuma)

### 📝 Jelentkezés Eseményre
- Csak bejelentkezett felhasználók számára
- Egy felhasználó csak egyszer jelentkezhet ugyanarra az eseményre
- Betelt eseményre már nem lehet jelentkezni
- **Race condition kezelés** - DB transaction
- **Email notificationök**:
  - Jelentkezőnek: Megerősítő email
  - Szervezőnek: Új jelentkezésről értesítés

### 💾 Adatbázis
- SQLite (fejlesztéshez)
- Relációk: Event ↔ User (Many-to-Many via event_user tábla)

## 🚀 Telepítés és Indítás

### Előfeltételek
- PHP 8.2+
- Composer
- Node.js & npm

### Lépések

```bash
# 1. Projekt mappájába lépés
cd c:\Users\[user]\Desktop\proba_app

# 2. Adatbázis frissítése (migrációk)
php artisan migrate

# 3. Seed adatok betöltése (teszteléshez)
php artisan db:seed

# 4. Dev szerver indítása
php artisan serve

# 5. Másik terminálban: frontend dev szerver (opcionális, már van build)
npm run dev
```

A szerver a [http://localhost:8000](http://localhost:8000) címen elérhető.

## 📧 Email Konfigurálás

**Dev módban**: Az emailek a `storage/logs/` mappában kerülnek mentésre (LOG mailer).

**Éles módban**: Módosítsd az `.env` fájlt:
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_FROM_ADDRESS="hello@example.com"
```

## 🧪 Test Felhasználók

Seed adatok után automatikusan létrejönnek:

| Email | Jelszó |
|-------|--------|
| test@example.com | password |
| janos@example.com | password |
| mari@example.com | password |

## 📁 Projekt Struktúra

```
proba_app/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── EventController.php
│   │   │   └── EventRegistrationController.php
│   │   └── Middleware/
│   ├── Models/
│   │   ├── Event.php
│   │   └── User.php
│   ├── Policies/
│   │   └── EventPolicy.php
│   ├── Notifications/
│   │   ├── EventRegistrationConfirmation.php
│   │   └── NewRegistrationNotification.php
│   └── Providers/
│       └── AuthServiceProvider.php
├── routes/
│   └── web.php
├── resources/
│   └── js/
│       └── Pages/
│           └── Events/
│               ├── Index.vue
│               ├── Create.vue
│               ├── Edit.vue
│               └── Show.vue
├── database/
│   ├── migrations/
│   └── seeders/
│       └── DatabaseSeeder.php
└── .env
```

## 🔐 Biztonsági Funkciók

- ✅ CSRF védelmet
- ✅ Autorizáció (Policy)
- ✅ Race condition kezelés (DB transaction)
- ✅ Soft delete
- ✅ Unique констрейнт a pivot táblában

## 🎨 Frontend

### Technológiák
- **Vue 3** - Komponens alapú UI
- **Inertia.js** - Server-side routing
- **Tailwind CSS** - Styling
- **TypeScript** - Type safety

### Komponensek
- Responsive design
- Dark mode támogatás
- Lapozás
- Form validáció

## 📝 Végpontok (Routes)

| Metódus | Útvonal | Leírás |
|---------|---------|--------|
| GET | `/` | Események listája (nyilvános) |
| GET | `/events/{id}` | Esemény részletei |
| GET | `/events/create` | Új esemény form (auth) |
| POST | `/events` | Esemény létrehozása (auth) |
| GET | `/events/{id}/edit` | Esemény szerkesztése (auth) |
| PUT | `/events/{id}` | Esemény frissítése (auth) |
| DELETE | `/events/{id}` | Esemény törlése (auth) |
| POST | `/events/{id}/register` | Jelentkezés eseményre (auth) |
| DELETE | `/events/{id}/register` | Lemondás az eseményről (auth) |

## 📱 Responsive Design

- **Desktop**: 3 oszlopos grid
- **Tablet**: 2 oszlopos grid
- **Mobile**: 1 oszlopos grid

## 🐛 Hibakezelés

- Form validáció (frontend & backend)
- Flash üzenetek (siker/hiba)
- Authorization ellenőrzés
- Transaction rollback hibák esetén

## 🚀 Optimalizálások

- `with()` - Eager loading (N+1 problémás elkerülése)
- Pagináció - 6 esemény per oldal
- Database index-ek
- Query optimalizáció

## 📄 Licensz

MIT

## 👨‍💻 Fejlesztő

Készült Laravel 11 és Vue 3 segítségével.

---

**Megjegyzés**: Ez egy demo alkalmazás. Éles használathoz javasolt további biztonsági auditot végezni!
