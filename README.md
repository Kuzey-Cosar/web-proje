# Kişisel Web Sitesi

Web Teknolojileri dersi için yaptığım kişisel web sitesi. HTML, CSS ve Bootstrap 5 ile hazırlandı, giriş sayfası için küçük bir PHP kısmı var.

## Sayfalar

- **Ana Sayfa** (`index.html`)
- **Hakkımda** ve **Özgeçmiş**
- **Şehrim Merzifon** ve **Gezilecek Yerler** (`Mirasımız.html`)
- **Film Dünyam** ve **Müzik Dünyam**
- **İletişim** (form, `form-sonuc.html` sayfasına gönderiliyor)
- **Login** (`login.html` + `login_process.php`)

## Çalıştırma

HTML sayfaları için `index.html` dosyasını tarayıcıda açmak yeterli. Login kısmı PHP olduğu için onu denemek için yerel bir sunucu gerekiyor:

```
php -S localhost:8000
```

Sonra tarayıcıdan `http://localhost:8000` adresine girilir.
