# 1. Saját osztálystruktúra

*Modul: 10. Öröklődés*  
*Canvas: https://canvas.elte.hu/courses/66751/assignments/511974*

Készítsünk a [`BookSuite`](Melleklet/BookSuite.java) alapján könyveket.

Az [`Book`](Melleklet/BookStructureTest.java) osztály mindkét konstruktora az `initBook` metódust hívja meg. A paraméter nélküli konstruktor a `default...` mezők szerint tölti fel az adattagokat, a másik előbb megvizsgálja a kapott adatokat a `checkInitData` metódus segítségével. A vizsgálat `IllegalArgumentException` kivételt vált ki, ha az `author` szöveg rövidebb két betűnél, a `title` rövidebb négy betűnél, vagy ha `pageCount` nem pozitív szám.

A könyv ára az oldalszámmal megegyező összeg.

Teszteléshez használjuk az alábbi három könyvet.

```
John Steinbeck, Of Mice and Men, 107
Kozsik Tamás, Java programozás, 234
Alan Alexander Milne, Winnie-the-Pooh, 145
```

A könyvek elvárt szöveges alakja az alábbi. A `decode()` metódus ilyen szövegekből alakít ki könyveket, tesztelendő, hogy a visszakapott könyvek egyes adatai megegyeznek-e az eredeti példányéival.

- Tipp: szövegek elejéről és végéről a felesleges szóközök a `strip()` metódussal távolíthatók el.

```
John Steinbeck: Of Mice and Men; 107
Kozsik Tamás: Java programozás; 234
Alan Alexander Milne: Winnie-the-Pooh; 145
```

A `getShortInfo()` rövidített alakban írja le a könyvet. A szerzők neveit iniciálékkal rövidíti, ezt a `getAuthorWithInitials()` valósítsa meg egy `StringBuilder` használatával.

```
J. Steinbeck: Of M; 107
K. Tamás: Java; 234
A. A. Milne: Winn; 145
```

Tesztelendő továbbá, hogy olyan könyveket, amelyek nem mennek át a `checkInitData` vizsgálatain, nem tudunk létrehozni, és [`InvalidBookException`](Melleklet/InvalidBookExceptionStructureTest.java) kivételt váltanak ki. Tesztelendő, hogy ezek a kivételek tartalmazzák a könyv leendő szerzőjét és címét.

**Gyermekosztály** : [`EBook`](Melleklet/EBookStructureTest.java)

Az [`EBook`](Melleklet/EBookStructureTest.java) osztály konstruktora egy `Book` példány mellett a három új mezőnek megfelelő adatokat kap meg, ez utóbbiakat eltárolja.

A könyv ára az oldalszámnál `pdfSize` értékkel több.

Ha a fenti könyvek `pdfSize` értéke rendre 5, 10000 és 8, akkor a szöveges reprezentációik az alábbiak legyenek. Itt a vásárlók szemét megtévesztő évtizedes gyakorlat szerint a valós árnál `0.01` egységgel kevesebb van feltüntetve, ha az ár `1000` egység vagy kevesebb.

```
EBook(John Steinbeck: Of Mice and Men; 107, $111.99)
EBook(Kozsik Tamás: Java programozás; 234, 10233 Ft)
EBook(Alan Alexander Milne: Winnie-the-Pooh; 145, £152.99)
```

Ezeket dekódolni nehéz lenne, a `decode()` metódus váltson ki `UnsupportedOperationException` kivételt.

**Gyermekosztály** : [`PrintedBook`](Melleklet/PrintedBookStructureTest.java)

Egy [`PrintedBook`](Melleklet/PrintedBookStructureTest.java) a `Book` szokásos adatai mellett kaphasson meg egy [`CoverType`](Melleklet/CoverTypeStructureTest.java) értéket, amit tároljon el az adattagba. Egy `PrintedBook` a szokásos könyveknél hat oldallal többel rendelkezik.

Egy `PrintedBook` példányt egy `Book` példány adatai segítségével is elő lehessen állítani. Ez legyen mindig keménykötésű. Ez a konstruktor hívjon át az előzőre.

A könyv ára az oldalszám többszöröse legyen: puhafedelű könyvek esetén kétszerese, keménykötésűek esetén háromszorosa.

Amennyiben a könyveket a második konstruktorral állítjuk elő, a szöveges reprezentációjuk az alábbi alakú legyen.

```
John Steinbeck: Of Mice and Men; 113 (HARDCOVER)
Kozsik Tamás: Java programozás; 240 (HARDCOVER)
Alan Alexander Milne: Winnie-the-Pooh; 151 (HARDCOVER)
```

Ezt könnyű dekódolni, a `decode()` metódus itt legyen megvalósítva.

- Tipp: mivel a zárójelek a `String` osztály `split()` metódusában speciális jelentésűek, így használandó: `txt.split("[(]")`

**Könyvgyűjtemény**

A [`BookCollection`](Melleklet/BookCollectionStructureTest.java) tároljon el sok könyvet egy listában, és ezeket lehessen elmenteni és betölteni az alábbi formátumban.

```
Book--John Steinbeck: Of Mice and Men; 107
Book--abcd: ABCD; 123
EBook--EBook(abcd: ABCD; 123, 356.99$)
PrintedBook--abcd: ABCD; 129 (HARDCOVER)
```

Ha `EBook` vagy érvénytelen adatú könyv érkezne, a helyére egy [`DamagedBook`](Melleklet/DamagedBookStructureTest.java) példány kerüljön.

A mentést és töltést próbáljuk ki üres listával, egyetlen (alapértelmezett adatokkal elkészített) könyves listával, és egy mindenfélet (`EBook` és `PrintedBook` könyvet egyaránt tartalmazó) listával.

Megoldás: [Book.java](Megoldas/Book.java), [EBook.java](Megoldas/EBook.java), [PrintedBook.java](Megoldas/PrintedBook.java), [CoverType.java](Megoldas/CoverType.java), [DamagedBook.java](Megoldas/DamagedBook.java), [InvalidBookException.java](Megoldas/InvalidBookException.java), [BookCollection.java](Megoldas/BookCollection.java), [BookCollectionTest.java](Megoldas/BookCollectionTest.java), [BookTest.java](Megoldas/BookTest.java)
