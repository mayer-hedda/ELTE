# 3. gyakorló feladat

*Modul: 3. Csomagkezelés*  
*Canvas: https://canvas.elte.hu/courses/66751/assignments/512006*

Készítsd el a `magic.library.Incantation` osztályt, amely egy varázslatos ráolvasást ábrázol! Ez egy `text` szöveges és egy `index` egész szám adatot tárol.

1. Az osztály egyik konstruktora átveszi és beállítja a két paraméter értékét.
   - Ha az előbbi `null`, váltson ki `IllegalArgumentException` kivételt!
2. A másik konstruktor egy `Incantation` példányt kap meg, és ennek az adattagjaiból tölti fel a sajátokat.
3. Legyen mindkét adattagnak gettere, az `index`nek settere is!
4. Az osztály `enchant()` metódusa egy `Incantation` példányt (`otherInc`) kap meg és egy `isPrepend` logikai értéket. A metódus az alábbiak szerint módosítja a hívott példány szövegét:
   1. Először megpróbáljuk felvenni a `text` szöveg `index`edik szavát.
      - Ha például `index` értéke `3`, akkor a harmadik szóról van szó.
      - Tipp: a `String` osztály `split` metódusát érdemes használni.
   2. Ha nincsen ilyen szó, mert `index` túl magas vagy alacsony (akár negatív is lehet), a metódus hamis visszatérési értéket ad.
   3. A felvett szót `otherInc` szövege elé írjuk, ha `isPrepend` értéke igaz, és mögé, ha hamis.
      - Egy szóköz is kerüljön a régi szöveg és az új szó közé.
   4. Az `index` adattag eggyel megnő/lecsökken `isPrepend` értékétől függően.
   5. A metódus igazzal tér vissza, jelezve, hogy a szöveg megváltozott.
5. A `magic.Soliloquy` osztály `reciteIncantations()` metódusát a főprogram fogja hívni, és a következőket teszi:
   1. Két `Incantation` példányt kap meg (`inc1` és `inc2`), valamint egy `idx` egész és egy `startWithAppend` logikai értéket.
   2. Háromszor hívja meg az `inc1` példányra az `enchant` metódust! Az első paraméter mindegyik esetben `inc2`.
      - A második paraméter az első hívásban `startWithAppend` ellentéte.
      - A másodikban `startWithAppend`.
      - Harmadjára `true`.
   3. Mindegyik hívás után írja ki a kifejezés visszatérési értékét és mindkét objektum adatait!
      - Ez utóbbiakat a getterek segítségével lehet elérni.
      - A formátumhoz lásd a lenti példát.
      - A kiírás kódja a `printStatus` segédfüggvénybe kerüljön.
   4. Az első kiírás után `inc1` `index` adattagjának értéke álljon `idx`re.
6. A `magic.Soliloquy` osztályban levő főprogram hat parancssori paramétert vár (`argN` lentebb) és a következőket teszi.
   1. Feltehető, hogy a paraméterek száma és tartalma megfelelő, nem kell ellenőrizni.
   2. A főprogram elkészíti az `inc1`, `inc2` és `inc3` `Incantation` példányokat. Az első kettő tartalmát az első négy parancssori paraméter értékei alapján inicializálja, a harmadikat pedig a másodikból.
      - Az első és harmadik parancssori paramétert idézőjellel (`"`) kell majd körbevenni, mert szóközöket tartalmaznak.
   3. Ezután a következőket teszi.
      - Meghívja a `reciteIncantations` segédfüggvényt az `inc1, inc2, arg5, true` paraméterekkel.
      - Beállítja `inc1` `index`ét `arg6` értékre.
      - Meghívja a `reciteIncantations` segédfüggvényt az `inc1, inc3, arg5, false` paraméterekkel.
7. Kipróbálás: a főprogram kapja meg a következő paramétereket: `programming is a creative activity`, `4`, `to be or not to be`, `-123`, `1`. Ennek hatására a kiírások legyenek az alábbiak:

```
true;7;programming is a fun and creative activity;-123;to be or not to be creative
true;1;programming is a fun and creative activity;-123;to be or not to be creative
true;0;programming is a fun and creative activity;-123;programming to be or not to be creative
false;0;programming is a fun and creative activity;-123;programming to be or not to be creative

true;3;programming is a fun and creative activity;-123;fun to be or not to be
true;1;programming is a fun and creative activity;-123;fun to be or not to be
true;2;programming is a fun and creative activity;-123;fun to be or not to be programming
true;1;programming is a fun and creative activity;-123;is fun to be or not to be programming
```
