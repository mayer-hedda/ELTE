# 5. GREP

*Modul: 7. I/O, kivétel*  
*Canvas: https://canvas.elte.hu/courses/66751/assignments/512018*

A [`FileContentStructureTest`](Melleklet/FileContentStructureTest.java) szerint írjuk meg a `textfile.lookup.FileContent.contentLineCount()` metódust. Ez egy fájlnevet és egy szöveget kap meg, és megadja, a fájl hány sorában található meg ez a szöveg.

- Tipp: [a `String` osztály dokumentációjában](https://docs.oracle.com/en/java/javase/23/docs/api/java.base/java/lang/String.html#method-summary) található egy hasznos metódus ehhez.

A `textfile.lookup.FileContent.contentLineNumbers()` metódus szintén egy fájlnevet és egy szöveget kap meg, és egy tömbben visszaadja az összes olyan sor sorszámát (egytől számozva), amelyben a szöveg megtalálható.

Mindkettő tesztelendő.

Megoldás: [FileContent.java](Megoldas/FileContent.java), teszt: [FileContentTest.java](Megoldas/FileContentTest.java)
