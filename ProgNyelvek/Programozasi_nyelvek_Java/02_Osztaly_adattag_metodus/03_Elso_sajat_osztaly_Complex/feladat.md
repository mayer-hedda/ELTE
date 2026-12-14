# 3. Első saját osztály: Complex

*Modul: 2. Osztály, adattag, metódus*  
*Canvas: https://canvas.elte.hu/courses/66751/assignments/512000*

Javasoljuk ezt a feladatot önállóan megoldani.

Valósítsd meg a `Complex` osztályt `double` típusú valós és képzetes résszel! Írj `abs()` metódust, amely kiszámolja a komplex szám abszolút értékét! Valósítsd meg az `add(c)`, a `sub(c)` és a `mul(c)` műveleteket oly módon, hogy az `add` adja hozzá a komplex számhoz a paraméterként kapott `c` komplex számot, a `sub` vonja ki belőle, a `mul` pedig szorozza hozzá!

```java
alpha.re = 3
alpha.im = 2
beta.re = 1
beta.im = 2
alpha.add(beta)
// alpha.re == 4 && alpha.im == 4 && beta.re == 1 && beta.im == 2
```

Megoldás: [Complex.java](Megoldas/Complex.java) és [ComplexMain.java](Megoldas/ComplexMain.java)
