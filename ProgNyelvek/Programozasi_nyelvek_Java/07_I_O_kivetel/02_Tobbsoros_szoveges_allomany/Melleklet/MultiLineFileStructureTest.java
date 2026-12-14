import check.*;
import static check.Use.*;

import module org.junit.jupiter;

@BeforeAll
public static void init() {
    Use.theClass("text.to.numbers.MultiLineFile")
       .that(hasUsualModifiers());
}

@Test
public void methodAddNumbers() {
    it.hasMethod("addNumbers", withParams("filename: String", "separator: char"))
      .thatIs(USABLE_WITHOUT_INSTANCE, FULLY_IMPLEMENTED, MODIFIABLE, VISIBLE_TO_ALL)
      .thatReturns("int");
}

void main() {}


