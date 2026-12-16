# Korábbi PHP ZH-k feladatai – röviden

A Canvas kurzus „PHP csoport ZH minták” és „Évfolyam ZH minták” részéből (2019–2025).
Minden sor végén: **→ melyik mintát nyisd meg**.

Rövidítések: **K** = `1_kimenetgeneralas`, **V** = `2_urlap_validacio`, **A** = `3_adattarolas`, **M** = `4_munkamenet`, **X** = `5_ajax_fetch`

---

## 2024-25 évfolyam ZH 1 (Eurovízió, JS + PHP)
- **4. Döntő (10p)** – kártyák a döntősökből, `.flag`, `h2`, `.contestant`, `.method` kitöltése, bejutás módja osztályként, hány `qualified`, mind az 5 Big5 jelen van-e, rendező fellép-e, ABC sorrend → **K** `kartyak.php`
- **5. Média regisztráció (12p)** – kötelező mezők, cégnév ≥ 3, ország a listából, újságírók egész szám 1–10 (Big5: 1–20), szerződés `subsidiary/independent`, Big5 csak `subsidiary`, állapottartás, success → **V** `check_es_session/`
- **6. Szavazás (14p)** – szavazat mentése fájlba, lista, törlés, pontok összesítése (12/8/5), fellépők pontokkal, csökkenő rendezés → **A** `szavazas/`

## 2024-25 évfolyam ZH 2 (Eurovízió videók)
- **4. Videók adatai (10p)** – `a.card` linkek YouTube-ra új lapon, `h2` cím, `.year`, `.views` + „millió”, kép `img/ID.jpg`, osztály nézettség szerint (`very-popular` ≥100, `slightly-popular` ≥10, `partially-popular`), ABC sorrend → **K** `kartyak.php`
- **5. Új zeneszám (14p)** – minden kötelező, cím ≥ 5 és tartalmaz ` - `-t, év egész ≥ 1956, nézettség szám ≥ 0.01, kézi ID `yes/no`, ha `yes` akkor ID kötelező, ID nem létezik már, ID csak `0-9a-f`, állapottartás, success/errors → **V** `egy_fajlban/`
- **6. Országok (12p)** – ország nélküli videók bal oszlopba, országgal rendelkezők jobbra, új hozzárendelés űrlappal, hozzárendelés törlése (`nation = ''`), legördülőből a már hozzárendeltek kiszűrése, rendezés cím szerint → **A** `szavazas/` (save/delete) + `sort_by`

## 2022-23 évfolyam ZH (karácsony)
- **1. Szaloncukrok (8p)** – kereszttábla: fejléc típusok, sorok gyártók, betűrend, ár a cellában, `lowest`/`largest` osztály, gyártónkénti átlag → **K** `pivot_tabla.php`
- **2. Nyertél egy telefont (8p)** – név ≥ 2 szó, e-mail formátum, szín listából, kártyaszám 19 karakter + `XXXX-XXXX-XXXX-XXXX`, hiba a mező mellett, állapottartás, `#success` → **V** `egy_fajlban/`
- **3. Ajándéklista (8p)** – családtag felvétele, lista linkekkel `member.php?id=`, ötlet (active/ready/comments), megjegyzés rejtett mezővel, Complete/Hide gombok, „kész/összes aktív” → **A** `ajandeklista/`
- **4. Receptkövető (8p)** – hűtő munkamenetben, checkbox `checked disabled`, csak az újak a hűtőbe, „Elkészíthető!”, elkészítés → **M** `hutok_receptek/`

## 2022-23 javító (Kéktúra)
- **1. Kéktúra szakaszok (8p)** – óra, meredekség, sebesség számolása; HSL zöld→piros a maximumhoz képest; sebesség min–max skálán fordítva; összegző sor → **K** `szinskala_osszegzes.php`
- **2. Túra regisztrálása (8p)** – név kötelező, táv szám, from/to a `$places` tömbből és nem egyezhetnek, idő `X:XX` (óra ≤ 7, perc < 60), hibák, állapottartás, success → **V** `egy_fajlban/` (+ `RX_TIME`)
- **3. Túraleírások (10p)** – legördülő a `tracks.json`-ból, mentés (társak vesszővel → `explode` tömb), korábbi társak checkboxként (egyedi), két forrás összefésülése, lista szakaszonként csoportosítva, üres szakaszok kihagyása, részletek `nl2br`, szerkesztő oldal → **A** `ajandeklista/` + `storage_pelda/details.php` + `group_by`
- **4. Meglátogatott városok (6p)** – városok a térképen, kezdés Budapest, jelenlegi kék, elérhető lila és kattintható, meglátogatott zöld, gratuláció → **M** `navigacio/`

