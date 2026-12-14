# 1. Generikus osztály

*Modul: 9. Generikusok*  
*Canvas: https://canvas.elte.hu/courses/66751/assignments/511968*

Készítsen a [`MultiSetStructureTest`](Melleklet/MultiSetStructureTest.java) szerint olyan osztályt, amely `E` típusú elemek multiplicitásos halmazát reprezenzálja. Ennek adattagja leírja, hogy milyen elemből hány darab van a halmazban. Ezt az adatszerkezetet zsáknak (bag) is szokták nevezni.

Az osztály konstruktora a paraméterül kapott elemekkel tölti fel kezdetben a zsákot.

Elemeket az `add()` művelettel adhatunk a zsákhoz. Ha az elem még nem volt benne a zsákban, kerüljön bele `1` multiplictással, ha pedig már benne volt, akkor nőjön meg eggyel a multiplicitása. A visszatérési érték a megnövelt multiplicitás legyen.

A `getCount()` a paraméter multiplicitását kérdezi le. Ha ez nem szerepel a zsákban, legyen `0` az eredmény.

Az `intersect()` két zsák metszetét állítja elő. Ebben azok az elemek lesznek benne, amelyek mindkettőben megtalálhatóak, ennek a multiplicitása a kisebbik. A metódus egyik eredeti zsákot se változtassa meg, az eredmény egy új `MultiSet` objektum legyen.

A `countExcept()` megadja a zsákban található összes elem darabszámát (multiplicitással együtt), de a paraméter elemeit nem veszi figyelembe.

A következő módon tesztelendő:

- `multiSetInteger`, `multiSetString`: a névben megadott típusú zsák
   - Adjunk hozzá pár elemet az `add()` metódussal, illetve a konstruktorban, és vizsgáljuk meg a `getCount()` eredményét.
- `intersect`, `countExcept`: hozzunk létre két zsákot, és próbáljuk ki rajtuk az `intersect()` és `countExcept()` függvényeket

Test suite: [MultiSetSuite.java](Melleklet/MultiSetSuite.java)

Megoldás: [MultiSet.java](Megoldas/MultiSet.java), teszt: [MultiSetTest.java](Megoldas/MultiSetTest.java)
