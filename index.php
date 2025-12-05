<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fastyping</title>
    <style>
        body{
            background-color: rgb(100,100,100);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }
        .main-container{
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            margin-top: 20vh;
        }
        .text{
            color: #fff;
            font-family: 'Trebuchet MS', 'Lucida Sans Unicode', 'Lucida Grande', 'Lucida Sans', Arial, sans-serif;
            text-decoration: none;
            margin-top: 2vh;
            transition: ease-in 0.2s;
        }
        a.text:hover{
            transform: scale(1.2);
            color:#45057cff
        }
    </style>
</head>
<body>
    <div class="main-container">
        <h1 class="text">Bem vindo ao Fastyping, pronto para a competição?</h1>
        <h2 class="text">Continue para o site:</h2>
        <a class="text" href="http://fastyping.com/app/Views/login/"> Fazer login</a>
        <a class="text" href="http://fastyping.com/app/Views/register/">Ainda não possui uma conta?</a>
    </div>
</body>
</html>