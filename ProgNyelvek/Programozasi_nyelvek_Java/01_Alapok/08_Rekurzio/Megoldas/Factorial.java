public class Factorial {
    public static void main(String[] args) {
        if (args.length < 1) {
            System.err.println("You have to pass one argument.");
            System.exit(1);
        }

        int n = Integer.parseInt(args[0]);
        int i;
        long result = 1;
        for(i = 2; i <= n; i++) {
            result *= i;
        }
        System.out.println(n + "!=" + result);
    }
}