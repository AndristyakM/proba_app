# 📅 Eseménykezelő Alkalmazás

Modern, teljesértékű esemény-menedzsment platform, amely lehetővé teszi a felhasználók számára, hogy egyszerűen hozzanak létre, kezelhessenek és regisztrálhassanak eseményekre.

## 🎯 Funkciók

### Felhasználók számára
- ✅ **Eseménylista** - Jövőbeli események megtekintése szűrés és lapozás segítségével
- ✅ **Regisztráció** - Egyszerű regisztráció és bejelentkezés rendszer
- ✅ **Eseményregisztráció** - Részvételi igényelés az eseményekre
- ✅ **Saját események** - Felhasználó által szervezett események kezelése
- ✅ **Profil kezelés** - Felhasználói adatok módosítása

### Szervezők számára
- ✅ **Esemény létrehozás** - Új események hozzáadása képpel és leírással
- ✅ **Esemény szerkesztés** - Meglévő események módosítása
- ✅ **Kapacitás kezelés** - Maximális résztvevőszám beállítása
- ✅ **Regisztrációk megtekintése** - Összes résztvevő listája és adatai
- ✅ **Esemény törlés** - Szervezett események eltávolítása

### Technikai jellemzők
- 🔐 **Biztonság** - Race condition kezelés tranzakciókon és adatbázis lock-on keresztül
- 📧 **E-mail értesítések** - Megerősítések a regisztrációkról
- 🎨 **Modern UI** - Gradient-okkal díszített, reszponzív felület
- 🔔 **Toast értesítések** - Felhasználóbarát visszajelzések minden akcióhoz
- ⚡ **Optimalizált** - Lapozás és eager loading az adatbázis lekérdezésekhez

## 🛠 Tech Stack

| Réteg | Technológia |
|-------|-----------|
| **Backend** | PHP 8.2+, Laravel 11 |
| **Frontend** | Vue 3, TypeScript, Inertia.js |
| **Stílusok** | Tailwind CSS 3 |
| **Adatbázis** | SQLite / MySQL |
| **Build Tool** | Vite |
| **Értesítések** | Sonner Toast |
| **Package Manager** | Composer, NPM |

## 📋 Telepítési Útmutató

### Előfeltételek
- PHP 8.2 vagy újabb
- Composer
- Node.js 18+
- NPM vagy Yarn
- Git

### Lépések

1. **Repository klónozása**
```bash
git clone <repository-url>
cd proba_app
```

2. **Composer függőségek telepítése**
```bash
composer install
```

3. **NPM függőségek telepítése**
```bash
npm install
```

4. **Környezeti fájl létrehozása**
```bash
cp .env.example .env
```

5. **Alkalmazás kulcs generálása**
```bash
php artisan key:generate
```

6. **Adatbázis migrálása és seed-elése**
```bash
php artisan migrate
php artisan db:seed
```

7. **Frontend build**
```bash
npm run build
```

8. **Szerver indítása**
```bash
php artisan serve
```

Az alkalmazás elérhető lesz: http://localhost:8000

### Fejlesztési mód

Frontend watch módban:
```bash
npm run dev
```

Egy másik terminálban az artisan szerver:
```bash
php artisan serve
```

## 📂 Projekt Struktúra

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── EventController.php
│   │   ├── EventRegistrationController.php
│   │   └── ProfileController.php
│   ├── Requests/
│   └── Middleware/
├── Models/
│   ├── Event.php
│   └── User.php
└── Notifications/
    ├── EventRegistrationConfirmation.php
    └── NewRegistrationNotification.php

resources/
├── js/
│   ├── Pages/
│   │   └── Events/
│   │       ├── Index.vue
│   │       ├── Show.vue
│   │       ├── Create.vue
│   │       ├── Edit.vue
│   │       └── MyEvents.vue
│   ├── Components/
│   └── Layouts/
└── views/
    └── app.blade.php

database/
├── migrations/
├── factories/
└── seeders/
```

## 🔐 Biztonság

### Race Condition Kezelés
Az alkalmazás **pessimistic locking** és adatbázis **tranzakciók** segítségével kezeli az egyidejű regisztrációkat:

- Zárolás az Event soron: `Event::lockForUpdate()`
- Kapacitás validáció zárolás alatt
- Duplikált regisztráció ellenőrzése
- Automatikus retry logika konfliktus esetén

### Frontend Védelmi Intézkedések
- Double-click kezelés a gombokra
- Loading state megjelenítés
- CSRF token az összes POST/DELETE kérelemhez

## 📊 Adatbázis Schema

### Events Table
```php
- id (Primary Key)
- user_id (Foreign Key → Users)
- name (string)
- description (text)
- event_date (datetime)
- limit (integer)
- image (string, nullable)
- timestamps
- soft_deletes
```

### Event_User Table (Many-to-Many)
```php
- event_id
- user_id
- timestamps
```

## 🚀 Használat

### Esemény Létrehozása
1. Bejelentkezés
2. "Új esemény" gomb
3. Szükséges adatok kitöltése
4. Kép feltöltése (opcionális)
5. "Létrehozás" gomb

### Eseményre Regisztráció
1. Esemény megtekintése
2. "Jelentkezem az eseményre" gomb kattintása
3. Megerősítő e-mail megérkezésének várakozása
4. Szervező értesítést kap az új regisztráció

### Regisztráció Lemondása
1. Regisztrált eseményre rákattintás
2. "Regisztrált" gomb megjelenik
3. Lemondás lehetőség az esemény szervezőjénél

## 🔍 API Végpontok

| Metódus | Endpoint | Leírás |
|---------|----------|--------|
| GET | `/` | Összes esemény |
| GET | `/events/{id}` | Esemény részletei |
| POST | `/events` | Új esemény létrehozása |
| PUT | `/events/{id}` | Esemény szerkesztése |
| DELETE | `/events/{id}` | Esemény törlése |
| POST | `/events/{id}/register` | Regisztráció |
| DELETE | `/events/{id}/register` | Regisztráció lemondása |
| GET | `/my-events` | Felhasználó eseményei |

## 🧪 Tesztelés

Összesített adatok a seed-errel:
- 5 teszt felhasználó
- 10 előre definiált esemény

Bejelentkezési adatok (seed után):
```
Email: test@example.com
Jelszó: password
```

## 📝 Licence

MIT License - lásd a LICENSE fájlt részletekért.

## 👤 Szerző

Készült gyakorló munkavégzés keretében.

---

**Verzió:** 1.0.0  
**Utolsó frissítés:** 2025. december 18.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
