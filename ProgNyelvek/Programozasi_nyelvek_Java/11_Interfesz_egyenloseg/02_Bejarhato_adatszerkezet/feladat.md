# 2. Bejárható adatszerkezet

*Modul: 11. Interfész, egyenlőség*  
*Canvas: https://canvas.elte.hu/courses/66751/assignments/511982*

A [`GoAroundStructureTest`](Melleklet/GoAroundStructureTest.java) szerint készítsünk olyan adatszerkezetet, ami néhánu elemet tárol. A bejárója ([`GoAroundIteratorStructureTest`](Melleklet/GoAroundIteratorStructureTest.java)) működjön úgy, hogy a tárolt elemeket `roundCount` alkalommal adja elő.

Teszteljük, hogy ha az eltárolt elemek `1, 2, 3, 4` és `roundCount` értéke `2`, akkor a bejáró kimenete `1, 2, 3, 4, 1, 2, 3, 4`. Mindegyik lépés megtétele előtt próbáljuk ki, hogy `hasNext()` értéke `true`, de az utolsó lépés megtétele után már `false`.

Megoldás: GoAround.java *(zárolt fájl, nem letölthető)*, GoAroundIterator.java *(zárolt fájl, nem letölthető)* és GoAroundTest.java *(zárolt fájl, nem letölthető)*
