
with open('config.txt', 'r', encoding='utf-8') as plik: 
    for linia in plik: 
        if '=' in linia: 
            klucz, wartosc = [x.strip() for x in linia.split('=', 1)] 
            print(f"{klucz} = {wartosc}") 