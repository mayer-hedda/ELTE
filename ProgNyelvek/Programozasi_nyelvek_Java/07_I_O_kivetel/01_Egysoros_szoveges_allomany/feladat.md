# 1. Egysoros szöveges állomány

*Modul: 7. I/O, kivétel*  
*Canvas: https://canvas.elte.hu/courses/66751/assignments/511966*

A [`SingleLineFileStructureTest`](Melleklet/SingleLineFileStructureTest.java) alapján írjuk meg a `text.to.numbers.SingleLineFile.addNumbers()` metódust, ami egy fájlnevet vesz át, és az első sorában található számok összegével tér vissza.

- Ha nem létezik a fájl, az `IOException` kivétel terjedjen ki a metóduson kívülre.
- Ha a fájl üres, váltsunk ki `IllegalArgumentException` kivételt `Empty file` üzenettel.
- A fájl első sorának minden olyan szavát, ami nem értelmezhető `int` értékként, írjuk ki a `System.err` hibafolyamra. Erre ugyanúgy lehet írni, mint a `System.out` folyamra.
- A fájl használatának a végén erőforráskezelő try eszközzel garantáljuk a fájl bezárását.

Készítsük el az alábbi teszteseteket.

- A két kivételes eset tesztelése.
   - A tesztelő metódus egyszerűen kapja el a kivételeket.
      - Ha mégse váltódna ki kivétel, hívjuk meg a `fail()` metódust. Ez kaphat egy hibaüzenetet is.
      - A második esetben a kivétel szövege így kérhető le: `e.getMessage()`.
   - Mj.: a JUnit `assertThrows()` metódusával még elegánsabb megoldás adható, de ez egy haladóbb szintű eszköz, nem célunk használni.
- Egy érvényes fájl tesztelése, melynek első sora `1 2 not text 3 -123` tartalmú.
   - A kimenetre kiírt szövegeket nem teszteljük JUnit segítségével, de ott kell lenniük.
- Mj.: a fentiek nem valódi egységtesztek, mert a fájlrendszert is használják.

Megoldás: [SingleLineFile.java](Megoldas/SingleLineFile.java), teszt: [SingleLineFileTest.java](Megoldas/SingleLineFileTest.java)
