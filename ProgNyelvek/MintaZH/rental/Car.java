package rental;

import java.util.Locale;

public class Car {
    private String brand;
    private String licensePlate;
    private double price;

    private static final double MAX_PRICE = 500.0;

    private Car(String brand, String licensePlate, double price) {
        this.brand = brand;
        this.licensePlate = licensePlate;
        this.price = price;
    }

    public double getPrice() {
        return this.price;
    }

    public static Car make(String brand, String licensePlate, double price) {
        if(isValidCar(brand, licensePlate, price)) {
            return new Car(brand, licensePlate, price);
        }
        return null;
    }

    private static boolean isValidCar(String brand, String licensePlate, double price) {
        if(brand.length() < 2) {
            return false;
        }
        for(int i = 0; i < brand.length(); i++) {
            char letter = brand.charAt(i);
            if(!Character.isLetter(letter) && letter != ' ') {
                return false;
            }
        }

        if(!isValidLicensePlate(licensePlate)) {
            return false;
        }

        if(price <= 0 || price > MAX_PRICE) {
            return false;
        }

        return true;
    }

    private static boolean isValidLicensePlate(String licensePlate) {
        if(licensePlate.length() != 7) return false;

        String[] parts = licensePlate.split(" ");
        if(parts.length != 2) return false;

        for(int i = 0; i < parts[0].length(); i++) {
            char letter = parts[0].charAt(i);
            if(!Character.isUpperCase(letter)) {
                return false;
            }
        }

        for(int i = 0; i < parts[1].length(); i++) {
            char letter = parts[1].charAt(i);
            if(!Character.isDigit(letter)) {
                return false;
            }
        }

        return true;
    }

    public void decreasePrice() {
        if(this.price > 10 && this.price != MAX_PRICE) {
            this.price = this.price - 10;
        }
    }

    public boolean isCheaperThan(Car other) {
        if(this.price < other.getPrice()) {
            return true;
        }

        return false;
    }

    @Override
    public String toString() {
        return String.format(Locale.forLanguageTag("hu"), "%s (%s) %5.1f EUR", brand, licensePlate, price);
    }
}