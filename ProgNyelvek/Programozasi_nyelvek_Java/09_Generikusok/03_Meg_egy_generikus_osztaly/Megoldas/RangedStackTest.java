package data.structure;

import static org.junit.jupiter.api.Assertions.assertEquals;

import java.util.List;

import org.junit.jupiter.api.Test;
import org.junit.jupiter.params.ParameterizedTest;
import org.junit.jupiter.params.provider.CsvSource;

public class RangedStackTest {
    @ParameterizedTest
    @CsvSource(textBlock = """
        0
        1
        100
    """)
    public void empty(int count) {
        RangedStack<Integer> empty = new RangedStack<>();

        assertEquals(List.of(), empty.pop(count));

        RangedStack<Integer> empty2 = new RangedStack<>(empty);

        assertEquals(List.of(), empty2.pop(count));
    }

    @Test
    public void testInteger() {
        RangedStack<Integer> rs = new RangedStack<>();
        rs.push(2, 4, 6, 8, 10, 12);
        RangedStack<Integer> rs2 = new RangedStack<>(rs);

        assertEquals(List.of(), rs.pop(0));
        assertEquals(List.of(12), rs.pop(1));
        assertEquals(List.of(10, 8), rs.pop(2));
        assertEquals(List.of(6, 4, 2), rs.pop(3));

        assertEquals(List.of(12, 10, 8, 6, 4, 2), rs2.pop(100));

        assertEquals(List.of(), rs.pop(100));
        assertEquals(List.of(), rs2.pop(100));
    }

    @Test
    public void testString() {
        RangedStack<String> rs = new RangedStack<>();
        rs.push("2", "4", "6", "8", "10", "12");
        RangedStack<String> rs2 = new RangedStack<>(rs);

        assertEquals(List.of(), rs.pop(0));
        assertEquals(List.of("12"), rs.pop(1));
        assertEquals(List.of("10", "8"), rs.pop(2));
        assertEquals(List.of("6", "4", "2"), rs.pop(3));

        assertEquals(List.of("12", "10", "8", "6", "4", "2"), rs2.pop(100));

        assertEquals(List.of(), rs.pop(100));
        assertEquals(List.of(), rs2.pop(100));
    }
}
