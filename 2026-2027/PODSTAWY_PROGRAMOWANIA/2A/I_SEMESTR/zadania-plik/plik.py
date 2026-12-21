with open('dane.txt', 'r', encoding='utf-8') as plik: 
    # 1. Odczyt całego pliku naraz (najprostsze) 
    zawartosc = plik.read() 
    print(zawartosc) 
 
    plik.seek(0) # wróc na poczatek pliku    
    print()

    # 2. Odczyt pojedynczej linii za pomocą readline()
    pierwsza_linia = plik.readline()
    druga_linia = plik.readline()

    print(pierwsza_linia.strip())
    print(druga_linia.strip())

    plik.seek(0)  
    print()
    # 2.a. Odczyt linia po linii (najlepsze dla dużych plików) 
    for linia in plik: 
        print(linia.strip())          # strip() usuwa \n na końcu 
 
    plik.seek(0) # wróc na poczatek pliku 
    print()
    
    # 3. Odczyt wszystkich linii jako listy
    linie = plik.readlines() 
    print(linie)  