<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>enregistrement</h1>
    <form action="{{ url('/register') }}"    method="POST"  > @csrf
        <label for="addd">adresse depare</label>
        <input type="text" name="addd" placeholder="adresse 1"><br>
              <label for="addds">adresse arrive</label>
        <input type="text" name="addds" placeholder="adresse arrive"><br>
              <label for="addde">poids colis</label>
        <input type="number" name="addde" placeholder="poids colis">
        <button>envoye</button>
    </form>
    <a href="{{ url('') }}">retoure</a>
    
</body>
</html>