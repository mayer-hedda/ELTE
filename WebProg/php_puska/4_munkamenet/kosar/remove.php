<?php
/* remove.php?id=1 → teljes tétel törlése a kosárból */
require_once __DIR__ . '/../../lib/session_helpers.php';

unset($_SESSION['cart'][(int)($_GET['id'] ?? 0)]);   // nem létező kulcsra sem hiba
redirect('index.php');
