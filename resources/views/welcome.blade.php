<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <h1>postal</h1>
 <img src="/Gemini_Generated_Image_a15j7sa15j7sa15j.jpg" alt="vv">
    <p>joli</p>
    @if ($ncoli > 0)
        <p>il y a {{ $ncoli }} colis </p>
    @else
        <p>il n'y a pas de colis </p>
    @endif
    <p>il {{ $ncoli }} colis </p>
    <a href="{{ url('/rengister') }}">enregistre</a>
</body>
</html>