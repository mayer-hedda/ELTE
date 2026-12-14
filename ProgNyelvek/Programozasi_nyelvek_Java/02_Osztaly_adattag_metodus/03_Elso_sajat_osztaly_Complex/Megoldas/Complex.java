public class Complex {
    double re;
    double im;

    double abs() {
        return Math.sqrt(re * re + im * im);
    }

    Complex add(Complex c) {
        Complex result = new Complex();
        result.re = re + c.re;
        result.im = im + c.im;
        return result;
    }

    Complex sub(Complex c) {
        Complex result = new Complex();
        result.re = re - c.re;
        result.im = im - c.im;
        return result;
    }

    
    Complex mul(Complex c) {
        Complex result = new Complex();
        result.re = re * c.re - im * c.im;
        result.im = re * c.im + im * c.re;
        return result;
    }
}