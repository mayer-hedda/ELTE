# 2. Tömbök és láthatóság

*Modul: 6. Tömb, enum, memmap*  
*Canvas: https://canvas.elte.hu/courses/66751/assignments/511990*

Készítsük el a [`SectorTimerTestSuite`](Melleklet/SectorTimerTestSuite.java) osztályban és a [SectorTimerStructureTest.java](Melleklet/SectorTimerStructureTest.java), [LapTimerStructureTest.java](Melleklet/LapTimerStructureTest.java), [LapTimerTestSuite.java](Melleklet/LapTimerTestSuite.java), [WrongSectorTimer1StructureTest.java](Melleklet/WrongSectorTimer1StructureTest.java), [WrongSectorTimer2StructureTest.java](Melleklet/WrongSectorTimer2StructureTest.java) strukturális tesztekben leírt szerkezetű programokat. Ezek egy versenyautó köreinek időmérését próbálják megvalósítani, az utolsó kivételével szándékosan rosszul.

Először a `race.car.WrongSectorTimer1` osztályt készítsük el. *Szándékosan rontsuk el úgy* , hogy az adattagjai `public` láthatóságúak legyenek. Próbáljuk ki a következőket.

- A következő tesztesetek mind úgy indulnak, hogy egy `1, 2, 3` tartalmú tömbbel példányosítani kell az osztályt.
   - Kísérletező kedvűeknek: `@BeforeEach` használatával még elegánsabb megoldás adható.
- `seemsGood`: az adattag három elemű tömb a megfelelő értékekkel
- `setArrayElemsBreaksEncapsulation`: a tömb mező egyes értékeit közvetlenül el lehet érni és be lehet állítani; ez a hosszát nem változtatja meg
   - Ez a teszt (és a következő) szokatlan, mert egy **direkt rossz**  megvalósítást próbál ki.
   - Éppen ezért akkor zöld (elfogadott), ha **rosszul működik az osztály** .
- `setArrayElemsBreaksEncapsulation`: az adattagban a tömb teljesen lecserélhető, ez megváltoztatja a hosszát és az értékeit is

Próbáljuk megjavítani: készítsük el a `race.car.WrongSectorTimer2` osztályt. Az adattag láthatósága legyen most `private`, de a getterek, setterek és a konstruktor megvalósítása legyen naívan egyszerű.

- Most már nem elérhető kívülről az adattag. Ez helyes.
- `seemsGood`: mint korábban
- `constructorBreaksEncapsulation`: a `WrongSectorTimer2` példányt egy lokális változóban levő, `1, 2, 3` tartalmú tömb inicializálja, majd írjuk a tömb elemeit
   - Ez a `timer.getSectorTimes()` eredményének hosszát nem változtatja meg.
   - Ellenőrzendő: a `timer.getSectorTimes()` és `timer.getSectorTime()` eredményeként viszont így más eredmény adódik.
- `getterBreaksEncapsulation`: írjuk a `timer.getSectorTimes()[n]` értékeket
   - Ez a `timer.getSectorTimes()` eredményének hosszát nem változtatja meg, de az elemeket igen.
- `setterBreaksEncapsulation`: a setternek egy `4, 5, 6, 7` tartalmú, lokális változóban tárolt tömb átadása, majd a változón keresztül a tömbelemek módosítása
   - Ez a reprezentáció tömb hosszát és értékeit is módosítja.

Most tényleg javítsuk meg az enkapszulációt: `race.car.SectorTimer` osztály.

- A konstruktor, getter, setter egyaránt készítsen másolatot annak során, hogy átveszi/kiadja a reprezentáció tömbjét.
   - Még jobb, ha a konstruktor és a setter egy közös, privát `initSectorTimes` segédfüggvényre hív át.
- A tesztelőben legyen `constructorEncapsulatesWell`, `getterEncapsulatesWell` és `setterEncapsulatesWell` metódus.
   - Ezek ugyanazt próbálják ki, mint a fentiek, és ugyanazokat az `assertX` vizsgálatokat hajtsák végre.
   - Figyeljük meg, hogy az enkapszuláció most jól működik: nem tudunk kívülről ,,betörni’’ a reprezentációba.
- A konstruktornak/getternek/setternek legyen olyan változata is, ami a tömb másolását a `System.arraycopy` művelettel hajtja végre.
   - Célszerű aSectorelv: ne találjuk fel a spanyolviaszt, ha elérhető beépített/könyvtári/sztenderd megoldás/eszköz.
   - Mivel egy osztályban nem lehet két, azonos paraméterezésű konstruktor, az egyik kapjon egy extra `boolean` paramétert, amit nem használunk benne.
   - A konstruktor és a setter *vararg*  stílusban kapja meg a paramétereit, ne csak egyszerű tömbként.

Megoldás: SectorTimer.java *(zárolt fájl, nem letölthető)*, SectorTimerTest.java *(zárolt fájl, nem letölthető)*, WrongSectorTimer1.java *(zárolt fájl, nem letölthető)*, WrongSectorTimer1Test.java *(zárolt fájl, nem letölthető)*, WrongSectorTimer2.java *(zárolt fájl, nem letölthető)*, WrongSectorTimer2Test.java *(zárolt fájl, nem letölthető)*
