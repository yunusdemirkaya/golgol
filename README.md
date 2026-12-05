# GolGol

**▶ Oyna:** https://lightskyblue-donkey-697721.hostingersite.com/golgol/

![GolGol: 3v3 bota karşı maç](ekran.jpg)

> **EN:** A 3D arcade football game that runs in the browser: one `index.html`, Three.js + PeerJS, no build step. Online rooms for up to 8 players (1v1–4v4) with host-authoritative P2P, bots fill empty slots, and a tiny PHP mailbox relay (`relay.php`) as a fallback when WebRTC can't connect (mobile data, strict NAT). Installable as a PWA. MIT licensed.

Tarayıcıda oynanan 3D arcade futbol. 1v1'den 4v4'e, 8 kişiye kadar online oda, kaos kartları. Kurulum ya da derleme yok: her şey `index.html` içinde; Three.js (0.160) ve PeerJS CDN'den yüklenir.

## Oynamak

Oda listesi `rooms.php` ile çalıştığı için PHP'li bir sunucu gerekir:

```bash
php -S localhost:8000
```

PHP olmadan da oyun açılır, yalnızca oda listesi boş görünür.

**Uygulama olarak yükleme:** `manifest.json`, ikonlar ve `sw.js` (önce ağ, çevrimdışında son kopya) sayesinde Chrome/Edge/Android'de menüdeki **📲 Uygulama olarak yükle** düğmesiyle ya da adres çubuğundaki yükle simgesiyle kurulur; iPhone'da Safari → Paylaş → Ana Ekrana Ekle. Yükleme yalnız HTTPS'te (ya da localhost'ta) çalışır.

## Akış

- İlk açılışta kullanıcı adı seçilir. Kayıt ya da şifre yok, ad tarayıcıda saklanır.
- **Rakip Bul:** ilk bulunan rakiple hemen 1'e 1 maç.
- **Odalar:** açık odalar adı, ayarları, oyuncu sayısı ve 🔒 şifre durumuyla listelenir. **Oda Kur** ile ad, isteğe bağlı şifre ve listede görünürlük seçilir.
- **Oda ekranı:** en fazla 8 kişi. Takımlar, süre, kaleli / kalesiz, saha (Stadyum, Halı Saha, Plaj), saha boyutu (Küçük / Orta / Büyük), 1v1–4v4, kaos kartları ve bot seviyesi. Eksik yerlere bot girer. Alttaki sohbetten yazışılır, maçı oda sahibi başlatır.
- **Arkadaşlar:** her oyuncunun kalıcı 6 haneli kodu ve `#ark=KOD` davet linki var. Çevrimiçi arkadaşa "Davet et" ile oda daveti gider.
- **Bota Karşı:** aynı oda ekranında ayar seçilip botlarla oynanır.

Odalar `rooms.php`'ye 5 saniyede bir kalp atışı yollar; 20 saniye sessiz kalan oda listeden düşer. Liste `data/rooms.json` dosyasında tutulur.

## Kontroller

| | Klavye | Dokunmatik |
|---|---|---|
| Koş | WASD / oklar | sol yarıda joystick |
| Şut (basılı tut = güç, tam dolunca güçlü şut) | Boşluk / J | ŞUT |
| Aşırtma (kaleci çıktıysa) | Shift / F / U | AŞIRT |
| Pas (en uygun takım arkadaşına) | E / K / Z | PAS |
| Ara pas (koşu yoluna, gerekirse havadan) | Q / L / X | ARA PAS |

Top ayağa yakın sürülür: keskin dönüşte ve geri dönüşte top oyuncunun etrafından yeni yöne döner, durunca ayakta kalır. Koşarken yana doğru vurulan şut falso alır. Gol sonrası tekrar, şut ya da pas tuşuyla geçilir.

## Ağ

Host otoriter P2P (PeerJS). Odayı kuran oyuncu fiziği çalıştırır, misafirler ona bağlanır. Maç ortasında ayrılan oyuncunun yerine bot girer. İki oyuncunun ağı doğrudan bağlanmaya izin vermezse (mobil veri, katı NAT; PeerJS'in ücretsiz TURN sunucuları artık çalışmıyor) misafir 4 saniye sonra `relay.php` sunucu rölesine geçer: paketler `data/relay/` altındaki posta kutularıyla taşınır, gecikme biraz artar. Paket biçimi değiştiği için oda önekleri `golgol-v2-`; eski sürümle açık sekmeler yeni odaları görmez.

## Sesler

`sfx/` klasöründeki kayıtlar [freesound.org](https://freesound.org) kaynaklı ve CC0 lisanslı: bittermelonheart (555042) ve purchasing102 (521825) vuruş, Rosa-Orenes256 (538422) ve Chaos-Kid (817398) düdük, itmightgetloud (829454, 829455) stadyum kalabalığı, mrrap4food (619007) "ooo" tepkisi, Anthousai (406490) direk sesi. Ses dosyası yüklenemezse oyun aynı sesleri WebAudio ile üretir.

## Lisans

Kod [MIT](LICENSE) lisanslı. `sfx/` içindeki sesler yukarıda belirtildiği gibi CC0.
