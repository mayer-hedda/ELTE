# Adatforrás és licenc

**Adatforrás:** Inside Airbnb – *Budapest, Hungary*, `listings.csv` (Detailed Listings data)
**URL:** https://insideairbnb.com/get-the-data/
**Az adatgyűjtés időpontja (Inside Airbnb):** 2026. szeptember 21. (az `last_scraped` oszlop értékei: 2026-09-22 – 2026-09-29)
**Letöltés dátuma:** 2026. november 26.
**Licenc:** Creative Commons Attribution 4.0 International (CC BY 4.0) – https://creativecommons.org/licenses/by/4.0/
(Az Inside Airbnb adatpolitikája: https://insideairbnb.com/data-policies/)

**Módosítás (a licenc szerinti jelzés):** a `listings_budapest.csv` **nem az eredeti adat, hanem annak módosított,
oktatási célú változata** (adaptation). Az eredeti `listings.csv` 90 oszlopából a feladathoz szükséges 38 oszlopot
tartottuk meg (11 240 hirdetés), majd ezeket átalakítottuk:

* a hirdetés-, szállásadó- és engedélyszám-azonosítók újragenerálva (a csoportosításuk megmaradt: egy szállásadónak
  ugyanannyi hirdetése van, mint az eredetiben; az engedélyszámok előtagja és évszáma maradt);
* a hirdetések nevei generált címek (a három feladatban használt nevezetesség említése kerületenként az eredetihez
  hasonló arányú);
* a koordináták kis mértékben (kb. 200–300 m) eltolva; az árak, a foglaltsági és bevételi adatok, az értékelések
  száma és pontszámai, a szabad napok, valamint az első/utolsó értékelés dátuma kis, véletlenszerű módosítással,
  a belső összefüggések megtartásával (pl. bevétel = ár × foglalt éjszakák; az értékelések 1–5 között);
* a felszereltséglisták tételei részben kimaradtak és összekeveredtek (a feladatban keresett tételek megmaradtak);
* a sorok sorrendje összekeverve; a hiányzó értékek helye és a kerületenkénti hirdetésszám változatlan.

A szállásadók nevét, a hirdetések leírását, a képek és a profilok hivatkozásait, valamint a teljesen üres
oszlopokat nem vettük át. **Az adatból valós piaci következtetések nem vonhatók le.**

**Megjegyzés az árakról:** az `price` oszlop szövegként érkezik (`$35,109.00`), az összegek a hirdetések helyi pénznemében,
forintban értendők; a `$` jel az adatforrás formázásából maradt.

**Felhasználás:** az adatot a kurzus keretében, oktatási célra használjuk; ne tegyétek közzé újra. Az adatból készített
elemzések, ábrák (a hallgatói beadandók) a készítőik saját munkái; a közzétételükkor az Inside Airbnb forrásmegjelölését
(forrás, hely, adatgyűjtés időpontja, hivatkozás) fel kell tüntetni.

**Hivatkozás:** Módosított adatkészlet, forrás: Inside Airbnb (2026). *Budapest, Hungary – listings.csv, 2026. szeptember 21.* https://insideairbnb.com/get-the-data/ (CC BY 4.0; az adatot módosítottuk).
