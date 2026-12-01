# DiyetTakip — Gömülebilir Randevu Widget'ı (iframe) İstemi

> Bu metni DiyetTakip projesinde çalışan yapay zekâ asistanına (ör. Claude Code) olduğu gibi verin.

---

## Görev

DiyetTakip'teki herkese açık randevu sayfasının (`/r/{slug}`, ör. `https://app.diyetakip.com/r/kadriye-ozsoy`) **başka web sitelerine iframe ile gömülebilen** sade bir sürümünü oluştur.

- Yeni rota: **`/embed/{slug}`** (ör. `https://app.diyetakip.com/embed/kadriye-ozsoy`).
- Mevcut `/r/{slug}` sayfası ve randevu oluşturma mantığı **değişmesin**; embed sayfası aynı veriyi ve aynı backend akışını (müsait saatler, randevu kaydı, bildirimler) yeniden kullansın. Yalnızca sunum katmanı farklı olsun.
- Önce mevcut `/r/{slug}` akışını incele: hangi bileşenler, hangi API çağrıları, hangi doğrulamalar var. Bunları kopyalamak yerine paylaşılan bileşenlere ayırarak kullan.

İlk kullanıcı: **diyetisyenkadriyeozsoy.com**. Widget, bu sitenin iletişim bölümünde ~560 px genişliğinde bir kartın içinde, mobilde ise ~340 px genişlikte görünecek. Sitenin tasarım diline uyması gerekiyor (aşağıda).

## Görünüm

- Uygulamanın kendi header'ı, footer'ı, menüsü, giriş butonları ve logosu **olmasın**. Yalnızca randevu akışı.
- Varsayılan arka plan **şeffaf** (üst sitenin kart zemini görünsün); `bg` parametresiyle değiştirilebilsin.
- Tek sütun, %100 genişlik, **320–640 px** arasında kusursuz; hiçbir genişlikte yatay kaydırma olmasın.
- İç kenar boşluğu küçük (16–24 px): dış kartı üst site çiziyor.
- Sayfa `noindex` olsun.

## Tema parametreleri (query string)

| Parametre | Varsayılan (DiyetTakip) | Kadriye Özsoy sitesi için |
| --- | --- | --- |
| `primary` | — | `047857` (koyu zümrüt yeşili) |
| `primaryHover` | primary'den türet | `065f46` |
| `accent` | — | `ec008c` (logodaki pembe) |
| `text` | — | `1c1917` |
| `muted` | — | `57534e` |
| `border` | — | `e7e5e4` |
| `surface` | — | `fafaf9` (input ve seçilmemiş çip zemini) |
| `radius` | — | `16` (px; butonlar. Input = radius−4, kart = radius+8) |
| `font` | sistem fontu | `Inter` (izinli liste: Inter, Lora, system) |
| `bg` | `transparent` | `transparent` |

- Hex değerleri `#` olmadan gelir. Doğrulanmalı (`^[0-9a-fA-F]{6}$`); geçersizse varsayılan kullanılır.
- Renkler CSS değişkenlerine (`--dt-primary` vb.) yazılsın; bileşenler yalnızca bu değişkenleri kullansın.
- `primary` ve `text` ile beyaz/zemin arasındaki kontrast WCAG AA'nın altındaysa (4.5:1) metin rengini otomatik olarak koyulaştır.

## Tasarım dili (diyetisyenkadriyeozsoy.com ile uyum)

- **Tipografi:** Inter; başlıklar 700–800 ağırlık, sıkı harf aralığı; gövde 15–16 px, rahat satır aralığı (1.6).
- **Butonlar:** primary dolgu, beyaz yazı, kalın (700), min **48 px** yükseklik, `radius` köşe, hover'da `primaryHover` ve çok hafif yukarı kalkma (`translateY(-2px)`), odakta 4 px açık yeşil halka.
- **Input'lar:** `surface` zemin, 1 px `border`, radius−4 köşe, 12 px dikey dolgu; odakta 2 px `primary` halka; etiketler input'un üstünde, 14 px, 600 ağırlık.
- **Gün seçici:** yatay kaydırılabilir gün kartları (gün adı kısaltması + tarih); seçili kart = `primary` dolgu + beyaz yazı; bugün = altında küçük `accent` nokta; dolu gün = soluk ve tıklanamaz.
- **Saat seçici:** 3–4 sütunlu çip ızgarası; çipler `surface` zemin + `border`; seçili çip = `primary` dolgu; dolu saat gösterilmez.
- **Görüşme türü:** iki büyük seçenek kartı — "Yüz yüze (Aydın)" ve "Online görüşme"; seçili kart `primary` kenarlık + açık yeşil zemin.
- **Vurgular:** ince çizgiler, adım göstergesindeki aktif nokta, küçük rozetler `accent` (pembe). Büyük alanlarda pembe kullanma.
- **Adım göstergesi:** üstte 3–4 adımlı ince ilerleme çubuğu (`primary`), aktif adım noktası `accent`.
- **Kartlar/özet:** radius+8 köşe, çok hafif gölge (`0 1px 2px rgba(0,0,0,.05)`).
- **Ton:** Türkçe, sıcak ve sade. Örnek metinler: "Size uygun günü seçin", "Uygun saatler", "Bilgileriniz", "Randevunuz oluşturuldu 🎉".
- Animasyonlar kısa (150–250 ms) ve `prefers-reduced-motion` varsa kapalı.

## Akış

