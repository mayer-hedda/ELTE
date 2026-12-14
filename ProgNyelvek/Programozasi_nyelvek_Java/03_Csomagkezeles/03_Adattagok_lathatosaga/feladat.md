# 3. Adattagok láthatósága

*Modul: 3. Csomagkezelés*  
*Canvas: https://canvas.elte.hu/courses/66751/assignments/511997*

Készíts `plane.PublicCircle` osztályt, amellyel egy síkbeli kört reprezentálunk! Egy körnek van középpontja, `double` típusú `x`, `y` adattagja, amelyeket inicializáljunk `0.0`-ra, illetve sugara (`radius`), amelyet inicializáljunk `1`-re. Az adattagok legyenek publikusak benne!

1. Írj `getArea()` metódust, amely ismét a kör területével térjen vissza!
   1. A `plane.but.not.flying.CircleMain.main` metódus a következőket tegye:
      - Példányosítson egy `PublicCircle` objektumot!
      - Írja ki a területét!
      - Állítsa be a középpontját `(5, 2)`-re, sugarát `10`-re!
      - Írja ki újra a területét!
2. Készíts az előzőhöz hasonló `plane.Circle` osztályt, de ebben az adattagokhoz csak megfelelően megírt getter és setter metódus férhessen hozzá!
   1. Az utóbbi váltson ki egy `IllegalArgumentException` kivételt, ha a sugara `0.0` vagy negatív szám lenne!
   2. A `CircleMain.main` próbálja ki az új funkcionalitást!
      - A kivételt nem kell elkapni, azzal az anyag későbbi részén foglalkozunk.
3. A `Circle` osztályhoz készíts konstruktort, az adattagok beállítását ezzel végezd!
   1. A konstruktor a setterhez hasonlóan válthasson ki kivételt!
   2. A `CircleMain.main` próbálja ki az új funkcionalitást!

Megoldás: [PublicCircle.java](Megoldas/PublicCircle.java), [Circle.java](Megoldas/Circle.java), [CircleMain.java](Megoldas/CircleMain.java)
