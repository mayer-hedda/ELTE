# 2. típus – Űrlap validálás (szerveroldalon)

**Hol szokott lenni:** mindig a második PHP feladat (régen „2. feladat”, 2024-25-ben „5. feladat”). Kb. 8–14 pont, sok kis 1 pontos részfeladat → **könnyű pontok**!

**Mit kapsz:** egy kész HTML űrlapot. Neked kell PHP-ban ellenőrizni a mezőket, hibát kiírni, az űrlapot állapottartóvá tenni, és sikernél megjeleníteni egy `#success` elemet.

## Mik szoktak benne lenni

**Minden ZH-ban szerepel:**
- „kitöltése kötelező” → `input(...) === ''`
- **hibaüzenet** a mező mellett (pirossal) VAGY listában (`#errors`) – a feladat megmondja
- **állapottartó** űrlap (beküldött érték visszaírása) – text: `value`, select: `selected`, radio/checkbox: `checked`
- `#success` div **csak** ha elküldték és nincs hiba (első betöltéskor se hiba, se success!)

**Tipikus szabályok** (mind megvan a `lib/validate.php`-ban):

| Szabály (példa a ZH-ból) | Megoldás |
|---|---|
| legalább 2 szóból áll (teljes név) | `word_count($v) >= 2` |
| legalább 3 / 5 karakter | `min_len($v, 3)` |
| pontosan 19 karakter | `exact_len($v, 19)` |
| `XXXX-XXXX-XXXX-XXXX` formátum | `matches($v, '/^\d{4}-\d{4}-\d{4}-\d{4}$/')` |
| pontosan 3 kötőjel | `substr_count($v, '-') === 3` |
| tartalmaz ` - ` részt | `str_contains($v, ' - ')` |
| e-mail / URL formátum | `is_email($v)`, `is_url($v)` |
| egész szám (nem tört, nem szöveg) | `is_int_str($v)` |
| (tört) szám | `is_num_str($v)` |
| pozitív / ≥ 1956 / 0 és 100 között | `(int)$v > 0`, `in_range($v, 0, 100)` |
| csak a megadott értékek (select, radio) | `in_list($v, ['black','white'])` |
| értéke benne van egy adott tömbben (`$places`, `$nations`) | `in_list($v, $places)` / `array_keys($nations)` |
| két mező nem egyezhet / from < to | ha mindkettő jó volt: `$data['from'] !== $data['to']` |
| X:XX idő, óra ≤ 7, perc < 60 | `preg_match('/^(\d):(\d\d)$/', $v, $m)` + `$m[1] <= 7 && $m[2] < 60` |
| utolsó szó csak `út/utca/tér` | `in_list(last_word($v), ['út','utca','tér'])` |
| rang legalább „nagyfőnök” | `array_search($rang, $rangok) >= array_search('nagyfőnök', $rangok)` |
| N darab név vesszővel elválasztva | `count(array_filter(array_map('trim', explode(',', $v)))) === $n` |
| checkbox kötelező bejelölni | `isset($_GET['ready'])` (bejelöletlen checkbox **nem küldődik el**) |
| feltételesen kötelező (ha kézi ID = yes) | `if ($manual === 'yes') { ... }` |
| ID még nem létezik | `!in_array($id, $existingIds)` vagy `!isset($data[$id])` |
| dátum nem lehet a jövőben | `strtotime($v) <= time()` |
| dátum + 1 hónap | `date('Y-m-d', strtotime($v . ' +1 month'))` |
| eredmény számolása sikernél (nettó bér 66,5%) | `if ($success) $net = $gross * 0.665;` |

## A két minta

- `egy_fajlban/index.php` – **minden egy fájlban** (POST vagy GET), hibák a mezők mellett + lista változat. **Ezt használd alapból.**
- `check_es_session/` – az űrlap egy külön `check.php`-ba küld, az a munkamenetbe teszi a hibákat és visszairányít (2024-25-ös kiinduló csomag így nézett ki: üres `check.php`).

## Recept

```php
$errors = [];
if (count($_GET) > 0) {               // ← csak ha elküldték!
    $v = trim($_GET['name'] ?? '');
    if ($v === '')                $errors['name'] = 'Kötelező!';
    elseif (word_count($v) < 2)   $errors['name'] = 'Legalább 2 szó!';
    // ... minden mezőre ugyanígy if / elseif lánc
}
$success = count($_GET) > 0 && count($errors) === 0;
```

## Buktatók

- `empty("0")` **igaz**! Ezért ne `empty()`-vel vizsgáld a kitöltöttséget, hanem `trim($v) === ''`-vel. (Tipp a ZH-ból: „ellenőrizd, hogy 0-ra ne adjon hibajelzést”.)
- `is_numeric("12.5")` igaz → egész számhoz `filter_var($v, FILTER_VALIDATE_INT) !== false`.
- `filter_var("0", FILTER_VALIDATE_INT)` értéke `0` → **`!== false`** -szal hasonlíts, ne `if (!filter_var(...))`-szal!
- Ha egy mező már hibás, a ráépülő szabályt (pl. „N név” amikor N hibás) **ne** vizsgáld → `elseif` / `isset($errors[...])`.
- Az automata teszt **egyenesen URL-lel** küld rossz értékeket (pl. `?nation=XXX`) → a select/radio értékét is ellenőrizni kell!
- Az `#errors` / `#success` divet ne CSS-sel rejtsd el, hanem `<?php if (...): ?>`-val **ne is generáld**.
- Ha „teljes pont csak akkor jár, ha a hiba ki is íródik” → minden szabályhoz legyen külön üzenet.
