# 2. Osztály elkészítése strukturális teszt alapján

*Modul: 5. Egységtesztelés: JUnit (2)*  
*Canvas: https://canvas.elte.hu/courses/66751/assignments/511987*

Készítsük el a mellékelt strukturális tesztelőben ([`RecordLabelStructureTest`](Melleklet/RecordLabelStructureTest.java), [`ArtistStructureTest`](Melleklet/ArtistStructureTest.java), [`FanStructureTest`](Melleklet/FanStructureTest.java)) leírt osztályokat a megadott szerkezettel.

Ebben a feladatban [előre meg van adva néhány funkcionális teszt](Melleklet/FanTest-skeleton.java) is. Ezeket a fájlokat bővítsük az alábbi tesztekkel.

- Tesztelendő, hogy létrehozás után mindegyik objektumra helyes értéket adnak a getterek.
   - A rajongónak, a rajongó művészének, és a rajongó művésze kiadójának a neve megfelelő kell, hogy legyen.
   - A rajongó létrehozás után közvetlenül még nem költött el pénzt.

A funkcionális tesztelőben az alábbi tesztek érhetők el a `Fan` osztályhoz. Itt a feladat a megvalósítás elkészítése.

- `buyMerchandise()` kiszámítja a rajongó által vásárolt termék árát.
   - A rajongó természetesen csak a kedvenc művészétől vesz termékeket.
   - Az alapár paraméterként van megadva, de ha a rajongó másokkal együtt veszi meg a terméket, az a darabárat fejenként 10%-kal, de legfeljebb 20%-kal csökkenti.
      - A további rajongókat deklaráljuk egy *vararg*  paraméterben, így: `Fan... friends`.
      - Így hívható meg a metódus: `fan1.buyMerchandise(100, friend1, friend2, friend3)`, ahol mindegyik `friendN` egy `Fan` példány.
      - A költségcsökkentés mértéke akkor sem haladja meg a 20%-ot, ha kettőnél több extra rajongó csatlakozik.
   - A metódus visszatérési értéke a számított darabár.
      - Ezt az összeget elkölti a rajongó és mindegyik barátja.
      - Az összes költés felét megkapja a kiadó a `gotIncome()` segítségével.
- `favesAtSameLabel()` azt vizsgálja meg, hogy ugyanaz a művész-e két rajongó kedvence.
- Az alábbi négy metódus állítsa elő a rajongó szöveges reprezentációját. Ezek visszatérési értéke megegyezik, de más-más módon állítják elő azt.
   - A `toString1()` metódus a `+` operátorral fűz össze szövegrészleteket.
      - Ez hatékony, de macerás megírni és olvasni.
   - A `toString2()` metódus a `formatted` metódust használja ilyen módon: `"%s=%d".formatted("one hundred", 100)`.
      - Ezt könnyű olvasni.
   - A `toString3()` metódus ezt használja: `String.format("%s=%d", "one hundred", 100)`.
      - Ez az előzőhöz hasonló, kicsit régebbi stílusú.
   - A `toString4()` metódus egy `StringBuilder` példányt használ.
      - A `sb.append(123)` hívással lehet bővíteni a tartalmat.
      - A `sb.toString()` hívással lehet szövegként kinyerni a tartalmat.
      - Ez akkor hasznos, ha a kimenet hosszú és összetett.

Megoldás: [RecordLabel.java](Megoldas/RecordLabel.java), [Artist.java](Megoldas/Artist.java), [Fan.java](Megoldas/Fan.java), RecordLabelTest.java *(zárolt fájl, nem letölthető)*, ArtistTest.java *(zárolt fájl, nem letölthető)*, FanTest.java *(zárolt fájl, nem letölthető)*
