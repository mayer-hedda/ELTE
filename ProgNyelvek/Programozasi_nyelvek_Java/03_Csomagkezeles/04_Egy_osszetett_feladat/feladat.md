# 4. Egy összetett feladat

*Modul: 3. Csomagkezelés*  
*Canvas: https://canvas.elte.hu/courses/66751/assignments/512010*

Készíts `string.utils.IterLetter` osztályt!

1. Ennek a konstruktora `String` paraméterű.
   - Ha ez `null`, váltson ki `IllegalArgumentException` kivételt!
2. Az osztálynak legyen egy `printNext()` metódusa:
   - Ez egy új sorban írja ki a szöveg első karakterét, majd újabb hívásra a második karakterét és így tovább!
   - Ha a szöveg összes karakterét kiírtuk a képernyőre, akkor a metódus egy üres sort ír ki minden további hívásra!
3. Készítsd el a következő, főprogramot tartalmazó osztályokat: `Main` (a névtelen csomagban), `stringmain.Main`, `string.main.Main`, `string.utils.Main` és `string.utils.main.Main`!
   - Ezek közül egy kivételével mindegyiknek az a feladata, hogy áthívjon egy másik `main`re. Tehát egy négy hosszú híváslánc alakul ki.
      - A sorrend szabadon megválasztható.
      - Tipp: az `X` osztály `y` (osztályszintű) metódusát így lehet meghívni: `X.y(...)`.
         - Hogyan kell most leírni `X` nevét?
      - Hányfajta sorrend létezik?
      - Néhány sorrend érvénytelen. Melyek? Miért?
   - Az utoljára érintett főprogram két parancssori paramétert kap meg. A kód a `printNext` metódust annyiszor hívja meg a második paraméter szövegével, amennyi az első paraméterben kapott szám értéke!
   - Futtasd mindegyik főprogramot. Paraméterként válassz különféle szövegeket, az üreset is (ez `""` alakban adható át).
4. Az `IterLetter` `reset()` metódusa újrakezdi a szöveg végigjárását.
   - Tehát a soron következő `printNext` hívások az első karaktertől folytatják a kiírásokat.
   - A főprogramok egyszer hívják meg ezt a metódust `m` kiírás után, és még `k` kiírást tegyenek meg! Itt `m` és `k` a harmadik és negyedik parancssori paraméter.
5. Legyen az osztályban egy `hasNext()` metódus is! Ez pontosan akkor tér vissza igaz értékkel, ha van még kiírható betű.
   - A főprogramok hívják ezt meg az újrakezdés előtt és után, valamint közvetlenül a program befejeződése előtt!
