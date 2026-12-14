public class Greeting2 {
    public static void main(String[] args) {
        if (args.length > 0) {
            System.console().printf("Hello, %s!\n", args[0]);
        } else {
            System.console().printf("Hello, stranger!\n");
        }
    }
}
