# 4. Memóriatérkép

*Modul: 6. Tömb, enum, memmap*  
*Canvas: https://canvas.elte.hu/courses/66751/assignments/512011*

Rajzolj memóriatérképet (memory map) a következő Java program kommentben jelzett soraihoz. (Másképp: Rajzold fel a stack és heap pillanatnyi állapotát következő Java program végrehajtása során). A konstruktor paramétereitől tekintsünk el.

Az (5) végrehajtása után mely objektumokat törölheti a szemétgyűjtő?

Main.java:

```java
class Foo {
    private int x;

    public Foo(int initX) {
        x = initX;
    }
}

public class Main {
    public static void main(String[] args) {
        int counter = 10;       // (1)

        Foo obj;                // (2)
        obj = new Foo(5);       // (3)

        Foo obj2 = new Foo(7);  // (4)
        obj2 = obj;             // (5)

        // ...
    }
}
```

Írd át `Foo` konstruktorát hogy `initX` helyett `x` legyen a paraméter, tedd egyértelművé a `this` kulcsszóval, hogy melyik `x` azonosítóra hivatkozik.
