# 1. gyakorló feladat

*Modul: 6. Tömb, enum, memmap*  
*Canvas: https://canvas.elte.hu/courses/66751/assignments/511977*

Rajzolj memóriatérképet (memory map) a következő Java programhoz. (Másképp: Rajzold fel a stack és heap pillanatnyi állapotát következő Java program végrehajtása során).

```java
class Foo {
    private int x;

    public Foo(int x) {
        this.x = x;
    }
}

public class Main {
    public static void main(String[] args) {
        Foo obj = new Foo(0);
        obj = new Foo(10);
        Foo obj2 = obj;
        int i = 1;
        obj2 = new Foo(20);
    }
}
```
