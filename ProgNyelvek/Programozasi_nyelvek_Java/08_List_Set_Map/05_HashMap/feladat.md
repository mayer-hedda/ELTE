# 5. HashMap

*Modul: 8. List, Set, Map*  
*Canvas: https://canvas.elte.hu/courses/66751/assignments/512019*

A [`CharacterStatisticsStructureTest`](Melleklet/CharacterStatisticsStructureTest.java) osztály alapján dolgozzunk.

Az osztály konstruktora egy szöveget kap meg, és az ebben szereplő összes karakterre beteszi annak előfordulási gyakoriságát az adattagba.

- Tipp: [a `String` osztály `toCharArray()` metódusa](https://docs.oracle.com/en/java/javase/20/docs/api/java.base/java/lang/String.html#toCharArray()) segítségével könnyen elérhetők a szöveg karakterei.
- Tipp: a `HashMap` osztály `getOrDefault()` adattagja is jól használható itt. Oldjuk meg a feladatot a használatával és a használata nélkül is.

A `getCount()` metódus az adott karakter gyakoriságát adja meg.

Szintén elkészítendő egy `toString()` implementáció az osztályhoz, ami a karakterek gyakoriságának szöveges reprezentációját mutatja. A metódus kapja meg az `@Override` annotációt. A gyakoriságok az `entrySet()` sorrendjében jelenjenek meg benne.

Tesztelés: az alábbi szövegekre mind vizsgáljuk meg legalább egy karakter gyakoriságát.

- Kipróbálandó az az eset is, amikor a megadott karakter nem szerepel a szövegben.

A `toString()` kimenete szintén megvizsgálandó.

- A kimenetek az alábbiakhoz hasonlóak lesznek, de a karakterek sorrendje függhet a rendszertől.
- A kimenetben a szóközöknek is betűre pontosan egyezniük kell.

A szövegek a következők:

- üres szöveg: üres kimenet
- `aaaaaaaa`: `a(8)`
- `HgFeDcBa`: `a(1) B(1) c(1) D(1) e(1) F(1) g(1) H(1)`
- `a?!_#@{}`: `@(1) a(1) !(1) #(1) {(1) }(1) ?(1) _(1)`
- `Hello world!`: `(1) !(1) r(1) d(1) e(1) w(1) H(1) l(3) o(2)`
   - Itt az első karakter a szóköz ().

Test suite: [CharacterStatisticsSuite.java](Melleklet/CharacterStatisticsSuite.java)