## 2021-22 évfolyam ZH (cég)
- **1. Projektmenedzsment (8p)** – órarend 9–16, **colspan** összevont cellák, alkalmazott színe, összes óra → **K** `orarend_colspan.php`
- **2. Munkabér (8p)** – GET: név ≥ 2 szó, munkakör kötelező, részleg 3 értékből, bruttó egész > 200000, állapottartás, piros hiba, nettó = 66,5% (SZJA-mentesen 81,5%) → **V** `egy_fajlban/`
- **3. Projektórák (8p)** – legördülő egyedi nevekkel (`array_unique(array_column())`), üres projektnév → lista, új projekt hozzáadása, meglévőnél órák hozzáadása, ≤ 0 → törlés → **A** `szavazas/` + `find_by`
- **4. Belépőkártya (8p)** – kezdés a portán, `?goto=` linkek az elérhető termekre, napló táblázat, „Vissza az előző terembe” → **M** `navigacio/`

## 2021-22 javító
- **1. LEGO alaprajz (8p)** – rács `width × height`, bal felső sarok színezése, **rowspan+colspan** összevonás, 2px keret → **K** `racs_rowspan.php`
- **2. Nyertél egy telefont (8p)** – üres első betöltés, név ≥ 3, kártyaszám 19 kar. és 3 kötőjel, szín 4 opció, CVV 3 számjegy, hibalista, siker szöveg, állapottartás → **V** `egy_fajlban/`
- **3. Legkedvesebb óvónéni (8p)** – legördülő „X csoport”, szavazat módosítása JSON-ben, számlálás `array_count_values` + csökkenő rendezés, „Nem szavazott: X csoport” → **A** `szavazas/`
- **4. Pontozás (8p)** – pontok munkamenetben, ±1, ±8, 0 alá / 8 fölé hibaüzenet, mentés `pontok.json`-ba + nullázás + redirect → **M** `kosar/add.php` (korlátos számláló komment)

## 2021-22 / 1 évfolyam ZH (karácsony)
- **1. Fehér karácsony (8p)** – napok dec. 20–26, napi min/max/átlag, leggyakoribb időjárás (utolsó szó), havas órák száma, `white` osztály (≥ 8 havas óra és negatív átlag), feltételes `snow.js` → **K** `napi_statisztika.php`
- **2. Ünnepi fellépés (8p)** – GET: gyerekszám pozitív egész, annyi név vesszővel, URL formátum, típus `poem/song`, checkbox kötelező, állapottartás, piros hibák, üdvözlet → **V** `egy_fajlban/`
- **3. Ajándéklista (8p)** – családtagok linkekkel, ötletek `new` státusszal, Got it! / Discard! gombok, rendezés ok → new → discarded, „N / M” → **A** `ajandeklista/`
- **4. Bevásárló kosár (8p)** – termékek, kosár munkamenetben darabszámmal, +/-/Delete, 1 alatt törlés → **M** `kosar/`

## 2021-22 / 1 javító (környezetvédelem)
- **1. Közösségi kerékpárok (8p)** – kerületek 1–14, különböző állomások száma, legkorábbi nyitás éve (join idegen kulccsal), 🏆 ha a legkorábbi évben nyílt, átlagos dokkolószám → **K** `napi_statisztika.php` (join komment)
- **2. CO₂ kibocsátás (8p)** – GET: indulás a `$machines` listából, cél ≠ indulás, ár nemnegatív egész, táv pozitív szám, `paid` checkbox, állapottartás, megtakarítás = táv × 0,13 kg → **V** `egy_fajlban/`
- **3. Újrafelhasználási hirdetések (8p)** – csak aktívak listája, új hirdetés `created_at`-tel, link `details.php?id=`, részletek, e-mail küldésre `email2` + `inactive`, szűrés cím/leírás alapján → **A** `storage_pelda/`
- **4. Újrahasznosítási kérdőív (8p)** – varázsló `?page=`, előző/következő feltételesen, válasz munkamenetben, Results → `eval.php`, Refresh AJAX-szal → **M** `hutok_receptek/` (varázsló komment) + **X**

## 2020-21 / 2 évfolyam ZH (LEGO)
- **1. Alaprajz (8p)** – LEGO rács, rowspan/colspan, háttér és keret → **K** `racs_rowspan.php`
- **2. Házhozszállítás (8p)** – GET: szállítócég a tömbből, irányítószám 4 számjegy, utca ≥ 2 szó és utolsó szó `út/utca/tér`, házszám szám, hibalista, szállítási költség kiírása → **V** `egy_fajlban/`
- **3. Építőelemek (8p)** – zacskók és beépített elemek munkamenetben (150/150/150/0), Kivesz/Visszahelyez **AJAX**-szal, hiba ha nincs elég, 150 fölött piros → **X**
- **4. Nyilvántartás (8p)** – új készlet `archived=false`, redirect, lista, archiváltak elrejtése, kép csak ha van URL, archivál link → **A** `storage_pelda/`

