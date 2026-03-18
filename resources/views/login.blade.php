<!DOCTYPE html>
<html>
<head>
    <title>Login - Mini Twitter</title>
    <style>
        body { font-family: Arial; background: #e6ecf0; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .login-box { background: white; padding: 20px; border-radius: 8px; width: 300px; text-align: center; box-shadow: 0 0 5px rgba(0,0,0,0.2); }
        input { width: 90%; margin: 8px 0; padding: 8px; }
        button { padding: 8px 16px; background: #1da1f2; color: white; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #0d8ddb; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Mini Twitter</h2>
        <input type="text" placeholder="Email ou usuário"><br>
        <input type="password" placeholder="Senha"><br>
        <button>Entrar</button>
        <p style="margin-top:10px;"><a href="#">Esqueceu a senha?</a></p>
    </div>
</body>
</html>