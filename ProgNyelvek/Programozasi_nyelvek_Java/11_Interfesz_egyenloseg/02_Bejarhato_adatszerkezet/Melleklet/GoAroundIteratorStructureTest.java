import check.*;
import static check.Use.*;

import module org.junit.jupiter;

@BeforeAll
public static void init() {
    Use.withTypeArg("T")
       .theClass("loop.iterator.GoAroundIterator", withInterface("Iterator of T"))
       .thatIs(INSTANCE_LEVEL, FULLY_IMPLEMENTED, NOT_MODIFIABLE, VISIBLE_TO_ALL);
}

@Test
public void fieldIdx() {
    it.hasField("idx: int")
      .that(hasUsualModifiers())
      .thatHasNo(GETTER, SETTER);
}

@Test
public void fieldRound() {
    it.hasField("round: int")
      .that(hasUsualModifiers())
      .thatHasNo(GETTER, SETTER);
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
    it.hasConstructor(withArgsLikeFields("roundCount", "elements"))
      .that(hasUsualModifiers());
}

@Test
public void methodHasNext() {
    it.hasMethod("hasNext", withArgsLikeFields())
      .that(hasUsualModifiers())
      .thatReturns("boolean");
}

@Test
public void methodNext() {
    it.hasMethod("next", withArgsLikeFields())
      .that(hasUsualModifiers())
      .thatReturns("T");
}

void main() {}


