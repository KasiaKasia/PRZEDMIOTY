with open('wyniki.txt', 'w', encoding='utf-8') as plik: 
    plik.write("Wynik obliczeń: 42\n") 
    plik.write("Druga linia tekstu\n") 
     
    # Można też zapisać wiele linii naraz 
    linie = ["Pierwsza\n", "Druga\n", "Trzecia\n"] 
    plik.writelines(linie) 