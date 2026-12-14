# 1. gyakorló feladat

*Modul: 7. I/O, kivétel*  
*Canvas: https://canvas.elte.hu/courses/66751/assignments/511978*

Készítsük el a `plane.util.CircleUtil.writeCircle()` metódust, ami egy fájlnevet és egy `plane.Circle` objektumot vesz át. Ez nyissa meg a fájlt, és írja bele a kör adatait a következőképpen:

```
12.34
-54.12
54.3
```

Készítsük el a `plane.util.CircleUtil.readCircle()` metódust, ami egy fájlnevet vesz át. A metódus a fájlból a fenti formátum szerint olvassa fel egy kör adatait, és ebből elkészít és visszaad egy `Circle` objektumot. Feltehető, hogy a fájl létezik, és a megfelelő módon tartalmazza az adatokat.

Készítsünk tesztelőt, amely egy kör adatait beleírja egy fájlba, majd visszaolvassa azokat, és megvizsgálja mindegyik adattagot.

- Az `assertNotSame()` meghívásával az is ellenőrizhető, hogy az eredeti kör és a beolvasott különböző objektumok.

Megoldás: [CircleUtil.java](Megoldas/CircleUtil.java) és [Circle.java](Megoldas/Circle.java), teszt: [CircleUtilTest.java](Megoldas/CircleUtilTest.java)
