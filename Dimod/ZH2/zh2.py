# Név: Mayer Hedda Adrienn
# neptun: DRWZQC

# az előre megadott algoritmus: két polinom szorzata
# a bemenet két (ugyanolyan hosszú) lista mely az együtthatókat tartalmazza
# az óra keresztbe szorzás mintájára add meg a szozat polinom együtthatóit:
# (2x^2 + 3x + 5) * (6x^2 + 4x + 7) =  12x^4 + 26x^3 + 56x^2 + 41x + 35
# (5,3,2) * (7,4,6) = (35,41,56,26,12)

def feladat1(lista, listb):
    """
    Az első polinom minden tagját megszorozzuk a második polinom minden tagjával
    ha az x^i-s tagot szorozzuk az x^j-s taggal, x^(i+j) jön ki, ezért a szorzatot az
    eredmény i+j-edik helyére adjuk hozzá.
    A lista első eleme a konstans tag, a második az x-es, és így tovább, így az azonos hatványú tagok
    ugyanazon a helyen lesznek
    """
    hossz_a = len(lista)
    hossz_b = len(listb)
    eredmeny = [0] * (hossz_a + hossz_b - 1)
    for i in range(hossz_a):
        for j in range(hossz_b):
            eredmeny[i + j] += lista[i] * listb[j]
    return eredmeny

# Írd meg a k ismétléses kódolást m = message pl 101 -> 111110000011111
# legyen író ás olvasó függvény is! Az olvasás esetén működjön a hibajavítás.

def feladat2Write(k, m):
    kod = ""
    for bit in m:
        kod += bit * k
    return kod


def feladat2Read(k, c):
    uzenet = ""
    for i in range(0, len(c), k):
       darab = c[i:i+k]
       if darab.count("1") > k // 2:
           uzenet += "1"
       else:
          uzenet += "0"
    return uzenet

# Írd meg G generátormátrixból a H ellenörzőmátrixot!
# Hozd létre azt a dictionaryt, amiben az összes e szerepel és aminek súlya kevesebb mint weight. key: e Value: He
# adott c' ből e és c visszaadása
# H val c ellenőrzése
from collections import Counter
import itertools
from sympy import Matrix, eye, ones, zeros

def getH(G):
    k = G.rows
    n = G.cols

    H = []
    for i in range(n - k):
        sor = []
        for j in range(k):
            sor.append(G[j, i + k])
        for j in range(n - k):
            if j == i:
                sor.append(1)
            else:
                sor.append(0)
        H.append(sor)
    
    return Matrix(H)


def getDictonary(H,weight):
    n = H.cols

    szotar = {}
    for szam in range(2 ** n):
        e = format(szam, "0" + str(n) + "b")

        if e.count("1") < weight:
            He = ""
            for i in range(H.rows):
                osszeg = 0
                for j in range(n):
                    osszeg += H[i, j] * int(e[j])
                He += str(osszeg % 2)
            szotar[e] = He

    return szotar


def getMessage(H, table, coded_with_error):
    H = getH(G)
    n = H.cols

    c_hibas = str(coded_with_error)
    while len(c_hibas) < n:
        c_hibas = "0" + c_hibas

    szindroma = ""
    for i in range(H.rows):
        osszeg = 0
        for j in range(n):
            osszeg += H[i, j] * int(c_hibas[j])
        szindroma += str(osszeg % 2)

    szotar = getDictonary(H, 2)
    for e in szotar:
        if szotar[e] == szindroma:
            c = ""
            for j in range(n):
                if e[j] == "1":
                    if c_hibas[j] == "1":
                        c += "0"
                    else:
                        c += "1"
                else:
                    c += c_hibas[j]
            return e, c

    return None, None


def messageCheck(c,H):
    n = H.cols

    c = str(c)
    while len(c) < n:
        c = "0" + c

    for i in range(H.rows):
        osszeg = 0
        for j in range(n):
            osszeg += H[i, j] * int(c[j])
        if osszeg % 2 != 0:
            return False

    return True


# minta adatok:


G = Matrix([
        [1, 0, 0, 0, 1, 0, 0, 1],
        [0, 1, 0, 0, 1, 1, 0, 0],
        [0, 0, 1, 0, 0, 1, 1, 0],
        [0, 0, 0, 1, 0, 0, 1, 1],
    ])


coded_with_error = 10101011
message = 10101111



print("feladat1:", feladat1([5, 3, 2], [7, 4, 6]) == [35, 41, 56, 26, 12])
print("feladat1:", feladat1([1, 1], [1, 1]) == [1, 2, 1])

print("feladat2Write:", feladat2Write(5, "101") == "111110000011111")
print("feladat2Write:", feladat2Write(3, "10") == "111000")
print("feladat2Read:", feladat2Read(5, "111110000011111") == "101")
print("feladat2Read:", feladat2Read(5, "110110010011101") == "101")

H = getH(G)
print("getH:", H == Matrix([
        [1, 1, 0, 0, 1, 0, 0, 0],
        [0, 1, 1, 0, 0, 1, 0, 0],
        [0, 0, 1, 1, 0, 0, 1, 0],
        [1, 0, 0, 1, 0, 0, 0, 1],
    ]))

table = getDictonary(H, 2)
print("getDictonary:", len(table) == 9)
print("getDictonary:", table["00000000"] == "0000")
print("getDictonary:", table["00000100"] == "0100")

print("getMessage:", getMessage(H, table, coded_with_error) == ("00000100", "10101111"))

print("messageCheck:", messageCheck(message, H) == True)
print("messageCheck:", messageCheck(coded_with_error, H) == False)




"""+1 pont
bármikor ki lehet tölteni, csak ide írd be ha kitöltötted/ki fogod töltetni

köszi!
"""

# https://forms.gle/mGryagyHwvebYPDW8

# kitöltöm: kitöltöttem

# tesztek: mindegyik sor True-t ír ki, ha a függvény a várt eredményt adja
