package rental;

import java.io.BufferedReader;
import java.io.FileReader;
import java.util.ArrayList;

public class CarRental {
    private ArrayList<Car> cars;

    public CarRental(String filename) {
        this.cars = new ArrayList<>();
        try(BufferedReader br = new BufferedReader(new FileReader(filename))) {
            String line;
            while ((line = br.readLine()) != null) {
                String[] parts = line.split(":");
                if(parts.length != 2) {
                    continue;
                }
            }
        } catch(Exception e) {

        }
    }
}
