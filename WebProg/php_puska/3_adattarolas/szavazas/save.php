<?php
/* save.php – csak feldolgoz és visszairányít, nincs HTML kimenete */
require_once __DIR__ . '/../../lib/json_store.php';

if (isset($_POST['nation'], $_POST['vote'])) {
    add_record(__DIR__ . '/votes.json', [
        'nation' => $_POST['nation'],
        'vote'   => (int)$_POST['vote'],     // típushelyesen számként mentjük
    ]);
}
redirect('index.php');
