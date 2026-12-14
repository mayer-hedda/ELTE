public class PointMain1 {
    public static void main(String[] args) {
        Point1 p = new Point1();
        p.x = 3;
        p.y = 4;
        System.out.println("p = (" + p.x + ", " + p.y + ")");
        p.move(2, 1);
        System.out.println("p = (" + p.x + ", " + p.y + ")");
        p.mirror(0, 0);
        System.out.println("p = (" + p.x + ", " + p.y + ")");
    }
}
