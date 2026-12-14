# 4. gyakorló feladat

*Modul: 3. Csomagkezelés*  
*Canvas: https://canvas.elte.hu/courses/66751/assignments/512015*

Készíts egy `game.utils.Vehicle` osztályt, amellyel egy játék járművét reprezentáljuk! Egy járműnek van modelid-je (`int`), rendszáma (`String`), és két színállapota (`color1`, `color2` `int` típusú adatok). A rendszámhoz készíts setter és getter metódusokat!

Készíts `game.Player` osztályt, amellyel egy játékost reprezentálunk! Egy játékosnak van neve (`String`), IP-címe (`String`), egészségi állapota (`int`) és lehet járműve (`Vehicle`) (ha nincsen, akkor tároljunk `null` értéket).

A játékos osztályhoz készíts `print()` metódust, amellyel ki lehet íratni egy játékos legfontosabb információit: nevét, IP-címét, egészségi állapotát, illetve járművének rendszámát (ha van)!

Készíts `game.Main` főprogramot, amelyben példányosít legalább 3 járművet és legalább 2 játékost! Az egyik játékoshoz tartozzon jármű! A főprogram írja ki a képernyőre a játékosok adatait!
