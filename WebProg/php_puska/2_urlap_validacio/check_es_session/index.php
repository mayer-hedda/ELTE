<?php
/* index.php – kiolvassa, amit a check.php a munkamenetbe tett, majd törli */
session_start();
require_once __DIR__ . '/../../lib/validate.php';

$data    = $_SESSION['data']    ?? [];
$errors  = $_SESSION['errors']  ?? [];
$success = $_SESSION['success'] ?? false;

// "egyszer használatos": F5-re már ne jelenjen meg újra
unset($_SESSION['data'], $_SESSION['errors'], $_SESSION['success']);

$nations = ['HUN' => 'Hungary', 'AUT' => 'Austria', 'DEU' => 'Germany', 'FRA' => 'France'];
?>
<!DOCTYPE html>
<html lang="hu">
<head><meta charset="UTF-8"><title>Média</title></head>
<body>
<form action="check.php">
    <!-- állapottartás: a $data tömbből (nem $_GET-ből, mert az átirányítás után üres) -->
    <label>Cég neve <input name="company" value="<?= old($data, 'company') ?>"></label><br>
    <label>Ország
        <select name="nation">
            <?php foreach ($nations as $code => $name): ?>
                <option value="<?= $code ?>" <?= selected($data, 'nation', $code) ?>><?= $name ?></option>
            <?php endforeach ?>
        </select>
    </label><br>
    <label>Újságírók <input name="reporters" value="<?= old($data, 'reporters') ?>"></label><br>
    <label><input type="radio" name="contract" value="subsidiary"  <?= checked($data, 'contract', 'subsidiary') ?>> Alvállalkozó</label>
    <label><input type="radio" name="contract" value="independent" <?= checked($data, 'contract', 'independent') ?>> Független</label><br>
    <input type="submit">
</form>

<?php if ($success): ?>
    <div id="success">Sikeres regisztráció!</div>
<?php endif ?>

<?php if (count($errors) > 0): ?>
    <div id="errors">Hiba!
        <ul>
            <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach ?>
        </ul>
    </div>
<?php endif ?>

<!-- A ZH-ban gyakran adnak ilyen teszt linkeket, amikkel űrlapon "lehetetlen" értéket küldhetsz -->
<p><a href="check.php?nation=XXX">Nem létező ország</a> |
   <a href="check.php?company=ABC&nation=DEU&reporters=25&contract=subsidiary">Big5 túl sok újságíró</a></p>
</body>
</html>
