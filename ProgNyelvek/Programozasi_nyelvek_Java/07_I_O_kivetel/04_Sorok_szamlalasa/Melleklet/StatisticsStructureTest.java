import check.*;
import static check.Use.*;

import module org.junit.jupiter;

@BeforeAll
public static void init() {
    Use.theClass("textfile.Statistics")
       .that(hasUsualModifiers());
}

@Test
public void methodNumberOfLines() {
    it.hasMethod("numberOfLines", withParams("filename: String"))
      .thatIs(USABLE_WITHOUT_INSTANCE, FULLY_IMPLEMENTED, MODIFIABLE, VISIBLE_TO_ALL)
      .thatReturns("int");
}

@Test
public void methodNumberOfCharacters() {
    it.hasMethod("numberOfCharacters", withParams("filename: String"))
      .thatIs(USABLE_WITHOUT_INSTANCE, FULLY_IMPLEMENTED, MODIFIABLE, VISIBLE_TO_ALL)
      .thatReturns("int");
}

void main() {}


