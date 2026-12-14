# 3. Fekete doboz tesztelés

*Modul: 5. Egységtesztelés: JUnit (2)*  
*Canvas: https://canvas.elte.hu/courses/66751/assignments/512001*

A `math.operation.textual.Adder.addAsText()` metódus két `String` paramétert vár.

- Ha mindkettő értelmezhető egész számként, az eredmény az összegük szövegesen.
- Hasonlóan működik, ha a bemenetek értelmezhetőek lebegőpontos számként.
- Ha a bemenetek nem szám jellegűek, az eredmény a következő szöveg: `Operands are not numbers`.
- Az implementáció forráskódja **nem**  elérhető, csak a `.class` *(zárolt fájl, nem letölthető)* fájl.
   - Ezt a megfelelő könyvtárba kell tenni.

Ugyanebbe a csomagba készítsük el az `AdderTest` osztályt, ami a következőket próbálja ki.

- `wrongInput`: legalább az egyik paraméter nem szöveges
- `addZero`: egy számhoz nullát adunk hozzá
   - Mindkét oldal lehessen a nulla.
   - Kipróbálandó: a nulla vagy a szám lebegőpontos.
- `add`: összeadunk két számot
   - Az összeadás mindkét sorrendben ugyanazt az eredményt adja.
   - Kipróbálandó: mindkét szám egész; mindkettő lebegőpontos; egyik ilyen, másik olyan.
- `addCommutative`: két szám összeadva a megadott sorrendben és ahhoz képest fordítva ugyanazt az eredményt adja.

Megengedett egyszerűsítés.

- Egy metódusba szabad egynél több `assertX` hívást is írni.
- Ez realisztikus kódban nem jó választás.
- Létezik erre jobb megoldás (`assertAll`), de az túlmutat a kurzus keretein.

A fentieket a következő módokon lehet bővíteni.

- Néhány (vagy akár mindegyik) feltétel több paraméterrel is kipróbálható (`@ParameterizedTest`).
- A `wrongInput` teszt kerüljön át az `AdderInvalidTest.java` fájlba. Egy test suite hívja meg mindkét osztályt.

Strukturális teszt: [AdderStructureTest.java](Melleklet/AdderStructureTest.java), suite: [AdderTestSuite.java](Melleklet/AdderTestSuite.java)

Megoldás: AdderTest.java *(zárolt fájl, nem letölthető)*
