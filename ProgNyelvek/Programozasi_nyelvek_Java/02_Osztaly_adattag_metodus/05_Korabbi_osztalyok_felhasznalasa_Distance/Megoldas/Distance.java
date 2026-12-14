public class Distance {
    public static void main(String[] args) {
        Point p = null;
        double distance = 0;

        for (int i = 0; i < args.length; i += 2) {
            Point p2 = new Point();
            p2.x = Integer.parseInt(args[i]);
            p2.y = Integer.parseInt(args[i + 1]);
            if (p != null) {
                distance += p.distance(p2);
            }
            p = p2;
        }

        System.out.println(distance);
    }
}
