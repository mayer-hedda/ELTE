# 3. típus – Adattárolás fájlban (JSON, „CRUD”)

**Hol szokott lenni:** régen a 3. feladat, 2024-25-ben a „6. feladat”. Kb. 8–14 pont. Itt **validálni általában NEM kell** (a feladat kiírja: „feltételezzük a helyes kitöltést”).

**CRUD** = Create (új), Read (lista, részletek), Update (módosítás), Delete (törlés).

## Mik szoktak benne lenni

| Feladat | Mit kellett |
|---|---|
| Ajándéklista (22-23, 21-22) | családtag felvétele, lista linkekkel (`member.php?id=`), részletező oldal, ötlet hozzáadása alapértékekkel, megjegyzés rejtett mezővel, gombok státuszváltásra, „kész / összes” számláló |
| Túraleírások (22-23 jav.) | legördülő feltöltése JSON-ből, mentés (vesszős szöveg → tömb `explode`), egyedi nevek checkboxként, csoportosítás szakaszonként, részletek `nl2br`, szerkesztő oldal |
| Projektórák (21-22) | legördülő egyedi nevekkel, hozzáadás vagy meglévő növelése, ≤0 esetén törlés |
| Óvónéni szavazás (21-22 jav.) | legördülő a csoportokból, szavazat módosítása, számlálás `array_count_values`, csökkenő rendezés |
| Ajándéklista státusszal (21-22) | ötlet `new` státusszal, „Got it!” / „Discard!” gomb, rendezés státusz szerint, N / M |
| Újrafelh. hirdetések (21-22 jav.) | lista csak aktívak, új hirdetés `created_at` dátummal, részletek, módosítás (`email2`, `inactive`), szűrés szövegre |
| LEGO nyilvántartás (20-21) | új készlet `archived=false`, lista, archivált ne látsszon, kép csak ha van URL, archivál link |
| Nyomda (20-21 jav.) | két lista (nyomtatott / nem), részletek, „Nyomtatás” gomb csak ha még nincs |
| Kincsek (20-21) | típushelyes mentés (szám, bool), lista, törlés link, létező név → frissítés |
| Tanárok órái (20-21 jav.) | lista, módosító oldal, szűrő linkek (`?filter=free`) |
| Szavazás (24-25) | mentés, lista, törlés, pontok összesítése, csökkenő rendezés |
| Országok (24-25) | két oszlop (van / nincs ország), hozzárendelés űrlappal, törlés (mező kiürítése), legördülőből kiszűrés, rendezés |

## A minták

- `ajandeklista/` – **sima JSON függvényekkel** (`lib/json_store.php`): lista, felvétel, részletező oldal, több űrlap egy oldalon, rejtett mező, státuszgombok, számláló. **Ez a leggyakoribb feladattípus.**
- `szavazas/` – külön `save.php` / `delete.php`, összesítés, rendezés.
- `storage_pelda/` – ugyanez a **Storage osztállyal** (`lib/storage.php`): szűrés, archiválás, részletek + szerkesztés, dátum.

## Recept

```php
// 1) FELDOLGOZÁS (a fájl tetején, MINDEN kiírás előtt)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    add_record('data.json', ['name' => $_POST['name'], 'done' => false]);
    redirect('index.php');                  // ← mindig irányíts át mentés után
}
// 2) BEOLVASÁS
$items = load_json('data.json');
// 3) KIÍRÁS
foreach ($items as $id => $item) { ... <a href="details.php?id=<?= $id ?>"> ... }
```

## Hasznos trükkök

- **Egyedi nevek** egy legördülőhöz: `array_unique(array_column($data, 'name'))`
- **Vesszős szöveg → tömb**: `array_filter(array_map('trim', explode(',', $text)))` (az `array_filter` kiszedi az üreseket – az `explode('', ...)` üres szövegre `['']`-t ad!)
- **Checkbox-lista** (több érték): `name="friends[]"` → `$_POST['friends']` egy tömb (ha semmi nincs bejelölve: nincs is ilyen kulcs → `?? []`)
- **Két forrás összefésülése**: `array_unique(array_merge($fromCheckbox, $fromText))`
- **Melyik gombot nyomták?** Adj a gomboknak különböző `name`-et: `isset($_POST['complete'])`
- **Melyik rekordhoz tartozik az űrlap?** `<input type="hidden" name="id" value="...">`
- **Létezik már név szerint?** `find_by($data, 'name', $name)` → ha igen: update, ha nem: add
- **Szűrő linkek**: `<a href="?filter=free">`, majd `$_GET['filter'] ?? 'all'` alapján `array_filter`
- **Típushelyes mentés**: `(int)$_POST['value']`, `$_POST['keep'] === 'yes'` (bool), különben mindent stringként ment!
- **Dátum**: `date('Y.m.d. G:i:s')`, `date('Y-m-d')`

## Buktatók

- **A JSON fájlnak írhatónak kell lennie.** Ha nincs ilyen fájl, a `file_get_contents` hibát dob → hozd létre `{}` tartalommal.
- `json_decode($s, true)` → tömb (`$x['a']`), `json_decode($s)` → objektum (`$x->a`). Döntsd el, és tartsd magad hozzá!
- Üres JSON objektum `{}` tömbként dekódolva `[]` → visszamentve `[]` lesz. Ez nem baj.
- `header('Location: ...')` előtt **nem lehet kimenet** (még egy szóköz vagy üres sor sem a `<?php` előtt). Utána **`exit()`**.
- Storage `findAll(['x' => $v])` **szigorú** (`===`): a `$_GET`-ből jövő `"5"` nem egyenlő az `5`-tel.
- Storage `update($id, $rekord)` a **teljes** rekordot cseréli → előbb `findById`, módosítsd, aztán `update`.
