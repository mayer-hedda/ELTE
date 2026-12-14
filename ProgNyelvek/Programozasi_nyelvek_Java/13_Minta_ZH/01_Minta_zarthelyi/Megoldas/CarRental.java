package rental;

import java.io.*;
import java.util.*;

public class CarRental {
    private ArrayList<Car> cars;

    public CarRental(String filename) {
        cars = new ArrayList<>();
        try (
            BufferedReader reader = new BufferedReader(new FileReader(new File(filename)));
        ) {
            for (String line = reader.readLine(); line != null; line = reader.readLine()) {
            	String[] fields = line.split(":");
                if (fields.length != 2) continue;
				String[] desc = fields[1].split(",");
				if (desc.length != 2) continue;

				try {
                    Car car = Car.make(fields[0], desc[0], Double.parseDouble(desc[1]));
                    if (car != null) cars.add(car);
                } catch (NumberFormatException e) {
                	// intentionally empty
                }
            }
        } catch (IOException e) {
        	// intentionally empty
        }
    }

    public int numberOfCars() {
        return cars.size();
    }

    @Override
    public String toString() {
        StringBuilder sb = new StringBuilder();
        for (Car car : cars) {
            sb.append(car + "\n");
        }
        return sb.toString();
    }

    public void insertionSort(){
    	for (int i=1; i<cars.size(); ++i) {
		    Car temp = cars.get(i);

		    int j;
		    for (j = i-1; j>=0; --j) {
		    	Car current = cars.get(j);
				if (!temp.isCheaperThan(current))    break;
				cars.set(j+1, current);
		    }

		    cars.set(j+1, temp);
		}
    }

    public double weightedAverage() {
        if (cars.isEmpty())    return -1.0;

        double sum = 0.0;
        double weights = 0.0;
        for(int i = 0; i < cars.size(); i++){
		    sum += (cars.get(i).getPrice() * (i+1));
		    weights += (i+1);
		}
        return sum / weights;
    }

    public Car rentCheapest() {
        if (cars.isEmpty())    return null;
        insertionSort();
        return cars.remove(0);
    }

    public ArrayList<Car> sale() {
		Random rand = new Random();
		ArrayList<Car> result = new ArrayList<>();
		for (Car car : cars) {
		    if (rand.nextBoolean())    car.decreasePrice();
		    result.add(car);
        }
		return result;
    }
}