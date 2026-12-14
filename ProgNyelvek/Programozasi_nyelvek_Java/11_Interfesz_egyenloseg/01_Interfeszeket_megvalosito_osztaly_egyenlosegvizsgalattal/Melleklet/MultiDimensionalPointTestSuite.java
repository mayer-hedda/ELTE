
import org.junit.platform.suite.api.SelectClasses;
import org.junit.platform.suite.api.Suite;

import action.user.MultiDimensionalPointTest;

@SelectClasses({
	MultiDimensionalPointTestSuite.StructuralTests.class,
	MultiDimensionalPointTestSuite.FunctionalTests.class,
})
@Suite public class MultiDimensionalPointTestSuite {
    @SelectClasses({
    	ScalableStructureTest.class,
    	UndoableStructureTest.class,
    	MultiDimensionalPointStructureTest.class,
    })
    @Suite public static class StructuralTests {}

    @SelectClasses({
    	MultiDimensionalPointTest.class,
    })
    @Suite public static class FunctionalTests {}
}

