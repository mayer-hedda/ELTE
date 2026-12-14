package rental;

public class Car {
    private String brand;
    private String licensePlate;
    private double price;

    private static final double MAX_PRICE = 500.0;
    private static final Car CAR_OF_THE_YEAR = new Car("Alfa Romeo", "ABC 123", MAX_PRICE);

    private Car(String brand, String licensePlate, double price) {
        this.brand = brand;
		this.licensePlate = licensePlate;
        this.price = price;
    }

    public static Car make(String brand, String licensePlate, double price) {
        if (!isValidCar(brand, licensePlate, price))    return null;
        return new Car(brand, licensePlate, price);
    }

	private static boolean isValidCar(String brand, String licensePlate, double price) {
		if (price <= 0.0 || price > MAX_PRICE || brand.length() < 2) return false;

        for (int idx = 0; idx < brand.length(); ++idx) {
            char letter = brand.charAt(idx);
			if (!Character.isLetter(letter) && letter != ' ') return false;
        }

        if (!isValidLicensePlate(licensePlate)) return false;

        return true;
	}

    private static boolean isValidLicensePlate(String licensePlate){
		if (licensePlate.length() != 7) return false;

		String[] parts = licensePlate.split(" ");
		if (parts.length != 2) {
		    return false;
		}

		for (int i=0; i<parts[0].length();i++){
		    if (!Character.isUpperCase(parts[0].charAt(i))) return false;
		}

		for (int i=0; i<parts[1].length();i++){
		    if (!Character.isDigit(parts[1].charAt(i))) return false;
		}
		return true;
    }

    public double getPrice() {
        return price;
    }

    public void decreasePrice() {
		final double reduction = 10.0;
		if (price > reduction && price != MAX_PRICE) price -= reduction;
    }

    public boolean isCheaperThan(Car other) {
        return price < other.price;
    }

    public String toString() {
        return "%s (%s) %5.1f EUR".formatted(brand, licensePlate, price);
    }
}
