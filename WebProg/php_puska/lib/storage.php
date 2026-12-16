<?php
/* =====================================================================
 *  STORAGE – az előadáson / gyakorlaton mutatott segédosztály
 *  (a movies-crud.zip-ből, MAGYAR KOMMENTEKKEL + 1 hiba javítva:
 *   az eredeti updateMany() egy nem létező $all változót használt)
 * =====================================================================
 *  Gyors használat:
 *
 *    require_once 'storage.php';
 *    $st = new Storage(new JsonIO('data.json'));   // betölti a fájlt
 *
 *    $id  = $st->add(['name' => 'Anya']);         // új rekord, id-t ad (és beleírja 'id'-ként)
 *    $all = $st->findAll();                        // minden rekord  (id => rekord)
 *    $some= $st->findAll(['member' => $id]);       // mezőegyezés szerint szűrve (=== !)
 *    $one = $st->findById($id);                    // egy rekord vagy NULL
 *    $one = $st->findOne(['name' => 'Anya']);      // első találat vagy NULL
 *    $act = $st->findMany(fn($r) => $r['active']); // tetszőleges feltétel
 *    $st->update($id, $rekord);                    // TELJES rekord felülírása
 *    $st->delete($id);                             // törlés
 *    $st->deleteMany(fn($r) => $r['hours'] <= 0);  // feltételes törlés
 *
 *  A MENTÉS AUTOMATIKUS: amikor a $st objektum megszűnik (szkript vége,
 *  vagy header()+exit előtt) a __destruct() kiírja a fájlba.
 *  → exit() előtt is lefut, ez rendben van.
 *
 *  !! findAll(['x' => 5]) SZIGORÚ (===) összehasonlítás: ha a fájlban
 *     "5" (string) van, az 5 (int) nem fog egyezni! $_GET mindig string.
 * ===================================================================== */

interface IFileIO {
    function save($data);
    function load();
}

abstract class FileIO implements IFileIO {
    protected $filepath;

    public function __construct($filename) {
        // ha nincs ilyen fájl, létrehozzuk üresen (kényelmi bővítés)
        if (!file_exists($filename)) file_put_contents($filename, '{}');
        if (!is_readable($filename) || !is_writable($filename)) {
            throw new Exception("Data source {$filename} is invalid.");
        }
        $this->filepath = realpath($filename);
    }
}

/* JSON fájlba ment */
class JsonIO extends FileIO {
    public function load($assoc = true) {
        $file_content = file_get_contents($this->filepath);
        return json_decode($file_content, $assoc) ?: [];
    }
    public function save($data) {
        $json_content = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        file_put_contents($this->filepath, $json_content);
    }
}

/* PHP serialize formátumba ment (ritkán kell) */
class SerializeIO extends FileIO {
    public function load() {
        $file_content = file_get_contents($this->filepath);
        return unserialize($file_content) ?: [];
    }
    public function save($data) {
        file_put_contents($this->filepath, serialize($data));
    }
}

interface IStorage {
    function add($record): string;
    function findById(string $id);
    function findAll(array $params = []);
    function findOne(array $params = []);
    function update(string $id, $record);
    function delete(string $id);
    function findMany(callable $condition);
    function updateMany(callable $condition, callable $updater);
    function deleteMany(callable $condition);
}

class Storage implements IStorage {
    protected $contents;   // id => rekord
    protected $io;

    public function __construct(IFileIO $io, $assoc = true) {
        $this->io = $io;
        $this->contents = (array)$this->io->load($assoc);
    }

    // a szkript végén automatikusan ment
    public function __destruct() {
        $this->io->save($this->contents);
    }

    // új rekord: generál egy uniqid()-t, beleírja 'id' mezőként is
    public function add($record): string {
        $id = uniqid();
        if (is_array($record))       $record['id'] = $id;
        else if (is_object($record)) $record->id = $id;
        $this->contents[$id] = $record;
        return $id;
    }

    public function findById(string $id) {
        return $this->contents[$id] ?? NULL;
    }

    // minden olyan rekord, ahol MINDEN $params kulcs-érték egyezik (===)
    public function findAll(array $params = []) {
        return array_filter($this->contents, function ($item) use ($params) {
            foreach ($params as $key => $value) {
                if (((array)$item)[$key] !== $value) return FALSE;
            }
            return TRUE;
        });
    }

    public function findOne(array $params = []) {
        $found_items = $this->findAll($params);
        $first_index = array_keys($found_items)[0] ?? NULL;
        return $found_items[$first_index] ?? NULL;
    }

    public function update($id, $record) {
        $this->contents[$id] = $record;
    }

    public function delete($id) {
        unset($this->contents[$id]);
    }

    public function findMany(callable $condition) {
        return array_filter($this->contents, $condition);
    }

    // JAVÍTVA: az $updater REFERENCIÁT kap:  fn(&$r) => $r['active'] = false
    // vagy visszaadhatja az új rekordot is:  function($r) { $r['x']=1; return $r; }
    public function updateMany(callable $condition, callable $updater) {
        foreach ($this->contents as $id => &$item) {
            if ($condition($item)) {
                $result = $updater($item);
                // csak akkor cseréljük, ha tényleg rekordot adott vissza
                if (is_array($result) || is_object($result)) $item = $result;
            }
        }
        unset($item);
    }

    public function deleteMany(callable $condition) {
        $this->contents = array_filter($this->contents, function ($item) use ($condition) {
            return !$condition($item);
        });
    }
}
