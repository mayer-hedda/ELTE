package text.to.numbers;

import java.io.BufferedReader;
import java.io.FileReader;
import java.io.IOException;
import java.io.PrintWriter;

public class MultiLineFile {
    public static int addNumbers(String filename, char separator) throws IOException {
        String wrongFilename = "wrong." + filename;

        try (
            BufferedReader br = new BufferedReader(new FileReader(filename));
            PrintWriter pw = new PrintWriter(wrongFilename);
        ) {
            int retval = 0;
            while (true) {
                String line = br.readLine();
                if (line == null)    break;

                String[] parts = line.split(separator + "");

                for (String part : parts) {
                    try {
                        retval += Integer.parseInt(part);
                    } catch (NumberFormatException e) {
                        System.err.println("Invalid: " + part);
                        pw.println(part);
                    }
                }
            }

            return retval;
        }
    }
}
