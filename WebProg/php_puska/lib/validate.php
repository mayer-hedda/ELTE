<?php
/* =====================================================================
 *  VALIDATE – "Űrlapfeldolgozás" (2. / 5. feladat) segédfüggvényei
 * =====================================================================
 *  Használat:  require_once __DIR__ . '/../lib/validate.php';
 *
 *  A ZH-ban MINDIG szerveroldali (PHP) ellenőrzés kell, a HTML
 *  required/type="email" NEM elég (sőt, az automata teszt meg is kerüli).
 *
 *  Minden is_*() függvény STRINGET vár (ami a $_GET / $_POST-ból jön),
 *  és true/false-t ad vissza. A hibaüzenetet TE írod mellé.
 * ===================================================================== */


/* ---------------------------------------------------------------------
 * input() – a bejövő adat kiolvasása, levágott szóközökkel
 *   $title = input($_POST, 'title');      // nincs ilyen → ''
 * ------------------------------------------------------------------- */
function input(array $src, string $key): string {
    $v = $src[$key] ?? '';
    return is_string($v) ? trim($v) : '';
}

/* Elküldték-e az űrlapot? (első betöltéskor NEM szabad hibát kiírni!)
 *   POST:  if (is_submitted($_POST)) ...
 *   GET:   if (is_submitted($_GET))  ...   (GET-es űrlapnál: van-e paraméter)
 */
function is_submitted(array $src): bool {
    return count($src) > 0;
}


/* ===================== SZÖVEG ===================== */

/* Kitöltött-e (nem üres a trim után)?  '0' is kitöltöttnek számít! */
function is_filled(string $v): bool { return $v !== ''; }

/* Legalább $n karakter (ékezetes betű = 1 karakter → mb_strlen) */
function min_len(string $v, int $n): bool { return mb_strlen($v) >= $n; }

/* Pontosan $n karakter */
function exact_len(string $v, int $n): bool { return mb_strlen($v) === $n; }

/* Legalább $n szóból áll (szóközzel elválasztva)  pl. teljes név: word_count($v) >= 2 */
function word_count(string $v): int {
    return count(preg_split('/\s+/', trim($v), -1, PREG_SPLIT_NO_EMPTY));
}

/* Tartalmazza-e a részszöveget  pl. ' - ' a címben */
function contains(string $v, string $needle): bool { return str_contains($v, $needle); }

/* Utolsó szó  pl. "Snuch Nawdow nagyfőnök" → "nagyfőnök",  "Fő utca" → "utca" */
function last_word(string $v): string {
    $parts = preg_split('/\s+/', trim($v));
    return end($parts);
}


/* ===================== SZÁMOK ===================== */

/* Egész szám?  "12" ✔  "-3" ✔  "12.5" ✘  "abc" ✘  "" ✘
 * (filter_var a "0"-t is jól kezeli, ha !== false-szal vizsgáljuk!)
 */
function is_int_str(string $v): bool {
    return filter_var($v, FILTER_VALIDATE_INT) !== false;
}

/* Szám (egész vagy tört)?  "3.14" ✔  "5" ✔  "1e3" ✔  "abc" ✘
 * Ha a vesszőt is el kell fogadni: str_replace(',', '.', $v)
 */
function is_num_str(string $v): bool {
    return filter_var($v, FILTER_VALIDATE_FLOAT) !== false;
}

/* Intervallumban van-e (határokat is beleértve) */
function in_range($v, $min, $max): bool { return $v >= $min && $v <= $max; }


/* ===================== LISTA / FORMÁTUM ===================== */

/* Megengedett értékek egyike?  (legördülő, rádiógomb – a kliens bármit küldhet!)
 *   in_list($colour, ['black','white','gold'])
 *   Ha a lista egy asszociatív tömb KULCSAI: in_list($v, array_keys($nations))
 */
function in_list(string $v, array $allowed): bool { return in_array($v, $allowed, true); }

/* Reguláris kifejezés illeszkedik-e (TELJES szövegre: ^...$ kell bele!) */
function matches(string $v, string $regex): bool { return preg_match($regex, $v) === 1; }

/* Gyakori regex minták – másold ki, ami kell: */
const RX_CARD     = '/^\d{4}-\d{4}-\d{4}-\d{4}$/';  // XXXX-XXXX-XXXX-XXXX
const RX_DIGITS_3 = '/^\d{3}$/';                   // pontosan 3 számjegy (CVV)
const RX_POSTAL   = '/^\d{4}$/';                   // 4 jegyű irányítószám
const RX_TAJ      = '/^\d{9}$/';                   // 9 számjegy
const RX_TIME     = '/^(\d):(\d\d)$/';             // X:XX  → $m[1] óra, $m[2] perc
const RX_HEX      = '/^[0-9a-f]+$/';               // csak 0-9 és a-f
const RX_ID       = '/^[a-z0-9]+$/';               // angol kisbetű + szám

function is_email(string $v): bool { return filter_var($v, FILTER_VALIDATE_EMAIL) !== false; }
function is_url(string $v): bool   { return filter_var($v, FILTER_VALIDATE_URL) !== false; }

/* Érvényes dátum adott formátumban?  is_date('2024-05-01') (input type="date" így küldi) */
function is_date(string $v, string $format = 'Y-m-d'): bool {
    $d = DateTime::createFromFormat($format, $v);
    return $d && $d->format($format) === $v;
}


/* =====================================================================
 *  ÁLLAPOTTARTÁS – a beküldött értékek visszaírása az űrlapba
 *  (ezek a $_POST / $_GET helyett a $src tömböt nézik)
 * ===================================================================== */

/* Szöveges mező:  <input name="title" value="<?= old($_POST, 'title') ?>"> */
function old(array $src, string $key): string {
    return htmlspecialchars($src[$key] ?? '', ENT_QUOTES, 'UTF-8');
}

/* Rádiógomb / checkbox:  <input type="radio" name="c" value="yes" <?= checked($_POST, 'c', 'yes') ?>> */
function checked(array $src, string $key, string $value = 'on'): string {
    $v = $src[$key] ?? null;
    if (is_array($v)) return in_array($value, $v) ? 'checked' : '';  // name="x[]" esetén
    return ($v === $value) ? 'checked' : '';
}

/* Legördülő:  <option value="HUN" <?= selected($_POST, 'nation', 'HUN') ?>> */
function selected(array $src, string $key, string $value): string {
    return (($src[$key] ?? null) === $value) ? 'selected' : '';
}

/* Hibaüzenet a mező mellett:  <?= err($errors, 'title') ?> */
function err(array $errors, string $key): string {
    return isset($errors[$key])
        ? '<span class="error" style="color:red">' . htmlspecialchars($errors[$key]) . '</span>'
        : '';
}
