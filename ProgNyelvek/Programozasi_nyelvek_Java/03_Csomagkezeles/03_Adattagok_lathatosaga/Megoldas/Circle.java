package plane;

public class Circle {
    private double x;
    private double y;
    private double radius;

    public Circle(double newX, double newY, double newRadius) {
        x = newX;
        y = newY;
        if (newRadius <= 0) {
            throw new IllegalArgumentException("Radius must be positive.");
        }
        radius = newRadius;
    }

    public Circle() {
        radius = 1;
    }

    public double getX() {
        return x;
    }

    public double getY() {
        return y;
    }

    public double getRadius() {
        return radius;
    }

    public void setX(double newX) {
        x = newX;
    }

    public void setY(double newY) {
        y = newY;
    }

    public void setRadius(double newRadius) {
        if (newRadius <= 0) {
            throw new IllegalArgumentException("Radius must be positive.");
        }
        radius = newRadius;
    }

    public double getArea() {
        return radius * radius * Math.PI;
    }
}
