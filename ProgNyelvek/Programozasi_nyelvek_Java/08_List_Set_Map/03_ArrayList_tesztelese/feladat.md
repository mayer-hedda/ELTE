# 3. ArrayList tesztelése

*Modul: 8. List, Set, Map*  
*Canvas: https://canvas.elte.hu/courses/66751/assignments/511998*

A `withSameStartEnd()` metódus szövegeket kap meg `ArrayList` adatszerkezetben, és ezek közül azokat adja vissza egy másik `ArrayList`ben, amelyek nem üresek, nem is `null` értékek, és első és utolsó karakterük megegyezik.

A tesztelés egy üres `ArrayList`tel induljon. Erre a `withSameStartEnd()` hívásnak üres listát kell adnia. Ezután ugyanebben a metódusban sorban adjuk a listához az alábbi szövegeket; minden hozzáadás után tesztelendő, mit ad ki a hívás.

- üres szöveg (a kimenet nem változik meg)
- `null` (a kimenet nem változik meg)
- egyetlen szóközt tartozó szöveg (belekerül a kimenetbe)
- az `x` szöveg (belekerül a kimenetbe)
- üres szöveg (a kimenet nem változik meg)
- a `different start and end?` szöveg (a kimenet nem változik meg)
- az `ends and starts the same` szöveg (belekerül a kimenetbe)
