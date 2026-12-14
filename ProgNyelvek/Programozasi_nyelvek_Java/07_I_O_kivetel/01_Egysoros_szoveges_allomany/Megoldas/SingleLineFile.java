package text.to.numbers;

import java.io.BufferedReader;
import java.io.FileReader;
import java.io.IOException;
import java.io.PrintWriter;

public class SingleLineFile {
    public static int addNumbers(String filename) throws IOException {
        String wrongFilename = "wrong." + filename;

        try (
            BufferedReader br = new BufferedReader(new FileReader(filename));
            PrintWriter pw = new PrintWriter(wrongFilename);
        ) {
            String line = br.readLine();
            if (line == null)    throw new IllegalArgumentException("Empty file");

            String[] parts = line.split(" ");

            int retval = 0;
            for (String part : parts) {
                try {
                    retval += Integer.parseInt(part);
                } catch (NumberFormatException e) {
                    System.err.println("Invalid: " + part);
                    pw.println(part);
                }
            }
            return retval;
        }
    }
}
