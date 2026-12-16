# PHP ZH puska – Webprogramozás (ELTE IK)

A Canvas kurzusban lévő **összes PHP minta ZH** alapján (2019–2025, évfolyam + javító + csoport ZH-k, 2024-25-ös kiinduló csomagok és megoldás).

## Hogyan használd

1. **Először olvasd el a `PUSKA.md`-t** – ez a fő cheatsheet: szintaxis, tömbfüggvények, validálás, JSON, session, AJAX, buktatók, leadás előtti ellenőrzőlista.
2. A ZH-ban nézd meg, melyik típusú a feladat (lásd a táblázatot lent), és nyisd meg a hozzá tartozó mappát:
   - `LEIRAS.md` = mik szoktak lenni ebben a feladattípusban + recept + buktatók
   - `*.php` = **futtatható, kommentelt minta**, amit átírhatsz
3. A `lib/` mappában vannak az **általános függvények** az ismétlődő részekre. Másold be a feladat mappájába (`require_once 'array_helpers.php';`), vagy csak a kellő függvényt a fájl tetejére.
4. `KORABBI_ZH_FELADATOK.md` = minden régi ZH minden feladata 1-2 sorban + melyik minta kell hozzá.

## Melyik feladathoz mit nyiss meg?

| Ha a feladatban ezt látod… | Típus | Nyisd meg |
|---|---|---|
| „Az `index.php`-ban lévő `$tömb` alapján jelenítsd meg / generálj táblázatot / kártyákat” | Kimenetgenerálás | `1_kimenetgeneralas/` |
| „Validáld az űrlapot szerveroldalon”, „állapottartó”, „`success` div” | Űrlap validálás | `2_urlap_validacio/` |
| „Az adatokat fájlban kell tárolni”, „Storage osztály”, „listázd / vegyél fel / törölj” | Adattárolás | `3_adattarolas/` |
| „munkamenetben tárold”, „ha még nincs munkamenet…” | Munkamenet | `4_munkamenet/` |
| „AJAX/fetch segítségével, az oldal újratöltése nélkül” | AJAX | `5_ajax_fetch/` |

## Mappaszerkezet

```
PHP_ZH_puska/
├── README.md                    ← ez a fájl
├── PUSKA.md                     ← A FŐ CHEATSHEET
├── KORABBI_ZH_FELADATOK.md      ← régi ZH feladatok röviden + melyik minta
├── lib/                         ← általános, újrahasználható függvények
│   ├── array_helpers.php        ← kimenetgeneráláshoz (rendezés, csoportosítás, pivot, colspan, színskála…)
│   ├── validate.php             ← validáláshoz + állapottartáshoz (old, checked, selected, err)
│   ├── json_store.php           ← JSON fájl: load/save/add/update/delete + redirect
│   ├── storage.php              ← az órai Storage osztály, magyar kommentekkel, javítva
│   └── session_helpers.php      ← munkamenet: init, reset, flash
├── 1_kimenetgeneralas/          ← kártyák, kereszttábla, colspan, rowspan, színskála, statisztika, SVG
├── 2_urlap_validacio/           ← egy fájlban / külön check.php + session
├── 3_adattarolas/               ← ajándéklista (JSON), szavazás (save/delete), Storage példa
├── 4_munkamenet/                ← kosár, navigáció + napló, hűtő/receptek checkbox-szal
└── 5_ajax_fetch/                ← számláló AJAX-szal, JSON API
```

## Minták kipróbálása

A puska gyökérmappájában:

```
php -S localhost:8000
```

majd böngészőben pl. `http://localhost:8000/1_kimenetgeneralas/kartyak.php` vagy `http://localhost:8000/3_adattarolas/ajandeklista/`.

## Fontos a ZH-ról (a Canvas „ZH tudnivalók” oldal szerint)

- ZH módban csak a **ZH rendszerbe előre feltöltött segédanyagok**, az előadás diái és a PHP / MDN dokumentáció használható → **ezt a zipet töltsd fel előre** a ZH rendszerbe.
- Mesterséges intelligencia és VS Code AI bővítmények **tilosak** a ZH alatt.
- A pontozást **automata tesztek** végzik (ExamAssistant lokálisan is futtatja) → id-k, class-ok, mezőnevek pontosan egyezzenek.
- A tapasztalat szerint a sok feltöltött kód lassít, ha keresgélni kell → ezért van minden téma **egy helyen** a `PUSKA.md`-ben, és a minták rövidek, egy témára fókuszálnak.
