# 5. Szintaktikai hibák

*Modul: 1. Alapok*  
*Canvas: https://canvas.elte.hu/courses/66751/assignments/512021*

Az alábbi Java program feladata, hogy kiírja az 1-től 4-ig lévő számok felét.

Az elvárt kimenet:

```
0.5
1.0
1.5
2.0
Kiirtam 4 szamot
```

Javítsd ki a programot!

```java
public class Print {
    public static void main() {
        for(int i = 1; i < 4; i++) {
            System.out.Println(i/2);
        }
        i = 4;
        System.out.println("Kiirtam " + i + " szamot")
    }
}
```

Megoldás: [Print.java](Megoldas/Print.java)
