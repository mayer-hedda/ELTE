# 3. Még egy generikus osztály

*Modul: 9. Generikusok*  
*Canvas: https://canvas.elte.hu/courses/66751/assignments/512005*

A [`RangedStackSuite`](Melleklet/RangedStackSuite.java) alapján készítsünk vermet ábrázoló osztályt, amelybe egyszerre több elem tehető be/vehető ki.

Lehessen üresen is elkészíteni, és másoló konstruktorral is. Ez utóbbi egy másik `RangedStack` példányhoz hasonló tartalmú vermet készít el, de az adattagjaik ne egy közös listára mutassanak (aliasing).

A következő módon tesztelendő.

- `empty`: készüljön el egy üres `RangedStack` és egy másolata
   - Mindkét esetben: akárhány elemet veszünk ki (pl. `0`, `1` vagy `100` elemet egyszerre), a kimenet üres lista.
- `testString`, `testInteger`: mindkét típusra készüljön el `6` elemből egy `RangedStack` (pl. egész típus esetén a `2`, `4`, `6`, `8`, `10`, `12` elemekből), és legyen egy másolata is
   - Az eredetiből vegyünk ki sorban `1`, majd `2`, majd `3`, majd `100` elemet. Az elvárt kimenetek sorban `[12]`, `[10, 8]`, `[6, 4, 2]` és az üres lista.
   - A másolatból vegyünk ki `100` elemet, majd megint `100` elemet. Az első lépés elvárt kimenete `[12, 10, 8, 6, 4, 2]`, a másodiké egy üres lista.

Strukturális teszt: [RangedStackStructureTest.java](Melleklet/RangedStackStructureTest.java)

Megoldás: [RangedStack.java](Megoldas/RangedStack.java), teszt: [RangedStackTest.java](Megoldas/RangedStackTest.java)
