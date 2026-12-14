# 1. Interfészeket megvalósító osztály egyenlőségvizsgálattal

*Modul: 11. Interfész, egyenlőség*  
*Canvas: https://canvas.elte.hu/courses/66751/assignments/511969*

A [`MultiDimensionalPointSuite`](Melleklet/MultiDimensionalPointTestSuite.java) alapján készítsünk többdimenziós pont ([`MultiDimensionalPoint`](Melleklet/MultiDimensionalPointStructureTest.java)) típust. Ennek a konstruktora a kezdeti koordinátákat veszi át. A `get` és `set` metódusokkal egyes koordinátákat lehet beállítani és lekérdezni.

Az osztály két interfészt valósít meg.

- [`Scalable`](Melleklet/ScalableStructureTest.java): minden koordinátát a megkapott mértékben növel meg
- `Undoable`: itt összetettebb a teendő
   - Minden olyan metódus működését vissza akarjuk tudni vonni, ami megváltoztatja a pont állapotát.
   - Ezt elősegítendő, a `lastCoordinates` adattag mindig a pont legutóbbi állapotát tartalmazza.
      - A pont elkészítése után közvetlenül a kezdeti koordinátákkal legyen feltöltve.
   - Az interfész metódusa az utolsó állapotot állítja vissza.
      - Ha közvetlenül ezután újra meghívják a műveletet, az éppen lecserélt állapot álljon vissza.

Az alábbi három teszteset mindegyikében a következő lépéseket kell megtenni.

1. Pont elkészítése tetszőleges adatokkal.
2. A megteendő lépés elvégzése, lásd lentebb.
3. Megvizsgálandó mindegyik koordináta elvárt értéke.
4. Visszalépés meghívása.
5. Megvizsgálandó, hogy mindegyik koordináta értéke visszaállt az elkészítés utáni állapotra.
6. Visszalépés meghívása ismét.
7. Megvizsgálandó mindegyik koordináta elvárt értéke.

A következők tesztelendők.

- `testInitUndo`: a pontot csak elkészítjük
- `testSet`: a pont elkészítése után beállítjuk egy koordinátáját
- `testScale`: a pont elkészítése után felskálázzuk

Két pont akkor minősüljön tartalmilag egyenlőnek, ha a koordinátáik megegyeznek. A korábbi állapotuk nem számít.

A `testEquality` metódus tesztelje, hogy két olyan lista egyenlő, amelyben egymással egyenlő pontok szerepelnek.

- Mindkét listához használható a `List.of` művelet.
- A pontok különbözőek legyenek a két listában.

Legyen természetes rendezés is adott a pontokon az alábbiak szerint. Ha valamelyiknek nagyobb a dimenziószáma, az minősül nagyobbnak. Különben az első eltérő koordinátaérték dönt, ha pedig mindegyik koordináta megegyezik, akkor egyenlőek.

A `testOrdering` metódusban kerüljön sok különféle pont egy listába. Erre aztán hívjuk meg a [Collections.shuffle](https://docs.oracle.com/en/java/javase/20/docs/api/java.base/java/util/Collections.html#shuffle(java.util.List)), majd a [Collections.sort](https://docs.oracle.com/en/java/javase/20/docs/api/java.base/java/util/Collections.html#sort(java.util.List)) műveletet. Ezután teszteljük, hogy a kijött lista elemei az elvárt, növekvő sorrendbe kerültek.

- Mivel a lista tartalma módosul, az elkészítéséhez *nem*  használható a `List.of` művelet.
   - Az elvárt érték elkészítéséhez viszont igen.
- Itt nem szigorúan egységtesztelést végzünk, mert az egyes lefutások során különbözően keverjük össze a lista elemeit.

Megoldás: MultiDimensionalPoint.java *(zárolt fájl, nem letölthető)*, teszt: MultiDimensionalPointTest.java *(zárolt fájl, nem letölthető)*
