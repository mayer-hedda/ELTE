# 4. gyakorló feladat

*Modul: 1. Alapok*  
*Canvas: https://canvas.elte.hu/courses/66751/assignments/512017*

Írjunk programot, mely kiszámítja egy szám négyzetgyökét a babilóniai módszerrel.

Az S szám négyzetgyökének megállapításához számoljuk ki az alábbi xn sorozat első néhány elemét. A program kérje be az S számot, és kérjen be egy ε pontosságot. A számolást addig folytassuk, amíg két egymást követő xi érték különbsége nagyobb, mint ε. A sorozat legutolsó kiszámított elemét írjuk ki.

x0=S2xn+1=12(xn+Sxn)

Egy szöveget a `Double.parseDouble(...)` függvénnyel konvertálhatunk `double` típusúvá.
