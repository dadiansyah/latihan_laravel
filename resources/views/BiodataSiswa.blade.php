<!DOCTYPE html> 
<html> 
    <head> 
        <title>Tutorial Laravel 11 #5 : Passing Data Controller Ke View</title> 
    </head> 
    <body> 
        <h1>Tutorial Laravel</h1> 
        <a href="https://www.dadiansyah.my.id/category/laravel" target="_blank">
            www.dadiansyah.my.id
        </a>
        
        <br> 
        <p>Nama : {{ $var_nama }}</p>
        <p>Mata Pelajaran</p> 
        <ul> 
            @foreach($mapel as $m) 
                <li>{{ $m }}</li> 
            @endforeach 
        </ul>
        
    </body> 
</html>