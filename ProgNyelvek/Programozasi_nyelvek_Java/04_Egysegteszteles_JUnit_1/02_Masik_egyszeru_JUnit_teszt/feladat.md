# 2. Másik egyszerű JUnit teszt

*Modul: 4. Egységtesztelés: JUnit (1)*  
*Canvas: https://canvas.elte.hu/courses/66751/assignments/511984*

Készítsünk [háromszögszámokat](https://hu.wikipedia.org/wiki/H%C3%A1romsz%C3%B6gsz%C3%A1mok) kiszámító `static famous.sequence.TriangularNumbers.getTriangularNumber()` metódust.

- A tesztelő kód a `famous.sequence.TriangularNumbersTest` osztályba kerüljön.
- Ehhez is jár mellékelt [strukturális tesztelő](Melleklet/TriangularNumbersStructureTest.java) és [suite](Melleklet/TriangularNumbersTestSuite.java) is, ezeknek is rendben le kell futniuk.
   - A fájlokat a megfelelő könyvtárba kell elhelyezni, különben nem működnek.

Kipróbálandók a következő bemenetek.

- nulla
- egy
- [a számra, ami a fiatal Gauss anekdotájában szerepel](https://hu.wikipedia.org/wiki/Carl_Friedrich_Gauss#Fiatalkora)
- mínusz egy
- más negatív szám

A tesztelőbe írjunk szándékosan egy rossz tesztesetet is, direkt elrontott elvárt eredménnyel. Vizsgáljuk meg a futtatás eredményét, benne az összefoglalóval és a *stack trace*  részleteivel.

Az osztályba kerüljön `getTriangularNumberAlternative()` is. Ez a képlettel dolgozzon, és adja ugyanazt a kimenetet, mint `getTriangularNumber()`.

- A tesztelő próbálja ezt is ki.

Megoldás: [TriangularNumbers.java](Megoldas/TriangularNumbers.java), [TriangularNumbersTest.java](Megoldas/TriangularNumbersTest.java)
