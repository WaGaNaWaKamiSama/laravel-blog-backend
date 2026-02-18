# Kle Blog Backend

Modern bir blog platformu backend API uygulaması. Laravel tabanlı RESTful API sağlar.

## Özellikler

- ✅ RESTful API tasarımı
- ✅ JWT kimlik doğrulama
- ✅ Post yönetimi (CRUD işlemleri)
- ✅ Kategori sistemi
- ✅ Yorum sistemi
- ✅ Kullanıcı yönetimi
- ✅ Admin paneli (Filament)
- ✅ API rate limiting
- ✅ Veritabanı migrations
- ✅ Docker desteği

## Teknolojiler

- **Framework**: Laravel 10.x
- **Database**: MySQL/PostgreSQL
- **Authentication**: JWT (Sanctum)
- **Admin Panel**: Filament
- **API Documentation**: OpenAPI/Swagger
- **Containerization**: Docker

## Kurulum

1. Repository'yi klonlayın:
```bash
git clone <repository-url>
cd laravel-blog-backend
```

2. Dependencies'leri yükleyin:
```bash
cd src
composer install
npm install
```

3. Environment dosyasını yapılandırın:
```bash
cp .env.example .env
php artisan key:generate
```

4. Veritabanını ayarlayın:
```bash
php artisan migrate
php artisan db:seed
```

5. Uygulamayı başlatın:
```bash
php artisan serve
```

API `http://localhost:8000` adresinde çalışacaktır.

## API Endpoints

### Authentication
- `POST /api/register` - Kullanıcı kaydı
- `POST /api/login` - Kullanıcı girişi
- `POST /api/logout` - Çıkış yapma

### Posts
- `GET /api/posts` - Post listesi
- `POST /api/posts` - Post oluşturma
- `GET /api/posts/{id}` - Post detayı
- `PUT /api/posts/{id}` - Post güncelleme
- `DELETE /api/posts/{id}` - Post silme

### Categories
- `GET /api/categories` - Kategori listesi
- `POST /api/categories` - Kategori oluşturma

### Comments
- `GET /api/posts/{id}/comments` - Post yorumları
- `POST /api/posts/{id}/comments` - Yorum ekleme

## Admin Panel

Admin paneline erişmek için:
1. `http://localhost:8000/admin` adresine gidin
2. Admin kullanıcı ile giriş yapın

## Proje Yapısı

```
src/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   ├── Models/
│   └── Services/
├── database/
│   ├── migrations/
│   └── seeders/
├── routes/
│   └── api.php
└── resources/
```

## Docker Kullanımı

Docker ile çalıştırmak için:
```bash
docker-compose up -d
```

## Lisans

MIT License
