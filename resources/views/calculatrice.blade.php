<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>CAlculatrice</title>
</head>
<body>
   <h2> CALCULATRICE </h2>
    <form action="/calculer" methode="post">
        @csrf
        <input type="number" name="a" id="">
        <input type="number" name="b" id="">

        <select name="op" id="">
                <option  value ="+"> +<option>
                <option  value ="-"> -<option>
                <option  value ="*"> *<option>
                <option  value ="/"> /<option>
</select>
         <button type="sumbit">ok</button>
</form>
<h2>LE RESULTAT {{$res}}</h2>

</body>
</html>