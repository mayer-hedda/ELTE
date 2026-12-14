public class ComplexMain {
    public static void main(String[] args) {
        Complex c1 = new Complex();
        c1.re = 3;
        c1.im = 4;
        System.out.println("|" + c1.re + " + " + c1.im + "i| = " + c1.abs());
        Complex c2 = new Complex();
        c2.re = 6;
        c2.im = 5;
        Complex c3 = c1.add(c2);
        System.out.println(c1.re + " + " + c1.im + "i + " + c2.re + " + " + c2.im + "i = " + c3.re + " + " + c3.im + "i");
        c3 = c1.sub(c2);
        System.out.println(c1.re + " + " + c1.im + "i - (" + c2.re + " + " + c2.im + "i) = " + c3.re + " + " + c3.im + "i");
        c3 = c1.mul(c2);
        System.out.println(c1.re + " + " + c1.im + "i * (" + c2.re + " + " + c2.im + "i) = " + c3.re + " + " + c3.im + "i");
    }
}
