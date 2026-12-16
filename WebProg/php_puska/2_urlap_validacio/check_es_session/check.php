<?php
/* =====================================================================
 *  MINTA: KÜLÖN check.php + MUNKAMENET (PRG – Post/Redirect/Get)
 *  (a 2024-25-ös ZH kiindulócsomagjában üres check.php volt → ezt várták)
 * =====================================================================
 *  Folyamat:
 *    index.php űrlapja → action="check.php" → itt ellenőrzünk →
 *    hibákat + beküldött adatot a $_SESSION-be tesszük → vissza index.php-ra
 *    → az index.php kiolvassa, kiírja, majd TÖRLI a sessionből.
 *  Ha nem akarsz külön fájlt: a "egy_fajlban" minta is ugyanannyi pontot ér.
 * ===================================================================== */
session_start();
require_once __DIR__ . '/../../lib/validate.php';

$nationCodes = ['HUN', 'AUT', 'GBR', 'ITA', 'ESP', 'DEU', 'FRA'];
$big5        = ['GBR', 'ITA', 'ESP', 'DEU', 'FRA'];

$src = $_GET;                                      // az űrlap GET-tel küld
$data = [
    'company'   => input($src, 'company'),
    'nation'    => input($src, 'nation'),
    'reporters' => input($src, 'reporters'),
    'contract'  => input($src, 'contract'),
];
$errors = [];

// cégnév: kötelező, min 3
if ($data['company'] === '')              $errors[] = 'A cég nevének megadása kötelező!';
elseif (!min_len($data['company'], 3))    $errors[] = 'A cég neve legalább 3 betű legyen!';

// ország: kötelező, listából
if ($data['nation'] === '')                        $errors[] = 'Az ország megadása kötelező!';
elseif (!in_list($data['nation'], $nationCodes))   $errors[] = 'Ismeretlen ország!';

// újságírók: kötelező, egész, határ FÜGG az országtól
$isBig5 = in_array($data['nation'], $big5);
if ($data['reporters'] === '')               $errors[] = 'Az újságírók száma kötelező!';
elseif (!is_int_str($data['reporters']))     $errors[] = 'Az újságírók száma egész szám legyen!';
else {
    $max = $isBig5 ? 20 : 10;
    if (!in_range((int)$data['reporters'], 1, $max)) $errors[] = "Az országod cégei 1-$max újságíróval érkezhetnek!";
}

// szerződés: kötelező, listából, Big5-nél csak subsidiary
if ($data['contract'] === '')                                     $errors[] = 'A szerződés típusa kötelező!';
elseif (!in_list($data['contract'], ['subsidiary', 'independent'])) $errors[] = 'Ismeretlen szerződéstípus!';
elseif ($isBig5 && $data['contract'] !== 'subsidiary')            $errors[] = 'Big5 csak alvállalkozóként érkezhet!';

// eredmény a munkamenetbe, majd vissza
$_SESSION['errors']  = $errors;
$_SESSION['data']    = $data;
$_SESSION['success'] = count($errors) === 0;

header('Location: index.php');
exit();
