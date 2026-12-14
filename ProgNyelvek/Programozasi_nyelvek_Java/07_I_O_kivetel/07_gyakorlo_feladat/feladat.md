# 2. gyakorló feladat

*Modul: 7. I/O, kivétel*  
*Canvas: https://canvas.elte.hu/courses/66751/assignments/511992*

A `file.line.SumChecker.main()` kódja nyissa meg olvasásra a `sum_input.txt` fájlt, írásra a `sum_output.txt` fájlt. Az előbbi tartalma ilyen:

```
7 2,5,-7,6,9
-2 2,5,-7,6,9
12 2,5,-7,6,9
12 2,6,5,-7,6,9
```

Készítsünk kódot, ami soronként megkeresi, hogy az első szám előáll-e a felsoroltak közül két szám összegeként.

- Két, egymásba ágyazott ciklussal kell bejárni a számokat.
- Ugyanazt a számot nem szabad kétszer felhasználni: a harmadik sorban nem `12=6+6` az eredmény.

A kimenetbe ez kerüljön:

```
7=2+5
-2=5+-7
12 none
12=6+6
```

Tipp: az alábbi `continue` utasítás hasznos lehet:

```java
outer:
ciklus (...) {
    ciklus (...) {
        ...
        continue outer;
    }
}
```

Strukturális teszt: [SumCheckerStructureTest.java](Melleklet/SumCheckerStructureTest.java)

Megoldás: [SumChecker.java](Megoldas/SumChecker.java)
