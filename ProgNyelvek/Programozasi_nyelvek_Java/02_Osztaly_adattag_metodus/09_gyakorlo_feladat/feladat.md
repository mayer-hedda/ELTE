# 4. gyakorló feladat

*Modul: 2. Osztály, adattag, metódus*  
*Canvas: https://canvas.elte.hu/courses/66751/assignments/512016*

Készítsd el a `Rectangle` osztályt, mely a koordinátatengelyekkel párhuzamos oldalú téglalapok ábrázolására alkalmas! A `Rectangle` objektumukban tároljuk el valamelyik csúcspontjuk `x` és `y` koordinátáját, valamint a téglalap szélességét és magasságát. Ez négy adattagot jelent: `x`, `y`, `width` és `height`. Legyen mindegyik típusa dupla-pontosságú lebegőpontos típus!

A szélesség és a magasság felvehet negatív értéket is. Legyen például az `r` négy adattagja rendre 1, 5, 6, -2. Ekkor az `r` bal alsó csúcsának koordinátái 1 és 3 lesznek.

Definiáld a `Rectangle` objektumokon a `topLeft()`, a `topRight()`, a `bottomLeft()` és a `bottomRight()` metódusokat, melyek mindegyike egy `Point` objektumot ad vissza, értelemszerűen a téglalap megfelelő csúcsának a koordinátáit.

A `Rectangle` osztályhoz készíts egy főprogramot, mely meghatározza a parancssori argumentumaként kapott téglalapok befoglaló téglalapjának csúcspontjait! A főprogram parancssori argumentumai számok legyenek (legalább 4). Minden számnégyes egy `Rectangle` objektumot határoz meg. Ezeket kell feldolgozni, és a végén kiírni a befoglaló téglalap bal alsó és jobb felső csúcsainak koordinátáit.

```
$ java RectangleMain 3 5 1 -7 2 5 8 8
Bounding rectangle: 2.0;-2.0 - 10.0;13.0
```

A fenti példa két téglalap befoglaló téglalapját határozza meg. Az első téglalap egyik csúcsa (3,5) koordinátájú, szélessége 1, magassága -7. A másik téglalap egyik csúcsa (2,5) koordinátájú, szélessége és magassága egyaránt 8. Az eredményként kapott befoglaló téglalap bal alsó csúcsa (2,-2), jobb felső csúcsa (10,13), amely egyébként a második kapott téglalap jobb felső csúcsa is.

Segítség: a befoglaló téglalap bal alsó csúcsának x-koordinátájának meghatározásához keresd meg a legkisebb értéket a kapott téglalapok bal alsó csúcsának x-koordinátái között, stb.
