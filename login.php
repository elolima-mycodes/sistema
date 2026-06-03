<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
            background-color: #f8f9fa;
        }
        .login-container {
            width: 100%;
            max-width: 420px;
            padding: 20px;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            padding: 3rem 2.5rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card text-center">
            <h2 class="fw-bold mb-2">Bem-vindo</h2>
            
            <form id="formLogin" class="text-start">
                <div class="mb-3">
                    <label class="form-label fw-semibold">User</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope text-muted"></i></span>
                        <input type="email" id="user" name="user" class="form-control bg-light border-start-0" placeholder="user@sistema.com" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold">Senha</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock text-muted"></i></span>
                        <input type="password" id="senha" name="senha" class="form-control bg-light border-start-0" placeholder="••••••••" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold">Nível</label>
                    <select id="selectNivel" class="form-select border-0 bg-light py-2" required>
                        <option value = ""> Selecione o nível </option>
                            <option value="0">0</option>
                            <option value="1">1</option>
                            <option value="2">2</option>
                    </select>
                </div>
                <button type="submit" id="btnEntrar" class="btn btn-primary w-100 py-3 fw-bold rounded-3">
                    Entrar no Sistema
                </button>
                <div id="mensagem" class="mt-3 text-center text-danger small" style="min-height: 20px;"></div>
            </form>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('formLogin').addEventListener('submit', async (e) => {
            e.preventDefault();
            console.log("Formulário enviado");

            const user = document.getElementById('user').value;
            const senha = document.getElementById('senha').value;
            const nivel = document.getElementById('selectNivel').value;
            const btn = document.getElementById('btnEntrar');
            const msg = document.getElementById('mensagem');

            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Acessando...';
            msg.innerText = "";

            try {
                console.log("Enviando requisição...");
                const response = await fetch('api/validacao-login.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ user: user, senha: senha, nivel: nivel })
                });

                const textoRetorno = await response.text();
                console.log("Resposta bruta do servidor:", textoRetorno);

                if (textoRetorno.trim().startsWith('<')) {
                    console.warn("O servidor retornou HTML em vez de JSON (erro no backend).");
                    
                    let erroAmigavel = "Erro de conexão com o banco de dados no servidor remoto.";
                    
                    if (textoRetorno.includes("Access denied for user") || textoRetorno.includes("mysqli_sql_exception")) {
                        erroAmigavel = "Erro de banco de dados: Acesso negado. Por favor, configure as credenciais corretas do banco de dados no arquivo 'config/database.php' do seu servidor remoto.";
                    } else if (textoRetorno.includes("Falha na conexão")) {
                        erroAmigavel = "Erro de conexão com o banco de dados. Verifique a configuração do banco de dados no servidor.";
                    }
                    
                    msg.innerText = erroAmigavel;
                    btn.disabled = false;
                    btn.innerText = 'Entrar no Sistema';
                    return;
                }

                try {
                    const result = JSON.parse(textoRetorno);
                    if (result.success) {
                        console.log("Login bem-sucedido, redirecionando...");
                        window.location.href = 'pagina_sucesso.php';
                    } else {
                        msg.innerText = result.message;
                        btn.disabled = false;
                        btn.innerText = 'Entrar no Sistema';
                        window.location.href = 'pagina_erro.php';
                    }
                } catch (e) {
                    console.error("Erro ao decodificar JSON:", e);
                    msg.innerText = "Erro ao processar resposta do servidor (JSON inválido).";
                    btn.disabled = false;
                    btn.innerText = 'Entrar no Sistema';
                }
            } catch (error) {
                console.error("Erro na requisição fetch:", error);
                msg.innerText = "Erro ao conectar com o servidor.";
                btn.disabled = false;
                btn.innerText = 'Entrar no Sistema';
            }
        });
    </script>
</body>
</html>