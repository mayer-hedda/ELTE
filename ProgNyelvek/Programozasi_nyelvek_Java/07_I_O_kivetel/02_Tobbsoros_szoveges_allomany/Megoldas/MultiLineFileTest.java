package text.to.numbers;

import static org.junit.jupiter.api.Assertions.assertEquals;
import static org.junit.jupiter.api.Assertions.fail;

import java.io.IOException;

import org.junit.jupiter.api.Test;
import org.junit.jupiter.params.ParameterizedTest;
import org.junit.jupiter.params.provider.CsvSource;

public class MultiLineFileTest {
    @ParameterizedTest
    @CsvSource(textBlock = """
        emptyfile.txt, 0, ' '
        numbers.txt, -117, ' '
        numbers2.txt, 524, ' '
        numbers3.txt, 524, ','
    """)
    public void file(String filename, int expected, char separator) throws IOException {
        assertEquals(expected, MultiLineFile.addNumbers(filename, separator));
    }

    @Test
    public void invalidFile() throws IOException {
        try {
            MultiLineFile.addNumbers("this_file_does_not_exist.txt", ' ');
            fail("invalid file opened");
        } catch (IOException e) {
            // this is expected to happen
        }
    }
}
