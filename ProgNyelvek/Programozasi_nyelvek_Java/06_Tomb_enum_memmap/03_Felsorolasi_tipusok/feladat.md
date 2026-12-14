# 3. Felsorolási típusok

*Modul: 6. Tömb, enum, memmap*  
*Canvas: https://canvas.elte.hu/courses/66751/assignments/512002*

Készítsük el az [`ElectionTestSuite`](Melleklet/ElectionTestSuite.java), [ElectionStructureTest.java](Melleklet/ElectionStructureTest.java), [CandidateStructureTest.java](Melleklet/CandidateStructureTest.java) által leírt osztály és felsorolási típust. Egy olyan szavazást írnak le, amelyben jelöltekre lehet szavazatokat leadni.

Az [`ElectionTestStructureTest`](Melleklet/ElectionTestStructureTest.java) osztály az elkészítendő tesztek szerkezetét mutatja.

- `noVotes`: ha nincsen egy szavazat sem, az első jelölt győz (ez most `JACK`)
- `singleCandidate`: a megadott számú szavazatot adják le, mindegyiket ugyanarra a jelöltre, aki ezáltal győz
   - Felsorolási típus átadható a tesztelőnek: a metódus paraméterének legyen `Candidate` a típusa, és a CSV részre az enum-érték neve kerüljön.
- `twoCandidatesSameVoteCount`: ketten ugyanannyi szavazatot kapnak, aki az enumban a korábbi elem, az győz
   - Kipróbálandó: bármelyik sorrendben is kapják a szavazatokat, ugyanez az eredmény.
- `candidateVoteCount`: a jelöltek sorban 1, 4, 3 és 2 szavazatot kapnak
   - Kipróbálandó: `getCandidatesWithMoreVotesThan` a helyes eredményt adja a 0, 1, 2, 3 és 4 paraméterre is.
   - Mivel egy `@CsvSource` nem tud nyilvánvaló módon tömböt kapni paraméterként, a hívásokat és az elvárt értékeket sorrendben bele kell írni a metódusba.
      - Nehezebb változat: az elvárt értékeket egy szövegben (így: `'JILL,SAM,MAX'`) kell átadni, és ezekből egy rövid kódrészlet alakítja ki az elvárandó `Candidate` tömböt.
   - Itt nem `assertEquals`, hanem `assertArrayEquals` vizsgálat szükséges.

Megoldás: Election.java *(zárolt fájl, nem letölthető)*, Candidate.java *(zárolt fájl, nem letölthető)*, ElectionTest.java *(zárolt fájl, nem letölthető)*
