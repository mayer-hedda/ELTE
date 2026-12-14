# 4. ArrayList átrendezése

*Modul: 8. List, Set, Map*  
*Canvas: https://canvas.elte.hu/courses/66751/assignments/512009*

A `maxToFront()` metódus a megkapott lista ábécérendben utolsó elemét helyezze át a lista elejére.

- A listát helyben kell megváltoztatni, ne jöjjön létre új lista.
- Ha a lista `null` vagy üres, nincsen teendő.
- Tipp: [`Collections.max()`](https://docs.oracle.com/en/java/javase/21/docs/api/java.base/java/util/Collections.html#max(java.util.Collection)).
- Tipp: [az `ArrayList` osztály megfelelő metódusaival](https://docs.oracle.com/en/java/javase/21/docs/api/java.base/java/util/ArrayList.html#method-summary) el lehet távolítani a listából a megtalált értéket, majd vissza lehet tenni a `0` indexre.

A következő bemenetek tesztelendők.

- `null`: `assertX` jellegű hívásra nincsen szükség, csak meg kell hívni a metódust
- üres lista
- egyelemű lista
- három szöveget tartalmazó lista: `can, you, succeed`, erre az elvárt kimenet `you, can, succeed`
- három szöveget tartalmazó lista: `-123, 2000, 100`, erre az elvárt kimenet `2000, 100, -123`
