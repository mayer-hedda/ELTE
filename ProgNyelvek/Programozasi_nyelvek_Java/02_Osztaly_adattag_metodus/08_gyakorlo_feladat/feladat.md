# 3. gyakorló feladat

*Modul: 2. Osztály, adattag, metódus*  
*Canvas: https://canvas.elte.hu/courses/66751/assignments/512007*

Készítsd el a `Segment` osztályt, mely egy szakaszt reprezentál! A szakasz objektumok ábrázolásához a két végpont koordinátáit tároljuk el. Az adattagok `x1`, `y1`, `x2`, `y2` legyenek, mind `double` típusú.

Írj az osztályba egy `line()` metódust, mely visszaad egy olyan `Line` objektumot, amely a szakaszra illeszkedő egyenest reprezentál!

Írj az osztályba egy `contains(p)` műveletet, mely eldönti, hogy egy `p` pont rajta van-e a szakaszon!

Készíts `orientation(p)` metódust a `Segment` osztályba, mely eldönti, hogy a szakasz kezdőpontjából a végpontjába mutató vektor, valamint a szakasz végpontjából a paraméterként kapott `p` pontba mutató vektor milyen orientációjú! A metódus adjon vissza 0-t, ha a `p` rajta van a szakasz által meghatározott egyenesen, adjon vissza pozitív értéket, ha a két vektor az óramutató járásával megegyező irányban van egymással, illetve negatív értéket, ha az óramutató járásával ellenkező irányú! Ez elég egyszerű: ha a `p` pont koordinátáit x3 és y3 jelöli, akkor a metódus az alábbi kifejezést adja vissza.

(y2−y1)(x3−x2)−(y3−y2)(x2−x1)

Készíts egy `intersects(s)` metódust, mely visszaadja, hogy a szakasznak van-e közös pontja a paraméterként kapott `s` szakasszal! A megoldáshoz használd az alábbi segítséget!

[Geometry1x1.pdf](http://www.dcs.gla.ac.uk/~pat/52233/slides/Geometry1x1.pdf)
