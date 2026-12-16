<?php
/* =====================================================================
 *  SESSION HELPERS – "Munkamenet" (4. feladat) segédfüggvényei
 * =====================================================================
 *  A munkamenet = szerveroldali tömb ($_SESSION), ami a böngészőhöz
 *  tartozik (süti azonosítja). Oldalbetöltések között MEGMARAD.
 *
 *  ARANYSZABÁLY: session_start() a fájl LEGELEJÉN, minden kiírás előtt,
 *  MINDEN olyan fájlban, ami a $_SESSION-t használja (index.php, add.php...).
 * ===================================================================== */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* ---------------------------------------------------------------------
 * session_init() – kezdőérték, HA MÉG NINCS
 * Tipikus ZH-mondat: "Ha még nem létezik a munkamenet, akkor ... legyen 0 / Budapest / üres"
 * FIGYELEM: NEM minden betöltéskor kell nullázni, csak ha még nincs!
 *   session_init('cart', []);
 *   session_init('location', 'porta');
 *   session_init('bags', ['b1' => 150, 'b2' => 150, 'b3' => 150, 'built' => 0]);
 * Ugyanez röviden PHP 7.4+:  $_SESSION['cart'] ??= [];
 * ------------------------------------------------------------------- */
function session_init(string $key, $default): void {
    if (!isset($_SESSION[$key])) {
        $_SESSION[$key] = $default;
    }
}

/* Munkamenet teljes törlése (pl. "Újrakezdés" gomb) */
function session_reset_all(): void {
    $_SESSION = [];
    session_destroy();
}

/* ---------------------------------------------------------------------
 * flash() – egyszer megjelenő üzenet átirányításon át (PRG mintához)
 *   check.php:  flash('errors', $errors); redirect('index.php');
 *   index.php:  $errors = flash('errors') ?? [];
 *   Kiolvasáskor törlődik, így F5-re már nem jelenik meg újra.
 * ------------------------------------------------------------------- */
function flash(string $key, $value = null) {
    if (func_num_args() === 2) {         // írás
        $_SESSION['_flash'][$key] = $value;
        return null;
    }
    $v = $_SESSION['_flash'][$key] ?? null;   // olvasás + törlés
    unset($_SESSION['_flash'][$key]);
    return $v;
}

/* Átirányítás (ha a json_store.php-t nem töltötted be) */
if (!function_exists('redirect')) {
    function redirect(string $url): void {
        header("Location: $url");
        exit();
    }
}
