public class Point {
    double x;
    double y;

    public void move(double dx, double dy) {
        x += dx;
        y += dy;
    }

    public void mirror(Point p) {
        x = 2 * p.x - x;
        y = 2 * p.y - y;
    }

    public double distance(Point p) {
        return Math.sqrt((x - p.x) * (x - p.x) + (y - p.y) * (y - p.y));
    }
}
