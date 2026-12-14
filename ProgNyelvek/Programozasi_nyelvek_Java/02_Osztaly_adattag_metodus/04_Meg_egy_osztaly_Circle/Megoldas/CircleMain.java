public class CircleMain {
    public static void main(String[] args) {
        Circle c = new Circle();
        c.x = 4;
        c.y = 5;
        c.radius = 3;
        System.out.println("Area: " + c.getArea());
        c.enlarge(2);
        System.out.println("Area: " + c.getArea());
        c.enlarge(0.5);
        System.out.println("Area: " + c.getArea());
    }
}
