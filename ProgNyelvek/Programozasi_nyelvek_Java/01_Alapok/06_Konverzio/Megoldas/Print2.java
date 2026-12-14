public class Print2 {
    public static void main(String[] args) {
        if (args.length < 2) {
            System.err.println("You have to pass two arguments.");
            System.exit(1);
        }

        int i;
        for(i = Integer.parseInt(args[0]); i <= Integer.parseInt(args[1]); i++) {
            System.out.println((double)i/2);
        }
        System.out.println("Altogether " + (i - 1) + " numbers are printed.");
    }
}