1. **Görüşme türü:** Yüz yüze / Online (diyetisyenin tanımlı hizmetleri varsa onlar listelensin).
2. **Gün:** önümüzdeki 14–30 gün, yatay kaydırma + ok butonları.
3. **Saat:** seçilen günün müsait saatleri; yükleniyorken iskelet (skeleton) göster.
4. **Bilgiler:** ad soyad, telefon (TR formatı maskesi), e-posta (opsiyonel ya da zorunlu: mevcut kurala uy), not (opsiyonel), KVKK aydınlatma onayı (link yeni sekmede açılsın).
5. **Onay ekranı:** özet (tarih, saat, tür, adres veya online bilgisi), "Takvime ekle" (.ics), "Yeni randevu" butonu.

Hatalar (ör. saat başkası tarafından alındı) satır içinde, nazikçe gösterilsin ve kullanıcı saat seçimine geri dönebilsin.

## Üst site ile iletişim (postMessage)

`window.parent.postMessage(mesaj, parentOrigin)` ile. `parentOrigin` izin listesindeki origin olmalı (`document.referrer`'dan doğrula); `"*"` kullanma.

| Mesaj | Ne zaman |
| --- | --- |
| `{ type: 'diyetakip:ready' }` | İlk yükleme tamamlandığında |
| `{ type: 'diyetakip:resize', height: <number> }` | İçerik yüksekliği her değiştiğinde (ResizeObserver, `document.documentElement.scrollHeight`); aynı değeri tekrar gönderme |
| `{ type: 'diyetakip:booked', appointmentId, date: 'YYYY-MM-DD', time: 'HH:mm', mode: 'in_person' \| 'online' }` | Randevu başarıyla oluştuğunda. Kişisel veri (ad, telefon, e-posta) **gönderme** |

Üst site (diyetisyenkadriyeozsoy.com) bu mesajları zaten dinliyor: yalnızca iframe'in origin'inden gelen `resize` ile iframe yüksekliğini ayarlıyor, `booked` ile Google Analytics olayı gönderiyor.

## Güvenlik ve başlıklar

- `/embed/*` için **`X-Frame-Options` gönderme**; bunun yerine `Content-Security-Policy: frame-ancestors` ile izin listesi kullan. İzin listesi diyetisyen bazında ayarlanabilsin (panelde "Randevu widget'ının gömüleceği alan adları").
  - Kadriye Özsoy için: `https://diyetisyenkadriyeozsoy.com https://www.diyetisyenkadriyeozsoy.com`
- Diğer tüm rotalarda mevcut çerçeveleme korumaları aynen kalsın.
- Oturum/CSRF çerezleri iframe içinde çalışmalı (`SameSite=None; Secure`) ya da embed akışı çerezsiz, token tabanlı çalışmalı.
- Randevu oluşturma uç noktasında oran sınırı ve basit bot koruması (honeypot veya zaman kontrolü).
- Embed sayfası diyetisyenin herkese açık bilgileri dışında hiçbir veri göstermesin.

## Erişilebilirlik

- Tüm adımlar klavyeyle tamamlanabilsin; gün ve saat çipleri `button` olsun, seçili olan `aria-pressed="true"`.
- Adım değişince odak yeni adımın başlığına taşınsın; hatalar `aria-live="polite"` ile duyurulsun.
- Görünür odak halkası; dokunma alanları en az 44×44 px; WCAG AA kontrast.
- iframe'e üst sitede `title` veriliyor; embed sayfasının `<title>`'ı da "Online randevu — {diyetisyen adı}" olsun.

## Performans

- İlk yükleme hafif (hedef: < 150 KB sıkıştırılmış JS); kritik olmayan parçalar gecikmeli yüklensin.
- Font: yalnızca `font` parametresindeki aile ve kullanılan ağırlıklar (`display=swap`).
- Müsait saatler isteği hızlı yanıt versin; yükleme sırasında iskelet göster.

## Kabul kriterleri

- [ ] `https://app.diyetakip.com/embed/kadriye-ozsoy?primary=047857&accent=ec008c&radius=16&font=Inter&bg=transparent` açılıyor; header/footer yok, zemin şeffaf.
- [ ] 360 px ve 600 px genişlikte iframe içinde yatay kaydırma yok.
- [ ] Her adım geçişinde `diyetakip:resize` gönderiliyor; üst sitede iframe'in içinde dikey kaydırma çubuğu oluşmuyor.
- [ ] Randevu oluşunca `diyetakip:booked` gönderiliyor ve mesajda kişisel veri yok.
- [ ] İzin listesinde olmayan bir siteden gömülünce tarayıcı çerçevelemeyi engelliyor (`frame-ancestors`).
- [ ] `/r/kadriye-ozsoy` eskisi gibi çalışıyor.
- [ ] Tema parametreleri geçersiz değerlerde güvenli varsayılanlara düşüyor.
- [ ] Klavye ile baştan sona randevu alınabiliyor.

## Üst sitedeki gömme kodu (bilgi için)

```html
<iframe id="appointment-frame"
        title="Online randevu - Diyetisyen Kadriye Özsoy"
        src="https://app.diyetakip.com/embed/kadriye-ozsoy?primary=047857&accent=ec008c&radius=16&font=Inter&bg=transparent"
        style="width:100%;border:0;min-height:640px"
        loading="lazy"></iframe>
```

Widget hazır olduğunda bu adres, sitenin `includes/site.php` dosyasındaki `appointment_embed` alanına yazılacak.
