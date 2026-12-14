# 2. Másik generikus osztály

*Modul: 9. Generikusok*  
*Canvas: https://canvas.elte.hu/courses/66751/assignments/511985*

Az [`OrganiserStructureTest`](Melleklet/OrganiserStructureTest.java) alapján készítsünk olyan osztályt, amely adatokat tárol sorban az `elems` adattagjában. A másik adattag pozíciópárokat (cseréket) tartalmaz.

A konstruktor a megkapott adatok alapján feltölti az `elems` adattagot. Kezdetben cserék nincsenek beállítva.

- A konstruktor kódjára figyelmeztetést fog adni a fordítóprogram. Mivel a megvalósításban most biztosan nem fog veszélyes kód szerepelni, a konstruktor megkaphatja a `@SafeVarargs` annotációt.

A `get()` metódusnak legyen kétféle paraméterezése.

- Az egyik az `elems` egy érvényes indexét veszi át, és visszaadja az indexelt elemet. Feltételezhető, hogy a paraméter érvényes.
- A másik változat mindegyik eltárolt elemet visszaadja egy listában.
   - Vigyázzunk, hogy ne szivárogjon ki az osztály belső állapota!

Az `addSwap()` művelet egy egész számokból álló párt ad a `swaps` adattaghoz.

- Mivel a Javának nincsen beépített pár/rendezett n-es adatszerkezete, az adattag [`Map.Entry`](https://docs.oracle.com/en/java/javase/21/docs/api/java.base/java/util/Map.Entry.html) típusú elemekből áll.
   - Ez `Integer` típusparamétereket kap, mert típusparaméterek nem lehetnek primitívek.
- A [Map.entry(from, to)](https://docs.oracle.com/en/java/javase/20/docs/api/java.base/java/util/Map.html#entry(K,V)) hívással készíthető ilyen “pár”.

A `swap()` segédmetódus cserélje meg a két megadott indexű elemet az `elems` adattagban.

- Ez a metódus ne látszódjon az osztályon kívül.
- Tipp: átmeneti változó tárolja el az egyik értéket.

A `runSwaps()` sorban végrehajtja a `swaps` listában leírt cseréket.

- Az egyes cserék végrehajtásához a `swap()` hívandó meg.

Az osztály szöveges reprezentációja ilyen alakú legyen: `[1 3 5 7 9 ]` vagy `[d a c b e ]`.

Test suite: [OrganiserSuite.java](Melleklet/OrganiserSuite.java)

Megoldás: [Organiser.java](Megoldas/Organiser.java), teszt: [OrganiserTest.java](Megoldas/OrganiserTest.java)
