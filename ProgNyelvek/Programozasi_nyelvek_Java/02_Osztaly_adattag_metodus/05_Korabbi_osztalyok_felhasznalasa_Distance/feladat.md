# 5. Korábbi osztályok felhasználása: Distance

*Modul: 2. Osztály, adattag, metódus*  
*Canvas: https://canvas.elte.hu/courses/66751/assignments/512020*

Készíts egy `Distance` programot! Ez a parancssori paramétereket pontoknak értelmezi: a pontok szóközzel elválasztva vannak felsorolva, minden pontnál elöl az `x`, utána az `y` koordináta (ezek is szóközzel elválasztva).

Feltételezhetjük, hogy páros számú paraméter van, amelyek mind egész számok.

A program a `Point` osztály felhasználásával számítsa ki és adja össze az egymás mellett lévő pontok távolságát (pl. 3 pont esetén az 1. és a 2. pont távolságához hozzá kell adni a 2. és a 3. pont távolságát), majd az eredményt írja ki!

Példák:

```
> java Distance
0.0
> java Distance 1 2
0.0
> java Distance 0 0 3 4
5.0
> java Distance 1 2 4 6
5.0
> java Distance 1 2 4 6 7 6
8.0
```

Megoldás: [Distance.java](Megoldas/Distance.java)
