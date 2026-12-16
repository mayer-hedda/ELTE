# 1. típus – Kimenetgenerálás (tömbből HTML)

**Hol szokott lenni:** mindig az első PHP feladat (régen „1. feladat”, 2024-25-ben „4. feladat”). Kb. 8–10 pont.

**Mit kapsz:** az `index.php` tetején (vagy egy `data.php` / `*_array.php` / `*_object.php` fájlban) egy PHP tömböt, és egy statikus HTML mintát (beégetett kártyák, táblázat). A beégetett részt kell `foreach`-csel legenerálni, a végén a beégetett elemeket **töröld ki**.

## Mik szoktak benne lenni (régi ZH-kból)

| Feladat | Mit kellett csinálni |
|---|---|
| Szaloncukrok (22-23) | kereszttábla: fejléc = különböző típusok, sorok = gyártók, betűrend, cellában ár, legolcsóbb/legdrágább osztály, átlag oszlop |
| Kéktúra (22-23 jav.) | számolt oszlopok (perc→óra, táv/idő), HSL színskála a maximumhoz képest, min–max skála, összegző sor |
| Projektmenedzsment (21-22) | órarend, **colspan** összevont cellák, színezés, összes óra |
| LEGO alaprajz (20-21, 21-22 jav.) | 2D rács, **rowspan+colspan**, háttérszín, keret |
| Fehér karácsony (21-22) | napokra csoportosítás, min/max/átlag, leggyakoribb szó, `snow`-ra végződők száma, `white` osztály, feltételes `<script>` |
| Kerékpárok (21-22 jav.) | két tömb összekapcsolása idegen kulccsal, különböző id-k száma kerületenként, legkorábbi év, 🏆 ikon |
| Oltakozók (20-21 jav.) | halmozott összeg, „először lépi át az 5 milliót” sor, SVG vonalgrafikon y-leképezéssel |
| Goblin időbeosztás (20-21) | oszlop = goblin, sor = óra, cellában tevékenység neve, nehézség szerinti háttérszín |
| Félévzárás (20-21 jav.) | kereszttábla „N / M” értékekkel, százalékos szélességű div |
| Döntő (24-25) | kártyák, osztály a bejutás módjával, szótár (big5→Big5), darabszámok, ABC rendezés |
| Videók adatai PHP (24-25) | kártyák linkkel (új lapon), kép az id alapján, nézettség szerinti osztály, ABC rendezés |
| Csoport ZH | SVG elemek tömbből (`type` = tag, `params` = attribútumok), lista szűrése `?age=` paraméterrel |

## Melyik minta mire való

- `kartyak.php` – kártyák, osztályok, szótár, darabszámok, rendezés (**legfrissebb ZH formátum**)
- `pivot_tabla.php` – kereszttábla, egyedi értékek, min/max kiemelés, átlag, N/M
- `orarend_colspan.php` – összevont cellák egy sorban (colspan)
- `racs_rowspan.php` – 2D rács rowspan+colspannel
- `szinskala_osszegzes.php` – számolt mezők, HSL színezés, összegző sor, halmozott összeg, SVG grafikon
- `napi_statisztika.php` – csoportosítás, statisztika, leggyakoribb, join, SVG alakzatok

## Általános recept

1. **Nézd meg az adatszerkezetet!** `echo '<pre>'; var_dump($data); echo '</pre>';` – tömb vagy objektum? (`$x['a']` vagy `$x->a`)
2. **Logika a HTML előtt**, a fájl tetején: rendezés, számolások, összesítések → változókba.
3. **HTML-ben csak kiírás**: `foreach (...): ?> ... <?php endforeach`, `<?= $valtozo ?>`.
4. A tesztek **id-kra és class-okra** keresnek → pontosan azokat használd, amik a mintában vannak.

## Leggyakoribb buktatók

- `foreach ($arr as &$x)` után **`unset($x)`**, különben a következő foreach elrontja az utolsó elemet.
- `usort` eldobja a kulcsokat! Ha kellenek (pl. id => rekord), használj `uasort`-ot.
- `sort()` csak sima értékekre jó, rekordokra `usort`.
- `asort` / `arsort`: érték szerint rendez, kulcsot megtartja. `ksort`: kulcs szerint.
- Üres tömbre a `min()` / `max()` hibát dob → előtte `count()` vagy `?:`.
- Osztás előtt ellenőrizd, hogy a nevező nem 0.
- Több osztály: `class="card <?= $a ?> <?= $b ?>"` – szóközzel.
