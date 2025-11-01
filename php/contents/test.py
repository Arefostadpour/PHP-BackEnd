import requests 
from bs4 import BeautifulSoup 
r = requests.get('https://www.uptvs.com/category/seriessz') 
print(r) 
soup = BeautifulSoup(r.content, 'html.parser') 

s = soup.find('h1', class_='h5 d-inline-block') 

content = s.find_all('h1') 
  
print(content)
