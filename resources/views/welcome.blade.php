<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Bem-vindo ao Twitter</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            background: #e6ecf0; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            margin: 0;
        }
        .welcome-box { 
            background: white; 
            padding: 40px; 
            border-radius: 8px; 
            width: 400px; 
            text-align: center; 
            box-shadow: 0 0 10px rgba(0,0,0,0.1); 
        }
        h1 { color: #1da1f2; margin-bottom: 10px; }
        p { color: #657786; margin-bottom: 30px; font-size: 1.1em; }
        
        .btn { 
            display: block;
            width: 100%;
            padding: 12px 0;
            margin: 10px 0;
            border-radius: 25px; /* Estilo de botão arredondado do Twitter */
            text-decoration: none;
            font-weight: bold;
            transition: 0.2s;
        }
        
        .btn-login { 
            background: #1da1f2; 
            color: white; 
            border: 1px solid #1da1f2;
        }
        .btn-login:hover { background: #0d8ddb; }
        
        .btn-register { 
            background: transparent; 
            color: #1da1f2; 
            border: 1px solid #1da1f2;
        }
        .btn-register:hover { background: #e8f5fe; }

        .footer { margin-top: 20px; font-size: 0.8em; color: #888; }
    </style>
</head>
<body>
    <div class="welcome-box">
        <h1>Veja o que está acontecendo agora</h1>
        <p>Participe hoje do Twitter.</p>
        
        <a href="/login" class="btn btn-login">Entrar</a>
        <a href="/register" class="btn btn-register">Inscreva-se</a>
        
        <div class="footer">
            &copy; 2026 Twitter, Inc.
        </div>
    </div>
</body>
</html>