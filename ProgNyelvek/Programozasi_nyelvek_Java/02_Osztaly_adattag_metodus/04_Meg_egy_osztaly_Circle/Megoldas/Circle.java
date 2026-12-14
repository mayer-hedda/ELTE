public class Circle {
    double x;
    double y;
    double radius;

    void enlarge(double f) {
        radius *= f;
    }

    double getArea() {
        return radius * radius * Math.PI;
    }
}
