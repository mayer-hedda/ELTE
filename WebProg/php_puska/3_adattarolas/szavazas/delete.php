<?php
/* delete.php?id=... – törlés, majd vissza.
 * Variáns "ne törölj, csak ürítsd ki a mezőt" (pl. ország hozzárendelés törlése):
 *     update_record($file, $id, ['nation' => '']);
 * Variáns "ha 0 vagy kevesebb lett, töröld":
 *     if ($rec['hours'] <= 0) delete_record($file, $id);
 */
require_once __DIR__ . '/../../lib/json_store.php';

if (isset($_GET['id'])) {
    delete_record(__DIR__ . '/votes.json', $_GET['id']);
}
redirect('index.php');
