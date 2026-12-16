<?php
/* =====================================================================
 *  MINTA: ŰRLAP VALIDÁLÁS EGY FÁJLBAN  (a leggyakoribb ZH-forma)
 *  "Nyertél egy telefont", "Munkabér", "Ünnepi fellépés", "CO2", "Új zeneszám"...
 * =====================================================================
 *  Felépítés (ezt jegyezd meg!):
 *    1) $errors = [], $data = []
 *    2) HA elküldték az űrlapot → mezőnként if / elseif lánc → $errors['mezo'] = 'üzenet'
 *    3) $success = elküldték ÉS nincs hiba
 *    4) HTML: value="<?= old(...) ?>" (állapottartás), hiba a mező mellett, success div feltételesen
 *
 *  GET-es űrlapnál: cseréld a $_POST-ot $_GET-re és a method="post"-ot töröld (alapból GET).
 * ===================================================================== */
require_once __DIR__ . '/../../lib/validate.php';

$src = $_POST;                 // ← GET-es feladatnál: $src = $_GET;
$errors = [];
$data = [];                    // a már ellenőrzött, átalakított (int, float) értékek
$existingIds = ['a1b2', 'ff00'];          // pl. a JSON-ból: array_keys(load_json('data.json'))
$colours = ['black', 'white', 'gold', 'pink', 'blue'];

if (is_submitted($src)) {

    // --- fullname: kötelező, legalább 2 szó ---
    $v = input($src, 'fullname');
    if (!is_filled($v))           $errors['fullname'] = 'A név megadása kötelező!';
    elseif (word_count($v) < 2)   $errors['fullname'] = 'A név legalább két szóból álljon!';
    else                          $data['fullname'] = $v;

    // --- email: kötelező, formátum ---
    $v = input($src, 'email');
    if (!is_filled($v))           $errors['email'] = 'Az e-mail megadása kötelező!';
    elseif (!is_email($v))        $errors['email'] = 'Hibás e-mail formátum!';
    else                          $data['email'] = $v;

    // --- colour: kötelező, csak a megadott értékek egyike (legördülő) ---
    $v = input($src, 'colour');
    if (!is_filled($v))              $errors['colour'] = 'A szín kiválasztása kötelező!';
    elseif (!in_list($v, $colours))  $errors['colour'] = 'Ismeretlen szín!';
    else                             $data['colour'] = $v;

    // --- cardnumber: pontosan 19 karakter, XXXX-XXXX-XXXX-XXXX ---
    $v = input($src, 'cardnumber');
    if (!is_filled($v))              $errors['cardnumber'] = 'A kártyaszám kötelező!';
    elseif (!exact_len($v, 19))      $errors['cardnumber'] = 'A kártyaszám pontosan 19 karakter!';
    elseif (!matches($v, RX_CARD))   $errors['cardnumber'] = 'Formátum: XXXX-XXXX-XXXX-XXXX!';
    else                             $data['cardnumber'] = $v;
    // variáns: "pontosan 3 kötőjel":  substr_count($v, '-') === 3

    // --- year: egész szám, legalább 1956 ---
    $v = input($src, 'year');
    if (!is_filled($v))              $errors['year'] = 'Az év megadása kötelező!';
    elseif (!is_int_str($v))         $errors['year'] = 'Az év csak egész szám lehet!';
    elseif ((int)$v < 1956)          $errors['year'] = 'A legkorábbi év 1956!';
    else                             $data['year'] = (int)$v;     // típushelyesen!

    // --- views: (tört) szám, legalább 0.01 ---
    $v = input($src, 'views');
    if (!is_filled($v))              $errors['views'] = 'A nézettség kötelező!';
    elseif (!is_num_str($v))         $errors['views'] = 'A nézettség csak szám lehet!';
    elseif ((float)$v < 0.01)        $errors['views'] = 'Minimum 0.01!';
    else                             $data['views'] = (float)$v;

    // --- manualid (rádió): csak yes/no;  id: FELTÉTELESEN kötelező ---
    $manual = input($src, 'manualid');
    if (!is_filled($manual))                   $errors['manualid'] = 'Válassz Kézi ID opciót!';
    elseif (!in_list($manual, ['yes', 'no']))  $errors['manualid'] = 'Ismeretlen "Kézi ID" érték!';

    $id = input($src, 'id');
    if ($manual === 'yes') {
        if (!is_filled($id))                   $errors['id'] = 'Kézi ID esetén az ID kötelező!';
        elseif (in_array($id, $existingIds))   $errors['id'] = 'Az ID már létezik!';
        elseif (!matches($id, RX_HEX))         $errors['id'] = 'Csak 0-9 és a-f karakterek!';
        else                                   $data['id'] = $id;
    }

    // --- ready (checkbox): kötelező bejelölni. Bejelöletlen checkbox NEM küldődik el! ---
    if (!isset($src['ready']))       $errors['ready'] = 'Kötelező bejelölni!';

    // --- két mező kapcsolata (pl. from != to, from < to) ---
    // if (!isset($errors['from']) && !isset($errors['to']) && $data['from'] === $data['to'])
    //     $errors['to'] = 'A kezdő- és célpont nem egyezhet!';
}

