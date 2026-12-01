# Veritabanı Şeması

> Kurulum için kök dizindeki `database.sql` dosyasını kullanın. Panelde "Uzmanlıklar" olarak geçen `specialties` tablosu, sitede **Hizmetler** olarak gösterilir.

Bu belge web sitesinin veritabanı şemasını açıklamaktadır.

## DBML Gösterimi

```dbml
-- users: Yönetim paneli kullanıcıları için
Table users {
  id int [pk, increment]
  username varchar(50) [unique]
  password varchar(255) -- Hash'lenmiş şifre
  role enum('admin', 'editor')
  created_at timestamp
}

-- categories: Yazıların kategorize edilmesi için
Table categories {
  id int [pk, increment]
  category_name varchar(100)
  category_slug varchar(100) -- URL dostu isim
}

-- blogs: Blog içeriklerinin tutulduğu ana tablo
Table blogs {
  id int [pk, increment]
  category_id int [ref: > categories.id]
  title varchar(255)
  slug varchar(255) -- Benzersiz URL yolu
  content longtext -- CKEditor'den gelen HTML içeriği
  main_image varchar(255) -- Kapak resmi dosya yolu
  status enum('draft', 'published')
  view_count int
  created_at timestamp
  updated_at timestamp
}
```

## Tablo Detayları

### `users` Tablosu
Yönetim paneli kullanıcıları ve rolleri için kullanılır.

| Sütun Adı | Tip | Özellikler | Açıklama |
| :--- | :--- | :--- | :--- |
| `id` | int | PK, Auto Increment | Kullanıcı benzersiz kimliği |
| `username` | varchar(50) | Unique | Kullanıcı adı |
| `password` | varchar(255) | | Hash'lenmiş şifre |
| `role` | enum('admin', 'editor')| | Kullanıcı rolü (Tam yetkili veya Editör) |
| `created_at` | timestamp | | Oluşturulma tarihi ve saati |

### `categories` Tablosu
Yazıların kategorize edilmesi için kullanılır.

| Sütun Adı | Tip | Özellikler | Açıklama |
| :--- | :--- | :--- | :--- |
| `id` | int | PK, Auto Increment | Kategori benzersiz kimliği |
| `category_name` | varchar(100) | | Kategori adı |
| `category_slug` | varchar(100) | | URL dostu isim |
| `category_index` | int | Default 0 | Menüdeki gösterim sırası (küçük önce) |
| `meta_title` | varchar(255) | | Kategori SEO başlığı |
| `meta_description` | varchar(300) | | Kategori SEO açıklaması |

### `blogs` Tablosu
Blog içeriklerinin tutulduğu ana tablo.

| Sütun Adı | Tip | Özellikler | Açıklama |
| :--- | :--- | :--- | :--- |
| `id` | int | PK, Auto Increment | Blog benzersiz kimliği |
| `category_id` | int | FK (`categories.id`) | Ait olduğu kategorinin ID'si |
| `title` | varchar(255) | | Blog başlığı |
| `slug` | varchar(255) | | Benzersiz URL yolu |
| `content` | longtext | | CKEditor'den gelen HTML içeriği |
| `main_image` | varchar(255) | | Kapak resmi dosya yolu |
| `status` | enum('draft', 'published')| | Yazının durumu |
| `view_count` | int | | Görüntülenme sayısı |
| `created_at` | timestamp | | Oluşturulma tarihi ve saati |
| `updated_at` | timestamp | | Son güncellenme tarihi ve saati |

## İlişkiler
- `blogs` tablosundaki `category_id` alanı, `categories` tablosundaki `id` alanına referanslıdır (`blogs.category_id > categories.id`).
- `specialty_posts` tablosundaki `specialty_id` alanı, `specialties` tablosundaki `id` alanına referanslıdır (`specialty_posts.specialty_id > specialties.id`). Uzmanlık silindiğinde tüm yazıları da silinir (CASCADE).

---

## Uzmanlıklar Modülü (Ek Tablolar)

```dbml
-- specialties: Uzmanlık alanları için
Table specialties {
  id int [pk, increment]
  name varchar(255)
  slug varchar(255) [unique]
  description text
  cover_image varchar(255) -- Kapak görseli dosya yolu
  sort_order int -- Sıralama (küçük önce)
  status enum('draft', 'published')
  created_at timestamp
}

-- specialty_posts: Uzmanlık alanı yazıları için
Table specialty_posts {
  id int [pk, increment]
  specialty_id int [ref: > specialties.id]
  title varchar(255)
  slug varchar(255) [unique]
  content longtext
  main_image varchar(255)
  status enum('draft', 'published')
  view_count int
  created_at timestamp
  updated_at timestamp
}
```

### `specialties` Tablosu

| Sütun Adı | Tip | Özellikler | Açıklama |
| :--- | :--- | :--- | :--- |
| `id` | int | PK, Auto Increment | Uzmanlık benzersiz kimliği |
| `name` | varchar(255) | | Uzmanlık adı |
| `slug` | varchar(255) | Unique | URL dostu isim |
| `description` | text | | Kısa açıklama |
| `cover_image` | varchar(255) | | Kapak görseli dosya yolu |
| `sort_order` | int | | Sıralama (ana sayfada) |
| `status` | enum('draft','published') | | Yayın durumu |
| `created_at` | timestamp | | Oluşturulma tarihi |

### `specialty_posts` Tablosu

| Sütun Adı | Tip | Özellikler | Açıklama |
| :--- | :--- | :--- | :--- |
| `id` | int | PK, Auto Increment | Yazı benzersiz kimliği |
| `specialty_id` | int | FK (`specialties.id`) | Ait olduğu uzmanlığın ID'si |
| `title` | varchar(255) | | Yazı başlığı |
| `slug` | varchar(255) | Unique | Benzersiz URL yolu |
| `content` | longtext | | CKEditor'den gelen HTML içeriği |
| `main_image` | varchar(255) | | Kapak resmi dosya yolu |
| `status` | enum('draft','published') | | Yazının durumu |
| `view_count` | int | | Görüntülenme sayısı |
| `created_at` | timestamp | | Oluşturulma tarihi |
| `updated_at` | timestamp | | Son güncellenme tarihi |
