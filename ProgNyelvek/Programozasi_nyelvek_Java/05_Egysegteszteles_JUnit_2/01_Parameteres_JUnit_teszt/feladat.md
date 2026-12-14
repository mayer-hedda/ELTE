# 1. Paraméteres JUnit teszt

*Modul: 5. Egységtesztelés: JUnit (2)*  
*Canvas: https://canvas.elte.hu/courses/66751/assignments/511973*

Készítsük el a `static math.operation.safe.Increment.increment()` metódust.

- Legyen `static` minősítőjű.
- Bemenete egy `int`.
- Ha a bemenete a legnagyobb ábrázolható egész, azzal tér vissza, különben a bemeneténél eggyel nagyobb egésszel.
   - Erre így lehet hivatkozni: `Integer.A_MEGFELELŐ_ADATTAG_NEVE`.
   - A keresett név [a Java API dokumentációból](https://docs.oracle.com/en/java/javase/19/docs/api/java.base/java/lang/Integer.html#field-summary) olvasható ki.

Ugyanebbe a csomagba készítsük el az `IncrementTest` osztályt az `increment()` működésének kipróbálására.

- Bemenete legyen nulla.
- Bemenete legyen a legkisebb ábrázolható egész.
- Bemenete legyen a legnagyobb ábrázolható egész.
- Bemenete legyen egy közepesen nagy, pozitív egész.
- Bemenete legyen egy közepesen nagy, negatív egész.
- Bemenete legyen `-1`.

Készítsünk egy hasonló tesztelő fájlt egy másik csomagba is, és próbáljuk ki ott is.

[Strukturális teszt](Melleklet/IncrementStructureTest.java) és [suite](Melleklet/IncrementTestSuite.java).

Megoldás: [Increment.java](Megoldas/Increment.java), [IncrementTest.java](Megoldas/IncrementTest.java)
