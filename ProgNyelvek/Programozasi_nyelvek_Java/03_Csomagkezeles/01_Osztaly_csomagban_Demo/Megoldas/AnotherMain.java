package pointless;

import point2d.Point;

public class AnotherMain {
    public static void main(String[] args) {
        Point p1 = new Point();
        p1.x = 4.0;
        p1.y = 3.0;
        System.out.println("p1 = (" + p1.x + ", " + p1.y + ")");
        p1.move(5.0, 6.0);
        System.out.println("p1 = (" + p1.x + ", " + p1.y + ")");
        p1.mirror(1.0, 1.0);
        System.out.println("p1 = (" + p1.x + ", " + p1.y + ")");
    }
}
