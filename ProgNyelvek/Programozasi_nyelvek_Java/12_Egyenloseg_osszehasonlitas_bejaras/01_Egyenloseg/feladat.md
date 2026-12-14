# 1. Egyenlőség

*Modul: 12. Egyenlőség, összehasonlítás, bejárás*  
*Canvas: https://canvas.elte.hu/courses/66751/assignments/511965*

Írjunk a `DoubleVector` osztályához saját `equals()` és `hashCode()` metódusokat! Készítsünk unit test-eket az `equals()` és `hashCode()` metódusok "szerződésében" foglalt elvárások alapján!

```java
class DoubleVector
{
    double[] coords;

    public DoubleVector(double x1, double x2)
    {
        this.coords = new double[2];
        this.coords[0] = x1;
        this.coords[1] = x2;
    }

    public String toString()
    {
        return "(" + this.coords[0] + "," + this.coords[1] + ")";
    }
}
```

```java
class Main
{
    public static void main(String[] args)
    {
        System.out.println(new DoubleVector(2, 3).equals(new DoubleVector(2, 3)));
        System.out.println(new DoubleVector(2, 3).equals(new DoubleVector(2, 2)));

        HashSet<DoubleVector> exampleSet = new HashSet<DoubleVector>();
        exampleSet.add(new DoubleVector(0, 0));
        exampleSet.add(new DoubleVector(3, -7));
        exampleSet.add(new DoubleVector(3, -7));
        System.out.println( "size of HashSet: " + exampleSet.size());
        System.out.println( "items of HashSet: " + exampleSet);
    }
}
```
