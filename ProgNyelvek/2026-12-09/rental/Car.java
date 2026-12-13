package rental;

public class Car {
    private String licencePlate;
    private String brand;

    private Car (String licencePlate) {
        if (!isValidLicencePlate(licencePlate)) {
            throw new IllegalArgumentException("Invalid licence plate: " + licencePlate);
        }
        this.licencePlate = licencePlate;
    }

    public boolean isValidLicencePlate(String licencePlate) {
        // Akkor az, ha pontosan 7 karakter hosszú: 3 nagybetűből és 3 számjegyből áll, amelyeket egy szóköz választ el egymástól.
        if (licencePlate == null) {
            return false;
        }
        if (licencePlate.length() != 7) {
            return false;
        }
        for (int i = 0; i < 3; i++) {
            if (!Character.isUpperCase(licencePlate.charAt(i))) {
                return false;
            }
        }
        for (int i = 4; i < 7; i++) {
            if (!Character.isDigit(licencePlate.charAt(i))) {
                return false;
            }
        }
        return licencePlate.charAt(3) == ' ';
    }

    public make() {
        return new Car(licencePlate);
    }
}