## 2020-21 / 2 javító (oltás)
- **1. Oltakozók száma (8p)** – dátumok május 1–31, napi és halmozott oltásszám, `milestone` az 5 milliós átlépésnél, y-koordináták leképezése, SVG vonalgrafikon → **K** `szinskala_osszegzes.php`
- **2. Oltásadminisztráció (8p)** – név ≥ 1 szóköz, TAJ 9 számjegy, vakcina a listából, időpont nem a jövőben (`strtotime` vs `time()`), +1 hónap kiírása, második oltásnál gratuláció → **V** `egy_fajlban/`
- **3. Nyomda (8p)** – két lista (nyomtatott / nem), „Név (TAJ)”, link `details.php?id=`, Nyomtatás gomb csak ha még nem nyomtatott, `printed = true` + redirect → **A** `storage_pelda/`
- **4. Helyben fogyasztás (8p)** – terasz/beltér számláló **AJAX**-szal, 0 alá nem mehet, napló szerveroldali adatokkal → **X**

## 2020-21 / 1 évfolyam ZH (goblinok)
- **1. Időbeosztás** – oszlop = goblin, sor = óra 0–7, tevékenység neve a cellában, nehézség szerinti háttér (≤0,5 zöld, ≤0,8 narancs, >0,8 piros) → **K** `orarend_colspan.php` (variáns) + `class_by_threshold`
- **2. Munkaszervezés** – URL paraméterek: goblinszám pozitív egész, vezető legalább 1 szóköz, rang a rangok listájából és legalább „nagyfőnök”, ásók ≥ goblinok, „Gyorsan megszerezzük a kincset!” ha ≥ 2× → **V** `egy_fajlban/` (`array_search` rang)
- **3. Nyilvántartás (kincsek)** – űrlap, típushelyes mentés (szám, bool), lista, törlés link, létező név → frissítés → **A** `ajandeklista/` + `find_by`
- **4. Goblinkassza** – egyenleg munkamenetben (10g 0s), bevétel/kiadás **AJAX**, 1g = 12s aritmetika, negatív nem lehet, napló → **X** (`api.php` pénznem komment)

## 2020-21 / 1 javító (oktatók)
- **1. Félévzárás (8p)** – kereszttábla oktató × feladattípus, „pontozatlan / összes”, betűrend, százalékos szélességű `.scale` div → **K** `pivot_tabla.php`
- **2. Értékelő szöveg (8p)** – GET: szöveg kötelező, from/to szám 0–100 és from < to, border opcionális, gradient `circle/linear`, legalább 2 szín → **V** `egy_fajlban/`
- **3. Tanárok órái (8p)** – lista `teachers.json`-ból, módosító oldal, mentés + redirect, szűrő linkek (szabad kapacitás / túlterhelt / mind) → **A** `storage_pelda/`
- **4. Értékelőtábla (8p)** – pontok munkamenetben, Save **AJAX**: új Neptun → új sor, meglévő → következő feladat pontja, 4 után semmi → **X**

## 2019-20 évfolyam ZH és javító
- Jogosítvány lejárata (dátumok ellenőrzése, életkor, +10/+5 év, „Lejárt”) → **V** + `PUSKA.md` 4. dátumok
- SVG formák JSON-ből (kör, ellipszis, polyline ≥ 5 ponttal) → **K** `napi_statisztika.php`
- Listaelemek címkékkel, címke törlése kattintásra, név szerkesztése → **A**
- Bináris szám építése 1/0 gombokkal **AJAX** + munkamenet → **X**
- Heti munkaórák (napi összeg, HSL zöld árnyalat, túlóra piros, új rekord űrlappal validálva) → **K** + **V** + **A**
- Dátumkitalálós **AJAX** (JSON + HTTP státuszkód) → **X**
- `word_diff` kimenetéből `<del>` / `<ins>` HTML → **K**

## Csoport ZH minták (gyakorlatvezetőnként eltérhet!)
- SVG elemek generálása (`type` + `params`) → **K** `napi_statisztika.php` (`attrs()`)
- Lista szűrése `?age=` paraméterrel (rossz/üres paraméternél az egész lista) → **K** + `filter_by`
- Diákok mentése űrlapról fájlba hibalistával → **V** + **A**
- Érettségi táblázat OM azonosító szerint rendezve, összegző sor → **K** (`ksort`)
- Vizsgaeredmény űrlap if-else láncokkal, hiba a mező mellett → **V**
- `vizsgazok.json` könyvelése linkkel, statisztika `.txt`-be → **A**
