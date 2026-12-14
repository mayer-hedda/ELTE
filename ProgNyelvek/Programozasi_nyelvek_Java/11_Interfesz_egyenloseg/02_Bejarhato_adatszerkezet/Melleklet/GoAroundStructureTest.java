import check.*;
import static check.Use.*;

import module org.junit.jupiter;

@BeforeAll
public static void init() {
    Use.withTypeArg("T")
       .theClass("loop.GoAround", withInterface("Iterable of T"))
       .that(hasUsualModifiers());
}

@Test
public void fieldRoundCount() {
    it.hasField("roundCount: int")
      .that(hasUsualModifiers())
      .thatHasNo(GETTER, SETTER);
}

@Test
public void fieldElements() {
    it.hasField("elements: List of T")
      .that(hasUsualModifiers())
      .thatHasNo(GETTER, SETTER);
}

@Test
public void constructor() {
    it.hasConstructor(withParams("roundCount: int", "elements: array of T"))
      .that(hasUsualModifiers());
}

@Test
public void methodIterator() {
    it.hasMethod("iterator", withArgsLikeFields())
      .that(hasUsualModifiers())
      .thatReturns("GoAroundIterator of T");
}

void main() {}


