import check.*;
import static check.Use.*;

import module org.junit.jupiter;

@BeforeAll
public static void init() {
    Use.theClass("textfile.lookup.FileContent")
       .that(hasUsualModifiers());
}

@Test
public void methodContentLineNumbers() {
    it.hasMethod("contentLineNumbers", withParams("filename: String", "content: String"))
      .thatIs(USABLE_WITHOUT_INSTANCE, FULLY_IMPLEMENTED, MODIFIABLE, VISIBLE_TO_ALL)
      .thatReturns("array of int");
}

@Test
public void methodContentLineCount() {
    it.hasMethod("contentLineCount", withParams("filename: String", "content: String"))
      .thatIs(USABLE_WITHOUT_INSTANCE, FULLY_IMPLEMENTED, MODIFIABLE, VISIBLE_TO_ALL)
      .thatReturns("int");
}

void main() {}


