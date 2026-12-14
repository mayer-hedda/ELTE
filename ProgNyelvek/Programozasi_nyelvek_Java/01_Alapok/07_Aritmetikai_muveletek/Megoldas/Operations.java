public class Operations {
    public static void main(String[] args) {
        if (args.length < 2) {
            System.err.println("You have to pass two arguments.");
            System.exit(1);
        }

        int m = Integer.parseInt(args[0]);
        int n = Integer.parseInt(args[1]);

        System.out.println(m + "+" + n + "=" + (m + n));
        System.out.println(m + "-" + n + "=" + (m - n));
        System.out.println(m + "*" + n + "=" + (m * n));
        if (n != 0) {
            System.out.println(m + "/" + n + "=" + (m / n));
            System.out.println(m + "%" + n + "=" + (m % n));
        }
    }
}