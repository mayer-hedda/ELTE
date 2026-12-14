package data.structure;

import java.util.ArrayList;
import java.util.LinkedList;

public class RangedStack<E> {
    private LinkedList<E> elems;

    public RangedStack() {
        elems = new LinkedList<>();
    }

    public RangedStack(RangedStack<E> other) {
        this.elems = new LinkedList<>(other.elems);
    }

    public void push(@SuppressWarnings("unchecked") E... elems) {
        for (E elem : elems) {
            this.elems.add(elem);
        }
    }

    public ArrayList<E> pop(int count) {
        ArrayList<E> retval = new ArrayList<>();
        for (int i = 0; i < count; i++) {
            if (!elems.isEmpty()) {
                E elem = elems.removeLast();
                retval.add(elem);
            }
        }
        return retval;
    }
}
