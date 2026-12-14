# 1. gyakorló feladat

*Modul: 3. Csomagkezelés*  
*Canvas: https://canvas.elte.hu/courses/66751/assignments/511976*

A `zoo.animal.Panda` osztály egy pandát reprezentál.

1. Az osztály a panda nevének, életkorának és tartózkodási országának eltárolására alkalmas. Ehhez értelemszerű típusú és nevű adattagokat kell használni.
2. Az osztálynak két konstruktora van.
   1. Az első egy újszülött pandát ír le: megkapja és eltárolja a másik két adatát.
   2. A másik konstruktor a név kivételével kapja meg az adatokat. Ennek a pandának az legyen a neve, hogy `Y years old foundling from C`, ahol `Y` és `C` helyén az életkor és az ország szerepel.
3. Az osztály rendelkezik egy `happyBirthday()` metódussal is. Ez kiírja a panda nevét, országát és az eggyel megnövekedett életkorát is. A metódus egy számot is kap paraméterül (`limitYear`), amennyiben az életkor ezt meghaladja, akkor a pandát visszaköltöztetik a Kínai Népköztársaságba.
4. A `zoo.keeper.Crikey` főprogramja próbálja ki a fentieket!
