<?php
/* =====================================================================
 *  JSON STORE – "Adattárolás" (3. / 6. feladat) egyszerű függvényei
 * =====================================================================
 *  Ha nem akarod a Storage osztályt használni (storage.php), ez a
 *  4-5 függvény MINDENRE elég, és könnyebb fejben tartani.
 *
 *  Adatformátum a fájlban (ajánlott):  id => rekord
 *  {
 *     "65a1f...": { "id": "65a1f...", "name": "Anya" },
 *     "65a20...": { "id": "65a20...", "name": "Apa"  }
 *  }
 *  Így az id alapján egyből elérhető:  $data[$id]
 *
 *  FIGYELEM: a fájlnak írhatónak kell lennie! Ha nem létezik, a
 *  load_json() üres tömböt ad, a save_json() pedig létrehozza.
 * ===================================================================== */

/* Betöltés → asszociatív tömb ($assoc = false → stdClass objektumok) */
function load_json(string $file, bool $assoc = true) {
    if (!file_exists($file)) return $assoc ? [] : new stdClass();
    $data = json_decode(file_get_contents($file), $assoc);
    return $data ?? ($assoc ? [] : new stdClass());
}

/* Mentés (szépen formázva, ékezetek \u nélkül) */
function save_json(string $file, $data): void {
    file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

/* Új rekord hozzáadása, generált id-val. Visszaadja az id-t. */
function add_record(string $file, array $record): string {
    $data = load_json($file);
    $id = uniqid();                     // egyedi azonosító, pl. "65a1f3c2b9e41"
    $record['id'] = $id;
    $data[$id] = $record;
    save_json($file, $data);
    return $id;
}

/* Egy rekord lekérése id alapján (vagy null) */
function find_record(string $file, string $id): ?array {
    return load_json($file)[$id] ?? null;
}

/* Rekord módosítása: csak a megadott mezőket írja felül
 *   update_record('ideas.json', $id, ['ready' => true]);
 */
function update_record(string $file, string $id, array $changes): void {
    $data = load_json($file);
    if (!isset($data[$id])) return;
    $data[$id] = array_merge($data[$id], $changes);
    save_json($file, $data);
}

/* Rekord törlése id alapján */
function delete_record(string $file, string $id): void {
    $data = load_json($file);
    unset($data[$id]);
    save_json($file, $data);
}

/* Átirányítás (PRG minta: Post → Redirect → Get).
 * Mentés után MINDIG irányíts át, különben F5-re újra beküldi az űrlapot!
 *   redirect('index.php');   redirect("member.php?id=$id");
 * FONTOS: előtte NEM lehet semmi kiírva (echo, HTML, szóköz a <?php előtt)!
 */
function redirect(string $url): void {
    header("Location: $url");
    exit();                             // exit nélkül a kód tovább futna!
}
