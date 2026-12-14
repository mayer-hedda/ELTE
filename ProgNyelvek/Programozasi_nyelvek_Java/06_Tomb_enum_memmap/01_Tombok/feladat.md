# 1. Tömbök

*Modul: 6. Tömb, enum, memmap*  
*Canvas: https://canvas.elte.hu/courses/66751/assignments/511975*

Készítsük el az [`ArrayUtilStructureTest`](Melleklet/ArrayUtilStructureTest.java) osztályban leírt szerkezetű programot. Ez egy tömb maximális elemét számítja ki az alábbi módokon. A visszatérési érték mindegyik esetben ugyanaz, a kiszámítás módja azonban eltérő.

- `max()`: a tömb elemeit indexelve járjuk be a tömböt, az eddig érintett rész maximumát számon tartva, és lecserélve, ha az indexelt tömbelem ennél nagyobb
   - Üres tömb maximuma legyen `0`.
   - Nemüres tömbre az érintett rész maximuma az `Integer.MIN_VALUE` értékről induljon.
   - A csere egy egyszerű `if` vizsgálattal történjen.
- `max2()`: hasonlóan, de a csere a `?:` operátorral történjen
- `max3()`: hasonlóan, de a csere a `Math.max()` hívással történjen
- `max4()`: hasonlóan, de a ciklus ne indexelő, hanem bejáró legyen

Írjuk meg az alábbi funkcionális teszteket.

- `maxLength0`: üres tömb maximuma `0`
   - Mind a négy metódust próbáljuk ki.
   - A fentebb említett “Megengedett egyszerűsítés” továbbra is él.
- `maxLength1`: egyelemű tömböt tesztel
   - Paraméterezett tesztelővel próbáljuk ki, ami az egyetlen elem értékét több módon állítja be.
   - Az értékek között szerepeljen `0`, `1`, nagy értékek, negatív értékek.
- `maxLength2`: kételemű tömböt tesztel
   - Paraméterezett tesztelővel próbáljuk ki, ami egy `min` és egy `max` értéket használ.
   - Mind a négy metódust próbáljuk ki úgy is, hogy az értékek `min, max` sorrendben szerepelnek a tömbben, és úgy is, hogy a sorrendjük `max, min`.

A `minMax()` metódus a tömb minimumát és maximumát egy kételemű tömbben adja ki.

- A megvalósítás a maximum/minimum meghatározására a fenti lehetőségek közül bármelyiket használhatja.
- Tipp: szükség lesz az `Integer.MAX_VALUE` értékre.
- Készüljenek ehhez funkcionális tesztek: `minMaxLengthN`, ahol `N=0, 1, 2`.

A `array.util.main.Main.main()` metódus próbálja ki a kódot úgy, hogy a felhasználó kézzel adja meg az adatokat.

- Először az `arrayLenTxt` változóba olvassuk be a tömb hosszát, és alakítsuk számmá az `arrayLen` változóba.
- Ezután készítsünk egy `arrayLen` méretű tömböt.
- Utána olvassunk be `arrayLen` bemenetet, és tároljuk el számként a tömb elemeiben.
- Végül írjuk ki a tömböt magát és a fenti metódusok segítségével meghatározott minimumát/maximumát.
   - A tömbök `System.out.println(array)` módon kiírva nem mutatják meg az elemeiket…
   - … ezért `System.out.println(Arrays.toString(array))` használatával lehet őket kiíratni, ahol az osztály teljes neve `java.util.Arrays`.
   - A `minMax()` adta tömböt is így írjuk ki.

Test suite: [ArrayUtilStructureTest](Melleklet/ArrayUtilTestSuite.java)

Megoldás: ArrayUtil.java *(zárolt fájl, nem letölthető)* és ArrayUtilTest.java *(zárolt fájl, nem letölthető)*
