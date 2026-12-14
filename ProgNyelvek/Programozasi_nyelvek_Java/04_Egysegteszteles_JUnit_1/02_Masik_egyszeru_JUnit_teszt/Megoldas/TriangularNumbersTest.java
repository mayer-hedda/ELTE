package famous.sequence;

import org.junit.jupiter.api.*;
import static org.junit.jupiter.api.Assertions.*;

public class TriangularNumbersTest {
    @Test
    public void test0() {
        assertEquals(0, TriangularNumbers.getTriangularNumber(0));
    }

    @Test
    public void test1() {
        assertEquals(1, TriangularNumbers.getTriangularNumber(1));
    }

    @Test
    public void test100() {
        assertEquals(5050, TriangularNumbers.getTriangularNumber(100));
    }
}
