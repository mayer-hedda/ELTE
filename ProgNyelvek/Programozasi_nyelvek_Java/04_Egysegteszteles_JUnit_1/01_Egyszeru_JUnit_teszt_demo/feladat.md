# 1. Egyszerű JUnit teszt (demó)

*Modul: 4. Egységtesztelés: JUnit (1)*  
*Canvas: https://canvas.elte.hu/courses/66751/assignments/511967*

Írjunk `fib()` metódust a `famous.sequence.Fibonacci` osztályba, amely egy `n` számot kap meg, és kiadja [az `n`-edik Fibonacci-számot](https://hu.wikipedia.org/wiki/Fibonacci-sz%C3%A1mok). Feltesszük, hogy az `n` bemenet kis, pozitív szám.

Teszteljük a következőképpen.

- A metódus kapjon `static` minősítőt. Erről a kulcsszóról részletesebben később lesz szó.
- A mellékelt [`famous.sequence.FibonacciStructureTest`](Melleklet/FibonacciStructureTest.java) használata.
   - Ezt a csomagjának megfelelő könyvtárba kell elhelyezni.
   - Ez a `CheckThat` eszközt használja, aminek szintén elérhetőnek kell lennie.
   - Fordítás és futtatás. A parancsokat lásd a demó [`zip`](Melleklet/junit6-checkthat-demo.zip) fájlban.
      - Először a `FibonacciStructureTest` osztályt fordítsuk.
      - Most a `Fibonacci.java` osztályt külön paranccsal kell lefordítani, mert a tesztelő nem hivatkozik rá közvetlenül, és így az előző fordításban a `javac` nem keresi meg.
      - Futtassuk a teszteket.
- Készítsünk `famous.sequence.FibonacciTest` tesztelőt.
   - Ebben legyen teszt néhány konkrét `n` értékre.
   - Próbáljuk ki a paraméterezett tesztelőt is.
   - Fordítás és futtatás.
      - A folyamat jobb megértése érdekében töröljük le a korábban elkészült összes `.class` fájlt. (A `.java` fájlok maradjanak meg!)
      - Fordítsuk le a `FibonacciTest` kódját. Ez a `Fibonacci.java` fájlt is megtalálja és lefordítja.
      - Futtassuk a teszteket.
- A mellékelt [`famous.sequence.FibonacciTestSuite`](Melleklet/FibonacciTestSuite.java) használata.
   - Ezt is a csomagjának megfelelő könyvtárba kell elhelyezni.
   - Ismét töröljük le a korábban elkészült összes `.class` fájlt.
   - Fordítsuk le a `FibonacciTestSuite` kódját. Ezúttal `Fibonacci.java` és a két korábbi tesztelő is lefordul.
   - Futtassuk a teszteket.

Megoldás: [Fibonacci.java](Megoldas/Fibonacci.java), [FibonacciTest.java](Megoldas/FibonacciTest.java)
