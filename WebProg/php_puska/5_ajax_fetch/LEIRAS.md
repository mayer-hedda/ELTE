# 5. típus – AJAX / fetch + PHP (+ munkamenet)

**Hol szokott lenni:** a 2019–2022 közötti ZH-k 4. feladatában (vagy egy részfeladatban, pl. „Refresh gomb AJAX-szal”). A 2024-25-ös ZH-ban **nem volt** (ott kifejezetten „ne használj JavaScriptet a PHP feladatokban”), de az előadás anyaga (12.), szóval jó, ha van hozzá mintád.

## Mik szoktak benne lenni

| Feladat | Mit kellett |
|---|---|
| Helyben fogyasztás (20-21 jav.) | +1/-1 gombok, 0 alá nem mehet (szerver dönt), hibaüzenet `#error`-ba, napló táblázat szerveroldali adatokkal, hibás művelet ne kerüljön a naplóba |
| Építőelemek (20-21) | zacskók ↔ beépített elemek mozgatása, nem lehet több, mint amennyi van, 150 fölött piros |
| Goblinkassza (20-21) | egyenleg arany/ezüst (1g = 12s), bevétel/kiadás, negatív nem lehet, napló, változatlan egyenlegnél nincs új sor |
| Értékelőtábla (20-21 jav.) | táblázat munkamenetből, új Neptun → új sor, meglévő → következő feladat pontja |
| Kérdőív eval (21-22 jav.) | „Refresh” gomb AJAX-szal frissíti az eredményt |
| Bináris szám (19-20) | 1/0 gombok, munkamenetben épül a szám, válasz: bináris + decimális |
| Dátumkitalálós (19-20 jav.) | véletlen dátum munkamenetben, válasz JSON + HTTP státuszkód |

## A minta

- `index.php` – első betöltéskor PHP írja ki az állapotot, gombok `fetch`-csel hívják az API-t, a választ JS írja ki
- `api.php` – munkamenet módosítása, ellenőrzés, JSON válasz, `http_response_code`, variánsok kommentben

## A lényeg 3 lépésben

```js
const fd = new FormData();  fd.append('place', 'terrace');           // 1) küldés
const data = await (await fetch('api.php', {method:'POST', body:fd})).json();  // 2) válasz
document.querySelector('#out').innerText = data.value;                 // 3) kiírás
```

```php
header('Content-Type: application/json');   // api.php
echo json_encode(['success' => true, 'value' => 42]);
```

## Buktatók

- Az `api.php`-ban **ne legyen HTML** és ne legyen semmi kiírva a `json_encode` előtt (még `var_dump` se) → elrontja a JSON-t. Hibakereséshez: böngésző F12 → Network fül → válasz.
- Az `api.php`-ban is kell `session_start()`!
- Az első betöltéskori állapotot (pl. meglévő napló) **PHP** írja ki, nem JS.
- „Csak a kiírást végezd JS-ben” → a JS ne számoljon semmit, mindent a szerver válaszából vegyen.
