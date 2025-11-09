# 📝 Görev Yönetim Sistemi (To-Do List)

Modern ve kullanıcı dostu bir görev yönetim uygulaması. PHP ve Bootstrap 5 kullanılarak geliştirilmiştir.

## 🎯 Proje Hakkında

Bu proje, kullanıcıların görevlerini kolayca yönetebilmesi için geliştirilmiş bir web uygulamasıdır. Kullanıcılar kayıt olabilir, giriş yapabilir ve sadece kendilerine ait görevleri ekleyip yönetebilirler.

## ✨ Özellikler

- ✅ Kullanıcı kayıt ve giriş sistemi
- ✅ Güvenli şifre saklama (password hashing)
- ✅ Session yönetimi
- ✅ Görev ekleme (Create)
- ✅ Görevleri listeleme (Read)
- ✅ Görev tamamlama (Update)
- ✅ Görev silme (Delete)
- ✅ Mobil uyumlu tasarım (tüm cihazlarda çalışır)
- ✅ Gerçek zamanlı istatistikler
- ✅ Modern ve kullanıcı dostu arayüz

## 🛠️ Kullanılan Teknolojiler

- **Backend:** PHP 8.x
- **Frontend:** HTML5, Bootstrap 5
- **Veritabanı:** MySQL
- **Geliştirme Ortamı:** XAMPP, PhpStorm
- **Versiyon Kontrol:** Git, GitHub

## 📋 Gereksinimler

- XAMPP (veya benzeri PHP + MySQL sunucusu)
- Web tarayıcısı (Chrome, Firefox, Edge vb.)
- PhpStorm veya Visual Studio Code (opsiyonel)

## 🚀 Kurulum

### 1. Projeyi İndirin
```bash
git clone https://github.com/KULLANICI_ADINIZ/todo-project.git
```

### 2. XAMPP'i Başlatın

- **Apache** ve **MySQL** servislerini başlatın

### 3. Veritabanını Oluşturun

1. Tarayıcıda `http://localhost/phpmyadmin` adresine gidin
2. Sol taraftan **"New"** (Yeni) butonuna tıklayın
3. Veritabanı adı: **`todo_system`** yazın
4. **Create** butonuna tıklayın
5. Oluşan veritabanına tıklayın
6. **"SQL"** sekmesine tıklayın
7. Aşağıdaki SQL kodunu yapıştırın ve **"Go"** butonuna tıklayın:
   (Bu kod https://drawsql.app/teams/teams-101/diagrams/todo-system web sitesi üzerinden tasarlanarak export edilip alınmıştır.)
```sql
CREATE TABLE `users`(
    `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) UNIQUE NOT NULL,
    `email` VARCHAR(100) UNIQUE NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE `tasks`(
    `id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `title` VARCHAR(100) NOT NULL,
    `description` TEXT,
    `is_completed` BOOLEAN NOT NULL DEFAULT '0',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

ALTER TABLE `tasks` 
ADD CONSTRAINT `tasks_user_id_foreign` 
FOREIGN KEY(`user_id`) REFERENCES `users`(`id`) 
ON DELETE CASCADE;
```

### 4. Projeyi XAMPP'e Taşıyın

- İndirdiğiniz `todo-project` klasörünü `C:\xampp\htdocs\` içine kopyalayın

### 5. Uygulamayı Açın

Tarayıcınızda şu adresi açın:
```
http://localhost/todo-project/
```

## 📖 Kullanım

### Kayıt Olma
1. Ana sayfada **"Kayıt Ol"** butonuna tıklayın
2. Kullanıcı adı, email ve şifre bilgilerinizi girin
3. **"Kayıt Ol"** butonuna tıklayın

### Giriş Yapma
1. **"Giriş Yap"** butonuna tıklayın
2. Email ve şifrenizi girin
3. **"Giriş Yap"** butonuna tıklayın

### Görev Ekleme
1. Dashboard'da **"Yeni Görev Ekle"** butonuna tıklayın
2. Görev başlığı ve açıklamasını girin
3. **"Kaydet"** butonuna tıklayın

### Görev Tamamlama
- Görev kartındaki **"✓ Tamamla"** butonuna tıklayın

### Görev Silme
- Görev kartındaki **"🗑️ Sil"** butonuna tıklayın
- Onay penceresinde **"Tamam"** deyin

## 📂 Proje Yapısı
```
todo-project/
├── index.php              # Ana sayfa
├── register.php           # Kayıt sayfası
├── login.php              # Giriş sayfası
├── dashboard.php          # Görev yönetim paneli
├── logout.php             # Çıkış işlemi
├── config/
│   └── database.php       # Veritabanı bağlantısı
├── actions/
│   ├── add_task.php       # Görev ekleme işlemi
│   ├── update_task.php    # Görev güncelleme işlemi
│   └── delete_task.php    # Görev silme işlemi
├── screenshots/
│   ├── home.png
│   ├── dashboard.png
│   └── tasks.png 
└── README.md              # Proje dokümantasyonu
```

## 🔒 Güvenlik Özellikleri

- **Password Hashing:** Şifreler `password_hash()` fonksiyonu ile güvenli şekilde şifrelenir
- **Prepared Statements:** SQL Injection saldırılarına karşı korumalıdır
- **Session Management:** Kullanıcı oturumları güvenli şekilde yönetilir
- **Input Validation:** Tüm kullanıcı girdileri doğrulanır
- **Authorization:** Kullanıcılar sadece kendi görevlerini görebilir ve yönetebilir

## 🎨 Ekran Görüntüleri

### Ana Sayfa
![Ana Sayfa](screenshots/home.png)

### Dashboard
![Dashboard](screenshots/dashboard.png)

### Görev Listesi
![Görev Listesi](screenshots/tasks.png)

## 👨‍💻 Geliştirici

**Sedanur Bostancıoğlu**
- GitHub: [SedanrBstcnl314](https://github.com/SedanrBstcnl314)
- Email: s.bostancioglu4@gmail.com

## 📝 Lisans

Bu proje eğitim amaçlı kurs bitirme projesi olarak geliştirilmiştir.

## Araçlar

Bu projeyi geliştirirken kullandığım teknolojiler ve kaynaklar:
- [PHP Resmi Dokümantasyonu](https://www.php.net/)
- [Bootstrap 5](https://getbootstrap.com/)
- [DrawSQL](https://drawsql.app/)

- Kurs Eğitmenim Ömer Faruk Doğan'a teşekkürler! 🎓

---

⭐ Bu projeyi beğendiyseniz yıldız vermeyi unutmayın!
```
