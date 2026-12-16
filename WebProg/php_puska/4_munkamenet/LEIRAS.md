# 4. típus – Munkamenet ($_SESSION)

**Hol szokott lenni:** régen a 4. feladat (2019–2023). A 2024-25-ös évfolyam ZH-ban külön feladatként nem volt, de a `check.php` minta munkamenetet használ, és az előadás anyaga (11.) → **számíts rá**.

**Mi a munkamenet?** Egy szerveroldali tömb (`$_SESSION`), ami oldalbetöltések között megmarad ugyanannál a böngészőnél. Fájlba mentés nélkül „emlékszik”.

## Mik szoktak benne lenni

| Feladat | Mit kellett |
|---|---|
| Receptkövető (22-23) | hűtő tartalma munkamenetben, checkbox `checked disabled` ha már bent van, csak az újakat betenni, „Elkészíthető!”, elkészítés = kivétel |
| Meglátogatott városok (22-23 jav.) | kezdőhely Budapest, elérhető városok kattinthatók, színezés (jelenlegi/elérhető/meglátogatott), gratuláció ha mindenhol jártunk |
| Belépőkártya (21-22) | kezdőhely a porta, `?goto=aula` linkek, napló táblázat (honnan/hová/mikor), „Vissza az előző terembe” link |
| Pontozás (21-22 jav.) | pontok feladatonként munkamenetben, +1/-1/+8/-8 gombok, 0 alá / 8 fölé hibaüzenet, mentés fájlba + nullázás |
| Bevásárló kosár (21-22) | kosár `[id => darab]`, add/+/-/delete linkek, 1 alá → törlés |
| Újrahasznosítási kérdőív (21-22 jav.) | varázsló `?page=N`, válasz mentése, előző/következő link feltételesen, eredmény oldal |
| Építőelemek, Helyben fogyasztás, Goblinkassza (20-21) | számlálók munkamenetben **AJAX-szal** → lásd `5_ajax_fetch` |

## A minták

- `kosar/` – kosár `[id => darab]` szerkezettel, külön `add.php` / `remove.php`, korlátos számláló variáns kommentben
- `navigacio/` – mozgás gráfban: kezdőhely, elérhető helyek, napló, vissza link, meglátogatott helyek, színezés, gratuláció
- `hutok_receptek/` – checkbox-lista + munkamenet (checked/disabled), `array_diff`, varázsló vázlat

## Recept

```php
<?php
session_start();                              // 1. sor! minden fájlban, ami session-t használ
$_SESSION['cart'] ??= [];                     // kezdőérték, CSAK ha még nincs
if (isset($_GET['add'])) {                    // módosítás
    $_SESSION['cart'][$_GET['add']] = ($_SESSION['cart'][$_GET['add']] ?? 0) + 1;
    header('Location: index.php'); exit();    // ?add= eltüntetése az URL-ből
}
$cart = $_SESSION['cart'];                    // kiíráshoz
```

## Buktatók

- **„Ha még nem létezik a munkamenet, akkor…”** = `if (!isset($_SESSION['x']))`. **Nem** minden betöltéskor nullázod!
- `session_start()` előtt **semmi kimenet** (HTML, echo, üres sor) – különben „headers already sent” hiba.
- Új böngészőfül = ugyanaz a munkamenet. Teszteléshez: inkognitó ablak, vagy egy `?reset=1` link: `session_destroy()`.
- URL-ből jövő értéket (`?goto=X`) **mindig ellenőrizd** (tényleg elérhető-e innen, létező termék-e).
- Napló utolsó eleme: `end($log)` vagy `$log[count($log) - 1]`.
- Halmaz (meglátogatott helyek): hozzáadás előtt `if (!in_array($x, $set))`, vagy kulcsként tárold: `$_SESSION['visited'][$x] = true`.