$success = is_submitted($src) && count($errors) === 0;
// itt lehetne menteni:  if ($success) { add_record('data.json', $data); redirect('index.php'); }
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Validálás</title>
    <style> .error { color: red; } label { display: block; margin: 4px 0; } </style>
</head>
<body>
<!-- novalidate: a böngésző ne ellenőrizzen, hadd lássuk a PHP hibáit tesztelés közben -->
<form action="" method="post" novalidate>
    <label>Név: <input name="fullname" value="<?= old($src, 'fullname') ?>"> <?= err($errors, 'fullname') ?></label>
    <label>E-mail: <input name="email" value="<?= old($src, 'email') ?>"> <?= err($errors, 'email') ?></label>

    <label>Szín:
        <select name="colour">
            <option value="">-- válassz --</option>
            <?php foreach ($colours as $c): ?>
                <option value="<?= $c ?>" <?= selected($src, 'colour', $c) ?>><?= $c ?></option>
            <?php endforeach ?>
        </select>
        <?= err($errors, 'colour') ?>
    </label>

    <label>Kártyaszám: <input name="cardnumber" value="<?= old($src, 'cardnumber') ?>"> <?= err($errors, 'cardnumber') ?></label>
    <label>Év: <input name="year" value="<?= old($src, 'year') ?>"> <?= err($errors, 'year') ?></label>
    <label>Nézettség: <input name="views" value="<?= old($src, 'views') ?>"> <?= err($errors, 'views') ?></label>

    <div>Kézi ID:
        <label><input type="radio" name="manualid" value="yes" <?= checked($src, 'manualid', 'yes') ?>> Igen</label>
        <label><input type="radio" name="manualid" value="no"  <?= checked($src, 'manualid', 'no') ?>> Nem</label>
        <?= err($errors, 'manualid') ?>
    </div>
    <label>ID: <input name="id" value="<?= old($src, 'id') ?>"> <?= err($errors, 'id') ?></label>

    <!-- checkbox: value nélkül "on" értéket küld -->
    <label><input type="checkbox" name="ready" <?= checked($src, 'ready') ?>> Kész</label> <?= err($errors, 'ready') ?>

    <button type="submit">Küldés</button>
</form>

<!-- HIBALISTA változat (ha a feladat listát kér a mezők melletti helyett) -->
<?php if (count($errors) > 0): ?>
    <div id="errors">
        Hiba!
        <ul>
            <?php foreach ($errors as $msg): ?>
                <li><?= htmlspecialchars($msg) ?></li>
            <?php endforeach ?>
        </ul>
    </div>
<?php endif ?>

<!-- success div: CSAK ha elküldték és nincs hiba. Ne CSS-sel rejtsd el, hanem ne is generáld! -->
<?php if ($success): ?>
    <div id="success">Sikeres beküldés! Szia, <?= htmlspecialchars($data['fullname']) ?>!</div>
<?php endif ?>
</body>
</html>
