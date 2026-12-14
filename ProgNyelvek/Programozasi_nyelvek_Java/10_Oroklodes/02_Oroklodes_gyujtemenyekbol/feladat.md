# 2. Öröklődés gyűjteményekből

*Modul: 10. Öröklődés*  
*Canvas: https://canvas.elte.hu/courses/66751/assignments/511995*

Készítsünk [`StuffyList`](Melleklet/StuffyListStructureTest.java) adatszerkezetet a megadott struktúra szerint.

Ez az adatszerkezet olyan, mint egy átlagos lista, ami `E` típusú elemek halmazaiból áll… kivéve, hogy az `add()` művelet garantálja, hogy egy újonnan hozzáadott halmaz tartalmazza a `neededElement` elemet.

- Ha a `neededElement` hiányozna a paraméterként kapott halmazból, ne az eredeti halmaz objektumot változtassuk meg, hanem készüljön új halmaz, és ez kerüljön be a listába.

A teszteléshez készüljön néhány `StuffyList` úgy, hogy a megkapott halmazok tartalmazzák/nem tartalmazzák a `neededElement` értéket. Megvizsgálandó, hogy a hozzáadott halmazokban mind szerepel az elvárt érték.

- Az elvárt érték `List.of(...)` és `Set.of(...)` műveletekkel is előállítható.
   - Ezeket a metódusokat csak `assert` jellegű hívások elvárt értékeinél használjuk, **máshol ne** .

Test suite: [StuffyListSuite.java](Melleklet/StuffyListSuite.java)

Megoldás: [StuffyList.java](Megoldas/StuffyList.java), [StuffyListTest.java](Megoldas/StuffyListTest.java)
